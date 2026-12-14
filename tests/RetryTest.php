<?php

declare(strict_types=1);

namespace MessageBird\Tests;

use Http\Discovery\Psr17FactoryDiscovery;
use MessageBird\Bird;
use MessageBird\Exception\ApiException;
use MessageBird\Exception\ConnectionException;
use MessageBird\Tests\Support\BodyRecordingClient;
use MessageBird\Tests\Support\SequenceClient;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use Psr\Http\Client\ClientExceptionInterface;
use Psr\Http\Client\ClientInterface;
use Psr\Http\Message\RequestInterface;
use Psr\Http\Message\ResponseInterface;

/**
 * The retry loop lives in the core: a transient failure (429, 5xx except 501, or
 * a transport error) is retried with backoff, a non-retryable status is not, the
 * budget is bounded, and — the invariant the conformance retry vectors assert —
 * the one idempotency key is reused across every attempt.
 */
final class RetryTest extends TestCase
{
    /**
     * @param array<string, string> $headers
     */
    private function response(int $status, string $body = '{}', array $headers = []): ResponseInterface
    {
        $response = Psr17FactoryDiscovery::findResponseFactory()->createResponse($status)
            ->withBody(Psr17FactoryDiscovery::findStreamFactory()->createStream($body));
        foreach ($headers as $name => $value) {
            $response = $response->withHeader($name, $value);
        }

        return $response;
    }

    private function bird(ClientInterface $client, int $maxRetries = 2): Bird
    {
        return new Bird('bk_test', 'https://api.example.test', $client, maxRetries: $maxRetries);
    }

    private function transportError(): ClientExceptionInterface
    {
        return new class ('connection refused') extends \RuntimeException implements ClientExceptionInterface {};
    }

    public function testRetriesRetryableStatusThenSucceedsWithStableIdempotencyKey(): void
    {
        $client = new SequenceClient($this->response(429, headers: ['Retry-After' => '0']), $this->response(200, '{"id":"c_1"}'));

        $this->bird($client)->post('/v1/contacts', body: ['name' => 'Jane']);

        self::assertCount(2, $client->requests);
        $keys = array_map(fn (RequestInterface $r) => $r->getHeaderLine('Idempotency-Key'), $client->requests);
        self::assertNotSame('', $keys[0]);
        self::assertSame($keys[0], $keys[1], 'the idempotency key must be identical across retries');
    }

    public function testDoesNotRetryNonRetryableStatus(): void
    {
        $client = new SequenceClient($this->response(400, '{"error":"bad"}', ['X-Request-Id' => 'req_1']));

        try {
            $this->bird($client)->get('/v1/contacts/c_1');
            self::fail('expected ApiException');
        } catch (ApiException $e) {
            self::assertCount(1, $client->requests, 'a 400 must not be retried');
            self::assertSame('req_1', $e->requestId, 'the response header reaches the exception');
        }
    }

    public function testStopsAfterMaxRetries(): void
    {
        $client = new SequenceClient(
            $this->response(429, headers: ['Retry-After' => '0']),
            $this->response(429, headers: ['Retry-After' => '4']),
        );

        try {
            $this->bird($client, maxRetries: 1)->get('/v1/contacts');
            self::fail('expected ApiException after the retry budget is spent');
        } catch (ApiException $error) {
            self::assertCount(2, $client->requests, 'one initial attempt plus one retry');
            self::assertSame(4, $error->retryAfter);
        }
    }

    /** @return array<string, array{?string, ?int}> */
    public static function terminalRetryAdvice(): array
    {
        return [
            'positive' => ['5', 5],
            'immediate' => ['0', 0],
            'oversized delay' => [str_repeat('9', 320), PHP_INT_MAX],
            'leading zeroes' => [str_repeat('0', 320).'5', 5],
            'missing' => [null, null],
            'malformed' => ['invalid', null],
            'relative date' => ['tomorrow', null],
            'negative' => ['-5', null],
            'zero-padded asctime with the wrong weekday' => ['Fri Nov 06 08:49:37 9999', null],
            'asctime with a padded two-digit day' => ['Sat Nov  06 08:49:37 9999', null],
            'asctime with an unpadded day' => ['Sat Nov 6 08:49:37 9999', null],
            'IMF-fixdate with doubled spacing' => ['Sat,  06 Nov 9999 08:49:37 GMT', null],
            'RFC 850 outside GMT' => ['Tuesday, 06-Nov-40 08:49:37 PST', null],
            'IMF-fixdate outside GMT' => ['Tue, 06 Nov 2040 08:49:37 PST', null],
        ];
    }

    #[DataProvider('terminalRetryAdvice')]
    public function testExposesRetryAdviceWhenRetriesAreDisabled(?string $header, ?int $expected): void
    {
        $client = new SequenceClient($this->response(429, headers: $header === null ? [] : ['Retry-After' => $header]));

        try {
            $this->bird($client, maxRetries: 0)->get('/v1/contacts');
            self::fail('expected the rate limit');
        } catch (ApiException $error) {
            self::assertSame(429, $error->status);
            self::assertSame($expected, $error->retryAfter);
            self::assertCount(1, $client->requests);
        }
    }

    public function testReturnsOriginalRateLimitWhenRetryAfterExceedsAutomaticWait(): void
    {
        $client = new SequenceClient($this->response(
            429,
            '{"error":{"type":"rate_limit_error","code":"E01003","message":"Too many requests"}}',
            ['Retry-After' => '9', 'X-Request-Id' => 'req_1'],
        ));

        try {
            $this->bird($client)->post('/v1/contacts', body: ['name' => 'Jane']);
            self::fail('expected the rate limit');
        } catch (ApiException $error) {
            self::assertCount(1, $client->requests);
            self::assertSame(429, $error->status);
            self::assertSame('rate_limit_error', $error->type);
            self::assertSame('E01003', $error->errorCode);
            self::assertSame('Too many requests', $error->getMessage());
            self::assertSame('req_1', $error->requestId);
            self::assertSame(9, $error->retryAfter);
        }
    }

