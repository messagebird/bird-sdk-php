<?php

namespace MessageBird\Wire\Model;

/**
 * A retryable failure to read the price. Retry a GET of the number; do not repeat a completed write. `null` when the price was read or no price applies.
 */
class NumberPricingError extends \ArrayObject
{
    /**
     * @var array
     */
    protected $initialized = [];
    public function isInitialized($property): bool
    {
        return array_key_exists($property, $this->initialized);
    }
    /**
     * Broad category for coarse client branching.
     *
     * @var string|null
     */
    protected $type;
    /**
     * Opaque, stable, unique error identifier. Never reused.
     *
     * @var string|null
     */
    protected $code;
    /**
     * Human-readable slug for log readability. Paired with code, never replaces it.
     *
     * @var string|null
     */
    protected $name;
    /**
     * Human-readable description. Not stable; clients must not parse it.
     *
     * @var string|null
     */
    protected $message;
    /**
     * Identifies the offending field. Omitted when not applicable.
     *
     * @var string|null
     */
    protected $param;
    /**
     * Stable link to the docs page for this error code.
     *
     * @var string|null
     */
    protected $docUrl;
    /**
     * Request correlation ID for support and troubleshooting. Also returned in the `X-Request-Id` response header.
     *
     * @var string|null
     */
    protected $requestId;
    /**
     * Verbatim error code from an external system, such as an SMTP response code or a payment decline code. Present only when the code may help you resolve the error.
     * 
     *
     * @var string|null
     */
    protected $vendorCode;
    /**
     * Per-field validation errors. Present only on validation_error responses.
     *
     * @var list<ErrorDetail>|null
     */
    protected $details;
    /**
     * A human-readable next step to resolve this error. Present when a recovery is known.
     *
     * @var string|null
     */
    protected $remediation;
    /**
     * The steps that resolve this error. Perform them in order, re-reading after each; a `wait` or `terminal` step is always last. Present for errors with a well-defined recovery, such as unmet preconditions and conflicts.
     * 
     *
     * @var list<NextAction>|null
     */
    protected $next;
    /**
     * The rate-limit policy that refused the request. Present only on `rate_limit_error` responses from a rate-limit policy. A workspace-targeted request is checked against its organization's limit and any limit set for its workspace; the organization limit is reported when both are exhausted.
     * 
     *
     * @var RateLimitErrorContext|null
     */
    protected $rateLimit;
    /**
     * The quota limit that refused a resource change. A change in a workspace is checked against its organization's limit and its workspace's limit, whether set manually or derived from the organization's automatic allocation; the organization limit is reported when both refuse. When scope is workspace, follow the response remediation instead of the error code's organization-wide recovery guidance. An organization administrator can adjust the workspace limit or the automatic allocation; the shared organization limit still applies. Bird sets the mTLS limits, so for those, contact your Bird representative.
     * 
     *
     * @var QuotaErrorContext|null
     */
    protected $quota;
    /**
     * Time range and cause for an `E01038` refusal when requested tag statistics span buckets affected by monthly tag cardinality caps or an ingestion gap.
     * 
     *
     * @var IncompletePeriodErrorContext|null
     */
    protected $incompletePeriod;
    /**
     * Broad category for coarse client branching.
     *
     * @return string|null
     */
    public function getType(): ?string
    {
        return $this->type;
    }
    /**
     * Broad category for coarse client branching.
     *
     * @param string|null $type
     *
     * @return self
     */
    public function setType(?string $type): self
    {
        $this->initialized['type'] = true;
        $this->type = $type;
        return $this;
    }
    /**
     * Opaque, stable, unique error identifier. Never reused.
     *
     * @return string|null
     */
    public function getCode(): ?string
    {
        return $this->code;
    }
    /**
     * Opaque, stable, unique error identifier. Never reused.
     *
     * @param string|null $code
     *
     * @return self
     */
    public function setCode(?string $code): self
    {
        $this->initialized['code'] = true;
        $this->code = $code;
        return $this;
    }
    /**
     * Human-readable slug for log readability. Paired with code, never replaces it.
     *
     * @return string|null
     */
    public function getName(): ?string
    {
        return $this->name;
    }
    /**
     * Human-readable slug for log readability. Paired with code, never replaces it.
     *
     * @param string|null $name
     *
     * @return self
     */
    public function setName(?string $name): self
    {
        $this->initialized['name'] = true;
        $this->name = $name;
        return $this;
    }
    /**
     * Human-readable description. Not stable; clients must not parse it.
     *
     * @return string|null
     */
    public function getMessage(): ?string
    {
        return $this->message;
    }
    /**
     * Human-readable description. Not stable; clients must not parse it.
     *
     * @param string|null $message
     *
     * @return self
     */
    public function setMessage(?string $message): self
    {
        $this->initialized['message'] = true;
        $this->message = $message;
        return $this;
    }
    /**
     * Identifies the offending field. Omitted when not applicable.
     *
     * @return string|null
     */
    public function getParam(): ?string
    {
        return $this->param;
    }
    /**
     * Identifies the offending field. Omitted when not applicable.
     *
     * @param string|null $param
     *
     * @return self
     */
    public function setParam(?string $param): self
    {
        $this->initialized['param'] = true;
        $this->param = $param;
        return $this;
    }
    /**
     * Stable link to the docs page for this error code.
     *
     * @return string|null
     */
    public function getDocUrl(): ?string
    {
        return $this->docUrl;
    }
    /**
     * Stable link to the docs page for this error code.
     *
     * @param string|null $docUrl
     *
     * @return self
     */
    public function setDocUrl(?string $docUrl): self
    {
        $this->initialized['docUrl'] = true;
        $this->docUrl = $docUrl;
        return $this;
    }
    /**
     * Request correlation ID for support and troubleshooting. Also returned in the `X-Request-Id` response header.
     *
     * @return string|null
     */
    public function getRequestId(): ?string
    {
        return $this->requestId;
    }
    /**
     * Request correlation ID for support and troubleshooting. Also returned in the `X-Request-Id` response header.
     *
     * @param string|null $requestId
     *
     * @return self
     */
    public function setRequestId(?string $requestId): self
    {
        $this->initialized['requestId'] = true;
        $this->requestId = $requestId;
        return $this;
    }
    /**
     * Verbatim error code from an external system, such as an SMTP response code or a payment decline code. Present only when the code may help you resolve the error.
     * 
     *
     * @return string|null
     */
    public function getVendorCode(): ?string
    {
        return $this->vendorCode;
    }
    /**
     * Verbatim error code from an external system, such as an SMTP response code or a payment decline code. Present only when the code may help you resolve the error.
     *
     * @param string|null $vendorCode
     *
     * @return self
     */
    public function setVendorCode(?string $vendorCode): self
    {
        $this->initialized['vendorCode'] = true;
        $this->vendorCode = $vendorCode;
        return $this;
    }
    /**
     * Per-field validation errors. Present only on validation_error responses.
     *
     * @return list<ErrorDetail>|null
     */
    public function getDetails(): ?array
    {
        return $this->details;
    }
    /**
     * Per-field validation errors. Present only on validation_error responses.
     *
     * @param list<ErrorDetail>|null $details
     *
     * @return self
     */
    public function setDetails(?array $details): self
    {
        $this->initialized['details'] = true;
        $this->details = $details;
        return $this;
    }
    /**
     * A human-readable next step to resolve this error. Present when a recovery is known.
     *
     * @return string|null
     */
    public function getRemediation(): ?string
    {
        return $this->remediation;
    }
    /**
     * A human-readable next step to resolve this error. Present when a recovery is known.
     *
     * @param string|null $remediation
     *
     * @return self
     */
    public function setRemediation(?string $remediation): self
    {
        $this->initialized['remediation'] = true;
        $this->remediation = $remediation;
        return $this;
    }
    /**
     * The steps that resolve this error. Perform them in order, re-reading after each; a `wait` or `terminal` step is always last. Present for errors with a well-defined recovery, such as unmet preconditions and conflicts.
     * 
     *
     * @return list<NextAction>|null
     */
    public function getNext(): ?array
    {
        return $this->next;
    }
    /**
     * The steps that resolve this error. Perform them in order, re-reading after each; a `wait` or `terminal` step is always last. Present for errors with a well-defined recovery, such as unmet preconditions and conflicts.
     *
     * @param list<NextAction>|null $next
     *
     * @return self
     */
    public function setNext(?array $next): self
    {
        $this->initialized['next'] = true;
        $this->next = $next;
        return $this;
    }
    /**
     * The rate-limit policy that refused the request. Present only on `rate_limit_error` responses from a rate-limit policy. A workspace-targeted request is checked against its organization's limit and any limit set for its workspace; the organization limit is reported when both are exhausted.
     * 
     *
     * @return RateLimitErrorContext|null
     */
    public function getRateLimit(): ?RateLimitErrorContext
    {
        return $this->rateLimit;
    }
    /**
     * The rate-limit policy that refused the request. Present only on `rate_limit_error` responses from a rate-limit policy. A workspace-targeted request is checked against its organization's limit and any limit set for its workspace; the organization limit is reported when both are exhausted.
     *
     * @param RateLimitErrorContext|null $rateLimit
     *
     * @return self
     */
    public function setRateLimit(?RateLimitErrorContext $rateLimit): self
    {
        $this->initialized['rateLimit'] = true;
        $this->rateLimit = $rateLimit;
        return $this;
    }
    /**
     * The quota limit that refused a resource change. A change in a workspace is checked against its organization's limit and its workspace's limit, whether set manually or derived from the organization's automatic allocation; the organization limit is reported when both refuse. When scope is workspace, follow the response remediation instead of the error code's organization-wide recovery guidance. An organization administrator can adjust the workspace limit or the automatic allocation; the shared organization limit still applies. Bird sets the mTLS limits, so for those, contact your Bird representative.
     * 
     *
     * @return QuotaErrorContext|null
     */
    public function getQuota(): ?QuotaErrorContext
    {
        return $this->quota;
    }
    /**
     * The quota limit that refused a resource change. A change in a workspace is checked against its organization's limit and its workspace's limit, whether set manually or derived from the organization's automatic allocation; the organization limit is reported when both refuse. When scope is workspace, follow the response remediation instead of the error code's organization-wide recovery guidance. An organization administrator can adjust the workspace limit or the automatic allocation; the shared organization limit still applies. Bird sets the mTLS limits, so for those, contact your Bird representative.
     *
     * @param QuotaErrorContext|null $quota
     *
     * @return self
     */
    public function setQuota(?QuotaErrorContext $quota): self
    {
        $this->initialized['quota'] = true;
        $this->quota = $quota;
        return $this;
    }
    /**
     * Time range and cause for an `E01038` refusal when requested tag statistics span buckets affected by monthly tag cardinality caps or an ingestion gap.
     * 
     *
     * @return IncompletePeriodErrorContext|null
     */
    public function getIncompletePeriod(): ?IncompletePeriodErrorContext
    {
        return $this->incompletePeriod;
    }
    /**
     * Time range and cause for an `E01038` refusal when requested tag statistics span buckets affected by monthly tag cardinality caps or an ingestion gap.
     *
     * @param IncompletePeriodErrorContext|null $incompletePeriod
     *
     * @return self
     */
    public function setIncompletePeriod(?IncompletePeriodErrorContext $incompletePeriod): self
    {
        $this->initialized['incompletePeriod'] = true;
        $this->incompletePeriod = $incompletePeriod;
        return $this;
    }
}
