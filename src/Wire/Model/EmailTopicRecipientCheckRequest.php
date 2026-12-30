<?php

namespace MessageBird\Wire\Model;

/**
 * Check whether a recipient's preferences allow marketing email for this topic and Brand.
 */
class EmailTopicRecipientCheckRequest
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
     * Recipient email address to evaluate.
     *
     * @var string|null
     */
    protected $email;
    /**
     * Brand whose preferences to evaluate. Omit or pass `null` to use the workspace's default Brand.
     *
     * @var string|null
     */
    protected $brandId;
    /**
     * Recipient email address to evaluate.
     *
     * @return string|null
     */
    public function getEmail(): ?string
    {
        return $this->email;
    }
    /**
     * Recipient email address to evaluate.
     *
     * @param string|null $email
     *
     * @return self
     */
    public function setEmail(?string $email): self
    {
        $this->initialized['email'] = true;
        $this->email = $email;
        return $this;
    }
    /**
     * Brand whose preferences to evaluate. Omit or pass `null` to use the workspace's default Brand.
     *
     * @return string|null
     */
    public function getBrandId(): ?string
    {
        return $this->brandId;
    }
    /**
     * Brand whose preferences to evaluate. Omit or pass `null` to use the workspace's default Brand.
     *
     * @param string|null $brandId
     *
     * @return self
     */
    public function setBrandId(?string $brandId): self
    {
        $this->initialized['brandId'] = true;
        $this->brandId = $brandId;
        return $this;
    }
}
