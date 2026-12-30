<?php

namespace MessageBird\Wire\Model;

/**
 * A limit WhatsApp places on calls in one direction.
 */
class WhatsAppNumberCallingRestriction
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
     * Which calls are meant: `inbound` calls from contacts to your number, or `outbound` calls from your number to contacts.
     *
     * @var string|null
     */
    protected $direction;
    /**
     * Why WhatsApp placed the limit, in its own words. Empty when WhatsApp gave no reason.
     *
     * @var string|null
     */
    protected $description;
    /**
     * When WhatsApp lifts the limit. `null` when it gave no end.
     *
     * @var \DateTime|null
     */
    protected $expiresAt;
    /**
     * Which calls are meant: `inbound` calls from contacts to your number, or `outbound` calls from your number to contacts.
     *
     * @return string|null
     */
    public function getDirection(): ?string
    {
        return $this->direction;
    }
    /**
     * Which calls are meant: `inbound` calls from contacts to your number, or `outbound` calls from your number to contacts.
     *
     * @param string|null $direction
     *
     * @return self
     */
    public function setDirection(?string $direction): self
    {
        $this->initialized['direction'] = true;
        $this->direction = $direction;
        return $this;
    }
    /**
     * Why WhatsApp placed the limit, in its own words. Empty when WhatsApp gave no reason.
     *
     * @return string|null
     */
    public function getDescription(): ?string
    {
        return $this->description;
    }
    /**
     * Why WhatsApp placed the limit, in its own words. Empty when WhatsApp gave no reason.
     *
     * @param string|null $description
     *
     * @return self
     */
    public function setDescription(?string $description): self
    {
        $this->initialized['description'] = true;
        $this->description = $description;
        return $this;
    }
    /**
     * When WhatsApp lifts the limit. `null` when it gave no end.
     *
     * @return \DateTime|null
     */
    public function getExpiresAt(): ?\DateTime
    {
        return $this->expiresAt;
    }
    /**
     * When WhatsApp lifts the limit. `null` when it gave no end.
     *
     * @param \DateTime|null $expiresAt
     *
     * @return self
     */
    public function setExpiresAt(?\DateTime $expiresAt): self
    {
        $this->initialized['expiresAt'] = true;
        $this->expiresAt = $expiresAt;
        return $this;
    }
}
