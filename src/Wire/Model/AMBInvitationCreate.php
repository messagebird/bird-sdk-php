<?php

namespace MessageBird\Wire\Model;

/**
 * An Apple Messages for Business invitation to send to a customer.
 */
class AMBInvitationCreate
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
     * Apple business identifier of the brand sending the invitation. Read it from the business's `apple_business_id`.
     *
     * @var string|null
     */
    protected $from;
    /**
     * Customer phone number in E.164 format, including the leading plus sign and country code. The customer must have opted in to invitations from this business before you call this endpoint.
     *
     * @var string|null
     */
    protected $to;
    /**
     * The Apple-managed template and values used to render an invitation.
     *
     * @var AMBInvitationNotification|null
     */
    protected $notification;
    /**
     * Unique correlation identifier for this invitation. Omit it to let Bird generate a fresh value; do not reuse a request identifier across distinct invitations or resends (use `notification.reference_id` for reusable case or order labels).
     *
     * @var string|null
     */
    protected $requestIdentifier;
    /**
     * Department identifier for this invitation.
     *
     * @var string|null
     */
    protected $group;
    /**
     * Purpose of the conversation this invitation starts or continues.
     *
     * @var string|null
     */
    protected $intent;
    /**
     * Apple business identifier of the brand sending the invitation. Read it from the business's `apple_business_id`.
     *
     * @return string|null
     */
    public function getFrom(): ?string
    {
        return $this->from;
    }
    /**
     * Apple business identifier of the brand sending the invitation. Read it from the business's `apple_business_id`.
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
     * Customer phone number in E.164 format, including the leading plus sign and country code. The customer must have opted in to invitations from this business before you call this endpoint.
     *
     * @return string|null
     */
    public function getTo(): ?string
    {
        return $this->to;
    }
    /**
     * Customer phone number in E.164 format, including the leading plus sign and country code. The customer must have opted in to invitations from this business before you call this endpoint.
     *
     * @param string|null $to
     *
     * @return self
     */
    public function setTo(?string $to): self
    {
        $this->initialized['to'] = true;
        $this->to = $to;
        return $this;
    }
    /**
     * The Apple-managed template and values used to render an invitation.
     *
     * @return AMBInvitationNotification|null
     */
    public function getNotification(): ?AMBInvitationNotification
    {
        return $this->notification;
    }
    /**
     * The Apple-managed template and values used to render an invitation.
     *
     * @param AMBInvitationNotification|null $notification
     *
     * @return self
     */
    public function setNotification(?AMBInvitationNotification $notification): self
    {
        $this->initialized['notification'] = true;
        $this->notification = $notification;
        return $this;
    }
    /**
     * Unique correlation identifier for this invitation. Omit it to let Bird generate a fresh value; do not reuse a request identifier across distinct invitations or resends (use `notification.reference_id` for reusable case or order labels).
     *
     * @return string|null
     */
    public function getRequestIdentifier(): ?string
    {
        return $this->requestIdentifier;
    }
    /**
     * Unique correlation identifier for this invitation. Omit it to let Bird generate a fresh value; do not reuse a request identifier across distinct invitations or resends (use `notification.reference_id` for reusable case or order labels).
     *
     * @param string|null $requestIdentifier
     *
     * @return self
     */
    public function setRequestIdentifier(?string $requestIdentifier): self
    {
        $this->initialized['requestIdentifier'] = true;
        $this->requestIdentifier = $requestIdentifier;
        return $this;
    }
    /**
     * Department identifier for this invitation.
     *
     * @return string|null
     */
    public function getGroup(): ?string
    {
        return $this->group;
    }
    /**
     * Department identifier for this invitation.
     *
     * @param string|null $group
     *
     * @return self
     */
    public function setGroup(?string $group): self
    {
        $this->initialized['group'] = true;
        $this->group = $group;
        return $this;
    }
    /**
     * Purpose of the conversation this invitation starts or continues.
     *
     * @return string|null
     */
    public function getIntent(): ?string
    {
        return $this->intent;
    }
    /**
     * Purpose of the conversation this invitation starts or continues.
     *
     * @param string|null $intent
     *
     * @return self
     */
    public function setIntent(?string $intent): self
    {
        $this->initialized['intent'] = true;
        $this->intent = $intent;
        return $this;
    }
}
