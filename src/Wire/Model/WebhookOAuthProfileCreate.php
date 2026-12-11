<?php

namespace MessageBird\Wire\Model;

class WebhookOAuthProfileCreate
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
     * Human-readable label for the OAuth profile, up to 128 characters.
     *
     * @var string|null
     */
    protected $name;
    /**
     * Public HTTPS OAuth 2.0 token endpoint URL, at most 2048 characters. Must not contain userinfo, query parameters, fragments, or private/loopback/link-local addresses.
     *
     * @var string|null
     */
    protected $tokenUrl;
    /**
     * OAuth 2.0 client identifier, up to 512 characters.
     *
     * @var string|null
     */
    protected $clientId;
    /**
     * OAuth 2.0 client secret stored encrypted at rest and never returned on reads.
     *
     * @var string|null
     */
    protected $clientSecret;
    /**
     * Optional OAuth scopes (RFC 6749 printable ASCII tokens without spaces, up to 50 items).
     *
     * @var list<string>|null
     */
    protected $scopes;
    /**
     * How `client_id` and `client_secret` are sent to `token_url` (default `client_secret_basic`).
     *
     * @var string|null
     */
    protected $authMethod;
    /**
     * Human-readable label for the OAuth profile, up to 128 characters.
     *
     * @return string|null
     */
    public function getName(): ?string
    {
        return $this->name;
    }
    /**
     * Human-readable label for the OAuth profile, up to 128 characters.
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
     * Public HTTPS OAuth 2.0 token endpoint URL, at most 2048 characters. Must not contain userinfo, query parameters, fragments, or private/loopback/link-local addresses.
     *
     * @return string|null
     */
    public function getTokenUrl(): ?string
    {
        return $this->tokenUrl;
    }
    /**
     * Public HTTPS OAuth 2.0 token endpoint URL, at most 2048 characters. Must not contain userinfo, query parameters, fragments, or private/loopback/link-local addresses.
     *
     * @param string|null $tokenUrl
     *
     * @return self
     */
    public function setTokenUrl(?string $tokenUrl): self
    {
        $this->initialized['tokenUrl'] = true;
        $this->tokenUrl = $tokenUrl;
        return $this;
    }
    /**
     * OAuth 2.0 client identifier, up to 512 characters.
     *
     * @return string|null
     */
    public function getClientId(): ?string
    {
        return $this->clientId;
    }
    /**
     * OAuth 2.0 client identifier, up to 512 characters.
     *
     * @param string|null $clientId
     *
     * @return self
     */
    public function setClientId(?string $clientId): self
    {
        $this->initialized['clientId'] = true;
        $this->clientId = $clientId;
        return $this;
    }
    /**
     * OAuth 2.0 client secret stored encrypted at rest and never returned on reads.
     *
     * @return string|null
     */
    public function getClientSecret(): ?string
    {
        return $this->clientSecret;
    }
    /**
     * OAuth 2.0 client secret stored encrypted at rest and never returned on reads.
     *
     * @param string|null $clientSecret
     *
     * @return self
     */
    public function setClientSecret(?string $clientSecret): self
    {
        $this->initialized['clientSecret'] = true;
        $this->clientSecret = $clientSecret;
        return $this;
    }
    /**
     * Optional OAuth scopes (RFC 6749 printable ASCII tokens without spaces, up to 50 items).
     *
     * @return list<string>|null
     */
    public function getScopes(): ?array
    {
        return $this->scopes;
    }
    /**
     * Optional OAuth scopes (RFC 6749 printable ASCII tokens without spaces, up to 50 items).
     *
     * @param list<string>|null $scopes
     *
     * @return self
     */
    public function setScopes(?array $scopes): self
    {
        $this->initialized['scopes'] = true;
        $this->scopes = $scopes;
        return $this;
    }
    /**
     * How `client_id` and `client_secret` are sent to `token_url` (default `client_secret_basic`).
     *
     * @return string|null
     */
    public function getAuthMethod(): ?string
    {
        return $this->authMethod;
    }
    /**
     * How `client_id` and `client_secret` are sent to `token_url` (default `client_secret_basic`).
     *
     * @param string|null $authMethod
     *
     * @return self
     */
    public function setAuthMethod(?string $authMethod): self
    {
        $this->initialized['authMethod'] = true;
        $this->authMethod = $authMethod;
        return $this;
    }
}
