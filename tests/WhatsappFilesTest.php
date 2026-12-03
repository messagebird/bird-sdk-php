<?php

declare(strict_types=1);

namespace MessageBird\Tests;

use Http\Discovery\Psr17FactoryDiscovery;
use MessageBird\Bird;
use MessageBird\Exception\ApiException;
use MessageBird\RequestOptions;
use MessageBird\Tests\Support\BodyRecordingClient;
use MessageBird\Tests\Support\SequenceClient;
use MessageBird\WhatsAppFileContent;
use MessageBird\Wire\Model\WhatsAppFile;
use PHPUnit\Framework\TestCase;
use Psr\Http\Message\RequestInterface;
use Psr\Http\Message\ResponseInterface;

final class WhatsappFilesTest extends TestCase
{
    private const PDF = "%PDF-1.4\n1 0 obj\n<<>>\nendobj\n";
    private const FILE = '{"id":"waf_01kyb2m4xq7whs0d8n3prv6tez","from":"+13124495648","name":"invoice-4821.pdf","mime_type":"application/pdf","size":30,"created_at":"2026-12-01T12:00:00Z","expires_at":"2026-12-31T12:00:00Z"}';

    /**
     * @param array<string, string> $headers
     */
    private function response(int $status, string $body = '', array $headers = []): ResponseInterface
    {
        $response = Psr17FactoryDiscovery::findResponseFactory()->createResponse($status)
            ->withBody(Psr17FactoryDiscovery::findStreamFactory()->createStream($body));
        foreach ($headers as $name => $value) {
            $response = $response->withHeader($name, $value);
        }

        return $response;
    }

    /**
     * @return array{Bird, SequenceClient}
     */
    private function bird(ResponseInterface ...$responses): array
    {
        $client = new SequenceClient(...$responses);

        return [new Bird('bk_test', 'https://api.example.test', $client, maxRetries: 0), $client];
    }

    private function created(): ResponseInterface
    {
        return $this->response(201, self::FILE, ['Content-Type' => 'application/json']);
    }

    /**
     * Each part in wire order, as [name, filename, contents].
     *
     * @return list<array{string, ?string, string}>
     */
    private static function parts(RequestInterface $request): array
    {
        self::assertSame(1, preg_match('/^multipart\/form-data; boundary=(\S+)$/', $request->getHeaderLine('Content-Type'), $m));
        $request->getBody()->rewind();
        $body = (string) $request->getBody();
        $parts = [];
        foreach (\array_slice(explode('--' . $m[1], $body), 1, -1) as $chunk) {
            [$head, $contents] = explode("\r\n\r\n", substr($chunk, 2), 2);
            preg_match('/name="([^"]*)"/', $head, $name);
            $filename = preg_match('/filename="([^"]*)"/', $head, $file) === 1 ? $file[1] : null;
            $parts[] = [$name[1], $filename, substr($contents, 0, -2)];
        }

        return $parts;
    }

    // The server streams the file part and reads only the fields sent before
    // it, so a field after the file would be lost.
    public function testCreateSendsTheFieldsBeforeTheFile(): void
    {
        [$bird, $client] = $this->bird($this->created());

        $file = $bird->whatsapp->files->create('+13124495648', self::PDF, 'scan.pdf', 'invoice-4821.pdf', 'application/pdf');

        $request = $client->requests[0];
        self::assertSame('POST', $request->getMethod());
        self::assertSame('/v1/whatsapp/files', $request->getUri()->getPath());
        self::assertSame([
            ['from', null, '+13124495648'],
            ['name', null, 'invoice-4821.pdf'],
            ['mime_type', null, 'application/pdf'],
            ['file', 'scan.pdf', self::PDF],
        ], self::parts($request));
        self::assertInstanceOf(WhatsAppFile::class, $file);
        self::assertSame('waf_01kyb2m4xq7whs0d8n3prv6tez', $file->getId());
        self::assertSame('+13124495648', $file->getFrom());
    }

    public function testCreateOmitsAnUnsetNameAndMimeType(): void
    {
        [$bird, $client] = $this->bird($this->created());

        $bird->whatsapp->files->create('+13124495648', self::PDF, 'invoice-4821.pdf');

        self::assertSame([
            ['from', null, '+13124495648'],
            ['file', 'invoice-4821.pdf', self::PDF],
        ], self::parts($client->requests[0]));
    }