    public function testReturnsServiceUnavailableWhenRetryDateExceedsAutomaticWait(): void
    {
        $when = time() + 300;
        $client = new SequenceClient($this->response(503, headers: ['Retry-After' => gmdate(DATE_RFC7231, $when), 'X-Request-Id' => 'req_outage']));
        $before = time();

        try {
            $this->bird($client)->get('/v1/contacts');
            self::fail('expected the service error');
        } catch (ApiException $error) {
            self::assertCount(1, $client->requests);
            self::assertSame(503, $error->status);
            self::assertSame('req_outage', $error->requestId);
            self::assertNotNull($error->retryAfter);
            self::assertGreaterThanOrEqual($when - time(), $error->retryAfter);
            self::assertLessThanOrEqual($when - $before, $error->retryAfter);
        }
    }

    public function testRetriesWhenHttpDateHasTheWrongWeekday(): void
    {
        $when = new \DateTimeImmutable('tomorrow', new \DateTimeZone('UTC'));
        $header = $when->modify('+1 day')->format('D').$when->format(', d M Y H:i:s \G\M\T');
        $client = new SequenceClient($this->response(503, headers: ['Retry-After' => $header]), $this->response(200));

        $this->bird($client)->get('/v1/contacts');

        self::assertCount(2, $client->requests);
    }

    /** @return array<string, array{string, float}> */
    public static function futureHttpDates(): array
    {
        return [
            'RFC 850 after 2038' => ['Tuesday, 06-Nov-40 08:49:37 GMT', 2235804577.0],
            'asctime exceeding a 32-bit delay' => ['Sat Nov  6 08:49:37 9999', 253397494177.0],
            'asctime with a zero-padded day' => ['Sat Nov 06 08:49:37 9999', 253397494177.0],
        ];
    }

    #[DataProvider('futureHttpDates')]
    public function testExposesFutureHttpDateWhenRetriesAreDisabled(string $header, float $timestamp): void
    {
        $client = new SequenceClient($this->response(503, headers: ['Retry-After' => $header, 'X-Request-Id' => 'req_future']));
        $before = time();

        try {
            $this->bird($client, maxRetries: 0)->get('/v1/contacts');
            self::fail('expected the service error');
        } catch (ApiException $error) {
            self::assertSame(503, $error->status);
            self::assertSame('req_future', $error->requestId);
            self::assertNotNull($error->retryAfter);
            self::assertGreaterThanOrEqual(min(PHP_INT_MAX, $timestamp - time()), $error->retryAfter);
            self::assertLessThanOrEqual(min(PHP_INT_MAX, $timestamp - $before), $error->retryAfter);
        }
    }

    public function testRetriesTransportErrorThenSucceeds(): void
    {
        $client = new SequenceClient($this->transportError(), $this->response(200));

        $this->bird($client)->get('/v1/contacts');

        self::assertCount(2, $client->requests);
    }

    public function testExhaustedTransportErrorThrowsConnectionException(): void
    {
        $client = new SequenceClient($this->transportError());

        $this->expectException(ConnectionException::class);
        $this->bird($client, maxRetries: 0)->get('/v1/contacts');
    }

    public function testRetryAfterHeaderIsHonoured(): void
    {
        // Retry-After: 0 keeps the test instant while still exercising the header path.
        $client = new SequenceClient($this->response(503, '{}', ['Retry-After' => '0']), $this->response(200));

        $this->bird($client)->get('/v1/contacts');

        self::assertCount(2, $client->requests);
    }

    public function testHonoursHttpDateRetryAfterWhoseDeltaIsZero(): void
    {
        // An HTTP-date carries whole seconds, so the header and the loop's clock
        // read have to land in the same second for the delta to be exactly zero —
        // align just past a boundary rather than racing it.
        $now = microtime(true);
        usleep((int) ((ceil($now) - $now) * 1_000_000) + 20_000);

        $client = new SequenceClient(
            $this->response(503, '{}', ['Retry-After' => gmdate('D, d M Y H:i:s \G\M\T')]),
            $this->response(200),
        );

        $started = microtime(true);
        $this->bird($client)->get('/v1/contacts');

        self::assertCount(2, $client->requests);
        // The wait is the only observable, and the exponential fallback floors at
        // INITIAL_RETRY_DELAY (0.5s).
        self::assertLessThan(
            0.4,
            microtime(true) - $started,
            'a zero HTTP-date delta must retry at once, not fall back to exponential backoff',
        );
    }

    public function testRewindsRequestBodySoEveryAttemptSendsIt(): void
    {
        $client = new BodyRecordingClient($this->response(503), $this->response(200, '{"id":"c_1"}'));

        $this->bird($client)->post('/v1/contacts', body: ['name' => 'Jane']);

        self::assertCount(2, $client->bodies);
        self::assertStringContainsString('Jane', $client->bodies[1]);
        self::assertSame($client->bodies[0], $client->bodies[1], 'the retried attempt must re-send the identical body, not an empty stream');
    }

    public function testClosesAbandonedResponseBodyBeforeRetrying(): void
    {
        $failing = $this->response(503);
        $abandonedBody = $failing->getBody();
        $client = new SequenceClient($failing, $this->response(200));

        $this->bird($client)->get('/v1/contacts');

        self::assertFalse($abandonedBody->isReadable(), 'the abandoned retryable-error body must be closed before the backoff');
    }
}
