<?php

namespace MessageBird\Wire\Model;

class WebhookOAuthProfile extends \ArrayObject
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
     * @var string|null
     */
    protected $id;
    /**
     * Human-readable label for the OAuth profile.
     *
     * @var string|null
     */
    protected $name;
    /**
     * HTTPS OAuth 2.0 token endpoint URL (no userinfo, query parameters, or fragments).
     *
     * @var string|null
     */
    protected $tokenUrl;
    /**
     * OAuth 2.0 client identifier sent during `client_credentials` token requests.
     *
     * @var string|null
     */
    protected $clientId;
    /**
     * OAuth scopes requested on token fetches (space-joined into `scope`).
     *
     * @var list<string>|null
     */
    protected $scopes;
    /**
     * How `client_id` and `client_secret` are sent to `token_url`.
     *
     * @var string|null
     */
    protected $authMethod;
    /**
     * Suggested next actions after creating or updating this OAuth profile.
     *
     * @var list<NextAction>|null
     */
    protected $next;
    /**
     * @var \DateTime|null
     */
    protected $createdAt;
    /**
     * @var \DateTime|null
     */
    protected $updatedAt;
    /**
     * @return string|null
     */
    public function getId(): ?string
    {
        return $this->id;
    }
    /**
     * @param string|null $id
     *
     * @return self
     */
    public function setId(?string $id): self
    {
        $this->initialized['id'] = true;
        $this->id = $id;
        return $this;
    }
    /**
     * Human-readable label for the OAuth profile.
     *
     * @return string|null
     */
    public function getName(): ?string
    {
        return $this->name;
    }
    /**
     * Human-readable label for the OAuth profile.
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
     * HTTPS OAuth 2.0 token endpoint URL (no userinfo, query parameters, or fragments).
     *
     * @return string|null
     */
    public function getTokenUrl(): ?string
    {
        return $this->tokenUrl;
    }
    /**
     * HTTPS OAuth 2.0 token endpoint URL (no userinfo, query parameters, or fragments).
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
     * OAuth 2.0 client identifier sent during `client_credentials` token requests.
     *
     * @return string|null
     */
    public function getClientId(): ?string
    {
        return $this->clientId;
    }
    /**
     * OAuth 2.0 client identifier sent during `client_credentials` token requests.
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
     * OAuth scopes requested on token fetches (space-joined into `scope`).
     *
     * @return list<string>|null
     */
    public function getScopes(): ?array
    {
        return $this->scopes;
    }
    /**
     * OAuth scopes requested on token fetches (space-joined into `scope`).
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
     * How `client_id` and `client_secret` are sent to `token_url`.
     *
     * @return string|null
     */
    public function getAuthMethod(): ?string
    {
        return $this->authMethod;
    }
    /**
     * How `client_id` and `client_secret` are sent to `token_url`.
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
    /**
     * Suggested next actions after creating or updating this OAuth profile.
     *
     * @return list<NextAction>|null
     */
    public function getNext(): ?array
    {
        return $this->next;
    }
    /**
     * Suggested next actions after creating or updating this OAuth profile.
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
     * @return \DateTime|null
     */
    public function getCreatedAt(): ?\DateTime
    {
        return $this->createdAt;
    }
    /**
     * @param \DateTime|null $createdAt
     *
     * @return self
     */
    public function setCreatedAt(?\DateTime $createdAt): self
    {
        $this->initialized['createdAt'] = true;
        $this->createdAt = $createdAt;
        return $this;
    }
    /**
     * @return \DateTime|null
     */
    public function getUpdatedAt(): ?\DateTime
    {
        return $this->updatedAt;
    }
    /**
     * @param \DateTime|null $updatedAt
     *
     * @return self
     */
    public function setUpdatedAt(?\DateTime $updatedAt): self
    {
        $this->initialized['updatedAt'] = true;
        $this->updatedAt = $updatedAt;
        return $this;
    }
}
