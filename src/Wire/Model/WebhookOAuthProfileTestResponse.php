<?php

namespace MessageBird\Wire\Model;

class WebhookOAuthProfileTestResponse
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
     * Whether the OAuth token endpoint returned a valid Bearer access token.
     *
     * @var string|null
     */
    protected $status;
    /**
     * Clamped token lifetime in seconds when `status` is `succeeded`.
     *
     * @var int|null
     */
    protected $expiresIn;
    /**
     * Safe Bird-owned error message when `status` is `failed`.
     *
     * @var string|null
     */
    protected $error;
    /**
     * HTTP status code returned by the token endpoint, or null when no HTTP response was received.
     *
     * @var int|null
     */
    protected $responseStatusCode;
    /**
     * Round-trip duration of the token request in milliseconds.
     *
     * @var int|null
     */
    protected $responseDurationMs;
    /**
     * Whether the OAuth token endpoint returned a valid Bearer access token.
     *
     * @return string|null
     */
    public function getStatus(): ?string
    {
        return $this->status;
    }
    /**
     * Whether the OAuth token endpoint returned a valid Bearer access token.
     *
     * @param string|null $status
     *
     * @return self
     */
    public function setStatus(?string $status): self
    {
        $this->initialized['status'] = true;
        $this->status = $status;
        return $this;
    }
    /**
     * Clamped token lifetime in seconds when `status` is `succeeded`.
     *
     * @return int|null
     */
    public function getExpiresIn(): ?int
    {
        return $this->expiresIn;
    }
    /**
     * Clamped token lifetime in seconds when `status` is `succeeded`.
     *
     * @param int|null $expiresIn
     *
     * @return self
     */
    public function setExpiresIn(?int $expiresIn): self
    {
        $this->initialized['expiresIn'] = true;
        $this->expiresIn = $expiresIn;
        return $this;
    }
    /**
     * Safe Bird-owned error message when `status` is `failed`.
     *
     * @return string|null
     */
    public function getError(): ?string
    {
        return $this->error;
    }
    /**
     * Safe Bird-owned error message when `status` is `failed`.
     *
     * @param string|null $error
     *
     * @return self
     */
    public function setError(?string $error): self
    {
        $this->initialized['error'] = true;
        $this->error = $error;
        return $this;
    }
    /**
     * HTTP status code returned by the token endpoint, or null when no HTTP response was received.
     *
     * @return int|null
     */
    public function getResponseStatusCode(): ?int
    {
        return $this->responseStatusCode;
    }
    /**
     * HTTP status code returned by the token endpoint, or null when no HTTP response was received.
     *
     * @param int|null $responseStatusCode
     *
     * @return self
     */
    public function setResponseStatusCode(?int $responseStatusCode): self
    {
        $this->initialized['responseStatusCode'] = true;
        $this->responseStatusCode = $responseStatusCode;
        return $this;
    }
    /**
     * Round-trip duration of the token request in milliseconds.
     *
     * @return int|null
     */
    public function getResponseDurationMs(): ?int
    {
        return $this->responseDurationMs;
    }
    /**
     * Round-trip duration of the token request in milliseconds.
     *
     * @param int|null $responseDurationMs
     *
     * @return self
     */
    public function setResponseDurationMs(?int $responseDurationMs): self
    {
        $this->initialized['responseDurationMs'] = true;
        $this->responseDurationMs = $responseDurationMs;
        return $this;
    }
}
