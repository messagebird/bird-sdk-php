<?php

declare(strict_types=1);

namespace MessageBird\Exception;

use MessageBird\Core\Serializer;
use MessageBird\Wire\Model\ErrorDetail;
use MessageBird\Wire\Model\IncompletePeriodErrorContext;
use MessageBird\Wire\Model\NextAction;
use MessageBird\Wire\Model\RateLimitErrorContext;
use MessageBird\Wire\Model\QuotaErrorContext;

/**
 * An error the API returned. The error `type` is read from the response body,
 * never inferred from the HTTP status: a 400 whose body says `validation_error`
 * surfaces with that type, not a generic bad-request.
 *
 * This is the single error-mapping site (fromResponse). A future typed subtree
 * (rate-limit, validation) hangs off this class.
 */
final class ApiException extends BirdException
{
    /**
     * @param list<NextAction> $next       the recovery steps, in the order to take them.
     *                                     Read `getKind()` before `getOperation()`: only an
     *                                     `operation` step carries one, and a kind this
     *                                     version does not know is display-only.
     * @param QuotaErrorContext|null $quota the quota limit that refused a resource change;
     *                                     null unless a quota refused the request. Its scope
     *                                     is `organization` or `workspace`.
     * @param RateLimitErrorContext|null $rateLimit the rate-limit policy limit that refused the
     *                                     request; null except on a `rate_limit_error` from
     *                                     a policy. Its scope is `organization` or `workspace`.
     * @param string|null $param           the request input or pointer that caused the refusal;
     *                                     null when the error does not name a specific input.
     * @param list<ErrorDetail> $details   per-field validation or boundary details returned by
     *                                     the server, such as an E04072 earliest-date message.
     * @param string|null $requestId       the ID to quote when contacting support: the error
     *                                     body's `request_id`, or the `X-Request-Id` response
     *                                     header when the body carries none.
     * @param string|null $docUrl          the docs page for `$errorCode`; null when the response
     *                                     carried none, such as one from a proxy.
     * @param string|null $vendorCode      a verbatim code from an external system, such as an
     *                                     SMTP reply or a payment decline code.
     * @param int|null $retryAfter         the server's minimum retry delay in seconds,
     *                                     or null when the response has no usable Retry-After header.
     * @param IncompletePeriodErrorContext|null $incompletePeriod the incomplete sub-range when
     *                                     per-value tag statistics are unavailable (`E01038`).
     */
    public function __construct(
        string $message,
        public readonly int $status,
        public readonly ?string $type = null,
        // Not $code: \Exception already reserves $code (int).
        public readonly ?string $errorCode = null,
        public readonly ?string $remediation = null,
        public readonly array $next = [],
        public readonly ?QuotaErrorContext $quota = null,
        public readonly ?RateLimitErrorContext $rateLimit = null,
        public readonly ?string $param = null,
        public readonly array $details = [],
        public readonly ?string $requestId = null,
        public readonly ?string $docUrl = null,
        public readonly ?string $vendorCode = null,
        public readonly ?int $retryAfter = null,
        public readonly ?IncompletePeriodErrorContext $incompletePeriod = null,
    ) {
        parent::__construct($message);
    }

    /**
     * @param string $requestIdHeader the `X-Request-Id` response header, used when the body
     *                                carries no `request_id` (a proxy's error has no Bird body)
     */
    public static function fromResponse(int $status, string $body, string $requestIdHeader = '', ?int $retryAfter = null): self
    {
        $type = null;
        $errorCode = null;
        $message = "HTTP {$status}";
        $remediation = null;
        $next = [];
        $rateLimit = null;
        $quota = null;
        $param = null;
        $details = [];
        $requestId = $requestIdHeader !== '' ? $requestIdHeader : null;
        $docUrl = null;
        $vendorCode = null;
        $incompletePeriod = null;

        $decoded = json_decode($body, true);
        if (is_array($decoded) && isset($decoded['error']) && is_array($decoded['error'])) {
            $error = $decoded['error'];
            $type = self::wireString($error, 'type');
            $errorCode = self::wireString($error, 'code');
            $message = self::wireString($error, 'message') ?? $message;
            $remediation = self::wireString($error, 'remediation');
            $param = self::wireString($error, 'param');
            $requestId = self::wireString($error, 'request_id') ?? $requestId;
            $docUrl = self::wireString($error, 'doc_url');
            $vendorCode = self::wireString($error, 'vendor_code');

            $serializer = new Serializer();
            $next = self::wireList($serializer, $error['next'] ?? null, NextAction::class);
            $rateLimit = self::wireObject($serializer, $error['rate_limit'] ?? null, RateLimitErrorContext::class);
            $quota = self::wireObject($serializer, $error['quota'] ?? null, QuotaErrorContext::class);
            $details = self::wireList($serializer, $error['details'] ?? null, ErrorDetail::class);
            $incompletePeriod = self::wireObject($serializer, $error['incomplete_period'] ?? null, IncompletePeriodErrorContext::class);
        }

        return new self($message, $status, $type, $errorCode, $remediation, $next, $quota, $rateLimit, $param, $details, $requestId, $docUrl, $vendorCode, $retryAfter, $incompletePeriod);
    }

    /** @param array<mixed> $error */
    private static function wireString(array $error, string $key): ?string
    {
        return isset($error[$key]) && is_string($error[$key]) ? $error[$key] : null;
    }

    /**
     * One nested wire object, typed the same way as wireList and dropped rather
     * than raised when it does not denormalize.
     *
     * @template T of object
     *
     * @param class-string<T> $class
     *
     * @return T|null
     */
    private static function wireObject(Serializer $serializer, mixed $raw, string $class): ?object
    {
        if (!is_array($raw)) {
            return null;
        }
        try {
            return $serializer->denormalize($raw, $class);
        } catch (\Throwable) {
            return null;
        }
    }

    /**
     * Type the nested recovery arrays through the generated wire normalizers, so
     * this layer holds no second hand-written copy of a shape the spec already
     * describes. Anything the server sends that does not denormalize is dropped
     * rather than raised: an error response must always arrive as its own error,
     * never as a parse failure standing in for it.
     *
     * @template T of object
     *
     * @param class-string<T> $class
     *
     * @return list<T>
     */
    private static function wireList(Serializer $serializer, mixed $raw, string $class): array
    {
        if (!is_array($raw)) {
            return [];
        }

        $models = [];
        foreach ($raw as $item) {
            if (!is_array($item)) {
                continue;
            }
            try {
                $models[] = $serializer->denormalize($item, $class);
            } catch (\Throwable) {
                continue;
            }
        }

        return $models;
    }
}
