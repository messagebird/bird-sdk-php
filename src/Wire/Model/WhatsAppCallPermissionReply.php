<?php

namespace MessageBird\Wire\Model;

/**
 * Whether you may call the contact on WhatsApp, and for how long.
 */
class WhatsAppCallPermissionReply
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
     * The contact's answer.
     *
     * @var string|null
     */
    protected $response;
    /**
     * Whether the permission never expires. Present only on `accept`; a temporary permission ends at `expires_at`.
     * 
     *
     * @var bool|null
     */
    protected $isPermanent;
    /**
     * When a temporary permission ends. Absent when the permission is permanent or the answer is `reject`.
     * 
     *
     * @var \DateTime|null
     */
    protected $expiresAt;
    /**
     * Who made the change. `user_action` is the contact's own choice. `automatic` is WhatsApp's: it grants a temporary permission after the contact calls you, and withdraws it after four unanswered calls in a row. Open enum: treat an unrecognized value as a future source.
     * 
     *
     * @var string|null
     */
    protected $source;
    /**
     * The contact's answer.
     *
     * @return string|null
     */
    public function getResponse(): ?string
    {
        return $this->response;
    }
    /**
     * The contact's answer.
     *
     * @param string|null $response
     *
     * @return self
     */
    public function setResponse(?string $response): self
    {
        $this->initialized['response'] = true;
        $this->response = $response;
        return $this;
    }
    /**
     * Whether the permission never expires. Present only on `accept`; a temporary permission ends at `expires_at`.
     * 
     *
     * @return bool|null
     */
    public function getIsPermanent(): ?bool
    {
        return $this->isPermanent;
    }
    /**
     * Whether the permission never expires. Present only on `accept`; a temporary permission ends at `expires_at`.
     *
     * @param bool|null $isPermanent
     *
     * @return self
     */
    public function setIsPermanent(?bool $isPermanent): self
    {
        $this->initialized['isPermanent'] = true;
        $this->isPermanent = $isPermanent;
        return $this;
    }
    /**
     * When a temporary permission ends. Absent when the permission is permanent or the answer is `reject`.
     * 
     *
     * @return \DateTime|null
     */
    public function getExpiresAt(): ?\DateTime
    {
        return $this->expiresAt;
    }
    /**
     * When a temporary permission ends. Absent when the permission is permanent or the answer is `reject`.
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
    /**
     * Who made the change. `user_action` is the contact's own choice. `automatic` is WhatsApp's: it grants a temporary permission after the contact calls you, and withdraws it after four unanswered calls in a row. Open enum: treat an unrecognized value as a future source.
     * 
     *
     * @return string|null
     */
    public function getSource(): ?string
    {
        return $this->source;
    }
    /**
     * Who made the change. `user_action` is the contact's own choice. `automatic` is WhatsApp's: it grants a temporary permission after the contact calls you, and withdraws it after four unanswered calls in a row. Open enum: treat an unrecognized value as a future source.
     *
     * @param string|null $source
     *
     * @return self
     */
    public function setSource(?string $source): self
    {
        $this->initialized['source'] = true;
        $this->source = $source;
        return $this;
    }
}
