<?php

declare(strict_types=1);

namespace MessageBird\Resources;

use MessageBird\Bird;
use MessageBird\Core\Page;
use MessageBird\Exception\ConnectionException;
use MessageBird\RequestOptions;
use Psr\Http\Client\ClientExceptionInterface;
use Psr\Http\Message\ResponseInterface;

/**
 * Base of every resource facade. Holds the client and exposes the request
 * helpers the generated `*.gen.php` methods call, so retries and the
 * once-and-reuse idempotency key stay in the core and never in a resource.
 */
abstract class Resource
{
    public function __construct(protected readonly Bird $client)
    {
    }

    /**
     * The second leg of a redirect download, taken without credentials. Its
     * failures surface as ConnectionException rather than through
     * ApiException::fromResponse — a storage XML body is no Bird error
     * envelope, and a 403 mapped that way would report the caller's own key as
     * lacking permission. $method is the SDK method that mints a fresh link.
     */
    protected function fetchStored(string $location, string $method): ResponseInterface
    {
        try {
            $stored = $this->client->sendUnauthenticated($location);
        } catch (ClientExceptionInterface $e) {
            throw new ConnectionException(
                'downloading media failed: ' . $e->getMessage() . '; call ' . $method . ' again for a fresh link',
                0,
                $e,
            );
        }
        if ($stored->getStatusCode() >= 300) {
            throw new ConnectionException(\sprintf(
                'storage refused the download link (status %d): the link expired or was refused, call %s again for a fresh link',
                $stored->getStatusCode(),
                $method,
            ));
        }

        return $stored;
    }

    /**
     * The filename a byte read's `Content-Disposition` declares. The server
     * sends an ASCII `filename` fallback and the RFC 5987 `filename*` original;
     * the original wins when it is there.
     */
    protected static function dispositionFilename(string $header): ?string
    {
        if (preg_match("/filename\\*\\s*=\\s*UTF-8''([^;]+)/i", $header, $extended) === 1) {
            $decoded = rawurldecode(trim($extended[1]));
            if (preg_match('//u', $decoded) === 1) {
                return $decoded;
            }
        }
        if (preg_match('/filename\s*=\s*(?:"([^"]*)"|([^;]+))/i', $header, $plain) !== 1) {
            return null;
        }
        $name = $plain[1] !== '' ? $plain[1] : trim($plain[2] ?? '');

        return $name === '' ? null : $name;
    }

    /**
     * Comma-joins the query keys the spec declares `explode: false`, whose
     * elements travel as one value rather than a repeated key. Named per
     * operation rather than applied to every array: the two forms sit side by
     * side on the wire, so joining wholesale would break a repeated filter.
     *
     * @param array<string, mixed>|null $query
     * @param list<string> $keys
     *
     * @return array<string, mixed>|null
     */
    protected static function joinCsv(?array $query, array $keys): ?array
    {
        if ($query === null) {
            return null;
        }
        foreach ($keys as $key) {
            if (!isset($query[$key]) || !\is_array($query[$key])) {
                continue;
            }
            // An empty array drops the key. Imploding it yields "", and a filter
            // present-but-empty is a different request from an absent one — the
            // repeated encoding this replaces emitted no key at all for it.
            if ($query[$key] === []) {
                unset($query[$key]);

                continue;
            }
            $query[$key] = implode(',', $query[$key]);
        }

        return $query;
    }

    protected static function bodyPageOptions(?RequestOptions $options, ?string $cursor): ?RequestOptions
    {
        if ($cursor === null || $options === null) {
            return $options;
        }

        return new RequestOptions(
            headers: array_filter($options->headers, static fn (string $key): bool => strtolower($key) !== 'idempotency-key', ARRAY_FILTER_USE_KEY),
            maxRetries: $options->maxRetries,
            realtime: $options->realtime,
        );
    }

    /**
     * @template T of object
     *
     * @param class-string<T> $responseClass
     * @param object|array<mixed>|null $body a wire model, or a list of them for a batch body
     * @param array<string, mixed>|null $query
     *
     * @return T
     * @param list<string>|null $schemes security schemes whose credentials this operation requires
     */
    protected function single(
        string $method,
        string $path,
        string $responseClass,
        object|array|null $body = null,
        ?array $query = null,
        ?RequestOptions $options = null,
        ?array $schemes = null,
    ): object {
        return $this->client->dispatch($method, $path, $responseClass, $body, $query, $options, $schemes);
    }

    /**
     * Denormalize an already-decoded array into a wire model, for a hand
     * override that must retype a field the generated normalizer left as a
     * raw array instead of the nested model it actually holds.
     *
     * @template T of object
     *
     * @param array<mixed> $data
     * @param class-string<T> $class
     *
     * @return T
     */
    protected function denormalize(array $data, string $class): object
    {
        return $this->client->denormalize($data, $class);
    }

    /**
     * A request whose response body is discarded (a delete or a 204 write).
     *
     * @param object|array<mixed>|null $body a wire model, or a list of them for a batch body
     * @param array<string, mixed>|null $query
     * @param list<string>|null $schemes security schemes whose credentials this operation requires
     */
    protected function none(
        string $method,
        string $path,
        object|array|null $body = null,
        ?array $query = null,
        ?RequestOptions $options = null,
        ?array $schemes = null,
    ): void {
        $this->client->dispatchVoid($method, $path, $body, $query, $options, $schemes);
    }

    /**
     * @template T of object
     *
     * @param class-string<T> $itemClass
     * @param \Closure(?string): object $fetchPage
     * @param \Closure(object): iterable<mixed> $items
     * @param \Closure(object): ?string $nextCursor
     *
     * @return Page<T>
     */
    protected function paginate(string $itemClass, \Closure $fetchPage, \Closure $items, \Closure $nextCursor): Page
    {
        return new Page($itemClass, $fetchPage, $items, $nextCursor);
    }

    /**
     * RFC 3339, with "Z" for a UTC offset instead of PHP's default "+00:00" —
     * the form every other surface writes for the same instant, and the one a
     * shared conformance vector pins. Lives here rather than on one resource
     * because the generated Wire normalizers all format a date as
     * `Y-m-d\TH:i:sP`, so every hand facade carrying a date-time needs it.
     * Fractional seconds are included only when non-zero and trimmed of
     * trailing zeros, since a truncated instant can order differently from the
     * one the caller supplied.
     */
    protected static function formatRfc3339(\DateTimeInterface $value): string
    {
        $offset = $value->getOffset() === 0 ? 'Z' : $value->format('P');

        return $value->format('Y-m-d\TH:i:s') . self::formatFraction($value) . $offset;
    }

    /**
     * The leading dot plus trimmed microseconds, or "" when the value carries
     * no sub-second component.
     */
    private static function formatFraction(\DateTimeInterface $value): string
    {
        $micros = $value->format('u');
        if ($micros === '000000') {
            return '';
        }

        return '.' . rtrim($micros, '0');
    }
}
