<?php

namespace MessageBird\Wire\Model;

class WebhookOAuthProfileUpdate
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
     * Replacement label for the OAuth profile. Omit to keep the current name.
     *
     * @var string|null
     */
    protected $name;
    /**
     * Replacement public HTTPS OAuth 2.0 token endpoint URL. Changing `token_url` requires supplying `client_secret` in the same request.
     *
     * @var string|null
     */
    protected $tokenUrl;
    /**
     * Replacement OAuth 2.0 client identifier. Omit to keep the current value.
     *
     * @var string|null
     */
    protected $clientId;
    /**
     * Replacement OAuth 2.0 client secret. Required whenever `token_url` changes.
     *
     * @var string|null
     */
    protected $clientSecret;
    /**
     * Replacement OAuth scopes list. Omit to keep the current scopes.
     *
     * @var list<string>|null
     */
    protected $scopes;
    /**
     * Replacement client authentication method. Omit to keep the current method.
     *
     * @var string|null
     */
    protected $authMethod;
    /**
     * Replacement label for the OAuth profile. Omit to keep the current name.
     *
     * @return string|null
     */
    public function getName(): ?string
    {
        return $this->name;
    }
    /**
     * Replacement label for the OAuth profile. Omit to keep the current name.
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
     * Replacement public HTTPS OAuth 2.0 token endpoint URL. Changing `token_url` requires supplying `client_secret` in the same request.
     *
     * @return string|null
     */
    public function getTokenUrl(): ?string
    {
        return $this->tokenUrl;
    }
    /**
     * Replacement public HTTPS OAuth 2.0 token endpoint URL. Changing `token_url` requires supplying `client_secret` in the same request.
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
     * Replacement OAuth 2.0 client identifier. Omit to keep the current value.
     *
     * @return string|null
     */
    public function getClientId(): ?string
    {
        return $this->clientId;
    }
    /**
     * Replacement OAuth 2.0 client identifier. Omit to keep the current value.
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
     * Replacement OAuth 2.0 client secret. Required whenever `token_url` changes.
     *
     * @return string|null
     */
    public function getClientSecret(): ?string
    {
        return $this->clientSecret;
    }
    /**
     * Replacement OAuth 2.0 client secret. Required whenever `token_url` changes.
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
     * Replacement OAuth scopes list. Omit to keep the current scopes.
     *
     * @return list<string>|null
     */
    public function getScopes(): ?array
    {
        return $this->scopes;
    }
    /**
     * Replacement OAuth scopes list. Omit to keep the current scopes.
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
     * Replacement client authentication method. Omit to keep the current method.
     *
     * @return string|null
     */
    public function getAuthMethod(): ?string
    {
        return $this->authMethod;
    }
    /**
     * Replacement client authentication method. Omit to keep the current method.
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
