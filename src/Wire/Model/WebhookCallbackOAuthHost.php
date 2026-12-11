<?php

namespace MessageBird\Wire\Model;

class WebhookCallbackOAuthHost extends \ArrayObject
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
     * Canonical lowercase ASCII hostname matching HTTPS port 443 direct callbacks.
     *
     * @var string|null
     */
    protected $host;
    /**
     * @var string|null
     */
    protected $oauthProfileId;
    /**
     * @var \DateTime|null
     */
    protected $createdAt;
    /**
     * @var \DateTime|null
     */
    protected $updatedAt;
    /**
     * Canonical lowercase ASCII hostname matching HTTPS port 443 direct callbacks.
     *
     * @return string|null
     */
    public function getHost(): ?string
    {
        return $this->host;
    }
    /**
     * Canonical lowercase ASCII hostname matching HTTPS port 443 direct callbacks.
     *
     * @param string|null $host
     *
     * @return self
     */
    public function setHost(?string $host): self
    {
        $this->initialized['host'] = true;
        $this->host = $host;
        return $this;
    }
    /**
     * @return string|null
     */
    public function getOauthProfileId(): ?string
    {
        return $this->oauthProfileId;
    }
    /**
     * @param string|null $oauthProfileId
     *
     * @return self
     */
    public function setOauthProfileId(?string $oauthProfileId): self
    {
        $this->initialized['oauthProfileId'] = true;
        $this->oauthProfileId = $oauthProfileId;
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