    // The server answers a larger file with 413 only after the whole upload.
    public function testCreateRefusesAFileOverTheLimitBeforeSending(): void
    {
        [$bird, $client] = $this->bird($this->created());

        try {
            $bird->whatsapp->files->create('+13124495648', str_repeat('x', 100 * 1024 * 1024 + 1), 'huge.pdf');
            self::fail('expected the oversized file to be refused');
        } catch (\InvalidArgumentException $e) {
            self::assertSame('WhatsApp file exceeds 104,857,600 bytes', $e->getMessage());
        }
        self::assertSame([], $client->requests);
    }

    // The operation requires an Idempotency-Key, and a retry must reuse it: a
    // fresh key per attempt would upload the file to WhatsApp a second time.
    public function testCreateRetriesWithTheSameBodyAndKey(): void
    {
        $client = new BodyRecordingClient(
            $this->response(503, '{"error":{"type":"service_unavailable_error","code":"E00503","message":"try again"}}'),
            $this->created(),
        );
        $bird = new Bird('bk_test', 'https://api.example.test', $client, maxRetries: 1);

        $bird->whatsapp->files->create('+13124495648', self::PDF, 'invoice-4821.pdf');

        self::assertCount(2, $client->bodies);
        self::assertNotSame('', $client->requests[0]->getHeaderLine('Idempotency-Key'));
        self::assertSame($client->requests[0]->getHeaderLine('Idempotency-Key'), $client->requests[1]->getHeaderLine('Idempotency-Key'));
        self::assertStringContainsString(self::PDF, $client->bodies[0]);
        self::assertSame($client->bodies[0], $client->bodies[1]);
    }

    public function testCreateSendsTheCallersIdempotencyKey(): void
    {
        [$bird, $client] = $this->bird($this->created());

        $bird->whatsapp->files->create('+13124495648', self::PDF, 'invoice-4821.pdf', options: new RequestOptions(idempotencyKey: 'upload-invoice-4821'));

        self::assertSame('upload-invoice-4821', $client->requests[0]->getHeaderLine('Idempotency-Key'));
    }

    public function testGetReadsTheFile(): void
    {
        [$bird, $client] = $this->bird($this->response(200, self::FILE, ['Content-Type' => 'application/json']));

        $file = $bird->whatsapp->files->get('waf_01kyb2m4xq7whs0d8n3prv6tez');

        self::assertSame('GET', $client->requests[0]->getMethod());
        self::assertSame('/v1/whatsapp/files/waf_01kyb2m4xq7whs0d8n3prv6tez', $client->requests[0]->getUri()->getPath());
        self::assertSame('invoice-4821.pdf', $file->getName());
        self::assertSame(30, $file->getSize());
    }

    public function testDownloadReturnsTheBytesTypeAndRfc5987Filename(): void
    {
        [$bird, $client] = $this->bird($this->response(200, self::PDF, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => "attachment; filename=\"_rbol.pdf\"; filename*=UTF-8''%C3%A1rbol.pdf",
        ]));

        $content = $bird->whatsapp->files->download('waf_01kyb2m4xq7whs0d8n3prv6tez');

        self::assertSame('/v1/whatsapp/files/waf_01kyb2m4xq7whs0d8n3prv6tez/content', $client->requests[0]->getUri()->getPath());
        self::assertEquals(new WhatsAppFileContent(self::PDF, 'application/pdf', 'árbol.pdf'), $content);
    }

    public function testDownloadReadsAPlainInlineFilename(): void
    {
        [$bird] = $this->bird($this->response(200, "\xFF\xD8\xFF", [
            'Content-Type' => 'image/jpeg',
            'Content-Disposition' => 'inline; filename="receipt.jpg"',
        ]));

        $content = $bird->whatsapp->files->download('waf_01kyb2m4xq7whs0d8n3prv6tez');

        self::assertEquals(new WhatsAppFileContent("\xFF\xD8\xFF", 'image/jpeg', 'receipt.jpg'), $content);
    }

    public function testDownloadDefaultsAMissingTypeAndFilename(): void
    {
        [$bird] = $this->bird($this->response(200, self::PDF));

        $content = $bird->whatsapp->files->download('waf_01kyb2m4xq7whs0d8n3prv6tez');

        self::assertEquals(new WhatsAppFileContent(self::PDF, 'application/octet-stream', null), $content);
    }

    public function testDownloadMapsA404ToTheApiError(): void
    {
        [$bird] = $this->bird($this->response(404, '{"error":{"type":"not_found_error","code":"E00404","message":"file not found"}}'));

        $this->expectException(ApiException::class);
        $bird->whatsapp->files->download('waf_01kyb2m4xq7whs0d8n3prv6tez');
    }
}
