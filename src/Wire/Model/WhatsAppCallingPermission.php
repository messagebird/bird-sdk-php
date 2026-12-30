<?php

namespace MessageBird\Wire\Model;

/**
 * A contact's live permission for one of your WhatsApp numbers to call them. The contact grants it by accepting a call permission request, or by calling you. It is temporary until `expires_at`, or permanent until the contact withdraws it. A new grant while the permission is live updates it in place and keeps its ID. When the contact rejects or withdraws it, or WhatsApp withdraws it after unanswered calls, the permission is deleted. An expired temporary permission is no longer returned. A later grant creates a new permission with a new ID.
 */
class WhatsAppCallingPermission extends \ArrayObject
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
     * @var \DateTime|null
     */
    protected $createdAt;
    /**
     * @var \DateTime|null
     */
    protected $updatedAt;
    /**
     * @var string|null
     */
    protected $id;
    /**
     * Your WhatsApp business phone number the permission lets you call from, in E.164 format. It stays the same when you remove the number.
     * 
     *
     * @var string|null
     */
    protected $from;
    /**
     * The contact you may call.
     *
     * @var WhatsAppCallingPermissionTo|null
     */
    protected $to;
    /**
     * Whether the permission lasts until the contact withdraws it. A temporary permission ends at `expires_at`.
     *
     * @var bool|null
     */
    protected $isPermanent;
    /**
     * When a temporary permission ends. Null when the permission is permanent.
     *
     * @var \DateTime|null
     */
    protected $expiresAt;
    /**
     * Your most recent call permission request that the contact accepted. Null when WhatsApp granted the permission because the contact called you, or when Bird could not match the contact's reply to your request.
     * 
     *
     * @var string|null
     */
    protected $requestMessageId;
    /**
     * @var string|null
     */
    protected $replyMessageId;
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
     * Your WhatsApp business phone number the permission lets you call from, in E.164 format. It stays the same when you remove the number.
     * 
     *
     * @return string|null
     */
    public function getFrom(): ?string
    {
        return $this->from;
    }
    /**
     * Your WhatsApp business phone number the permission lets you call from, in E.164 format. It stays the same when you remove the number.
     *
     * @param string|null $from
     *
     * @return self
     */
    public function setFrom(?string $from): self
    {
        $this->initialized['from'] = true;
        $this->from = $from;
        return $this;
    }
    /**
     * The contact you may call.
     *
     * @return WhatsAppCallingPermissionTo|null
     */
    public function getTo(): ?WhatsAppCallingPermissionTo
    {
        return $this->to;
    }
    /**
     * The contact you may call.
     *
     * @param WhatsAppCallingPermissionTo|WhatsAppCallingPermissionRecipient|array|null $to
     *
     * @return self
     */
    public function setTo($to): self
    {
        $this->initialized['to'] = true;
        $this->to = \MessageBird\Core\ModelWrapper::normalize($to, WhatsAppCallingPermissionTo::class);
        return $this;
    }
    /**
     * Whether the permission lasts until the contact withdraws it. A temporary permission ends at `expires_at`.
     *
     * @return bool|null
     */
    public function getIsPermanent(): ?bool
    {
        return $this->isPermanent;
    }
    /**
     * Whether the permission lasts until the contact withdraws it. A temporary permission ends at `expires_at`.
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
     * When a temporary permission ends. Null when the permission is permanent.
     *
     * @return \DateTime|null
     */
    public function getExpiresAt(): ?\DateTime
    {
        return $this->expiresAt;
    }
    /**
     * When a temporary permission ends. Null when the permission is permanent.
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
     * Your most recent call permission request that the contact accepted. Null when WhatsApp granted the permission because the contact called you, or when Bird could not match the contact's reply to your request.
     * 
     *
     * @return string|null
     */
    public function getRequestMessageId(): ?string
    {
        return $this->requestMessageId;
    }
    /**
     * Your most recent call permission request that the contact accepted. Null when WhatsApp granted the permission because the contact called you, or when Bird could not match the contact's reply to your request.
     *
     * @param string|null $requestMessageId
     *
     * @return self
     */
    public function setRequestMessageId(?string $requestMessageId): self
    {
        $this->initialized['requestMessageId'] = true;
        $this->requestMessageId = $requestMessageId;
        return $this;
    }
    /**
     * @return string|null
     */
    public function getReplyMessageId(): ?string
    {
        return $this->replyMessageId;
    }
    /**
     * @param string|null $replyMessageId
     *
     * @return self
     */
    public function setReplyMessageId(?string $replyMessageId): self
    {
        $this->initialized['replyMessageId'] = true;
        $this->replyMessageId = $replyMessageId;
        return $this;
    }
}
