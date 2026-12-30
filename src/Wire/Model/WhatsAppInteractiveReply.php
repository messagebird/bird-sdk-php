<?php

namespace MessageBird\Wire\Model;

/**
 * What the contact answered, on an inbound message responding to an interactive message, a template's quick-reply button or a request for permission to call. `type` names the kind and the field it names carries it, as everywhere else in this arm. Inbound only: a message that offers something to tap reads as `interactive` instead, and the two never appear together.
 */
class WhatsAppInteractiveReply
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
     * Which kind of reply this is, and which field carries it.
     *
     * @var string|null
     */
    protected $type;
    /**
     * The button the contact tapped, as you declared it. On a reply to a template's quick-reply button, `slug` is the button's payload, which WhatsApp sets to the button's own label.
     * 
     *
     * @var WhatsAppInteractiveReplyButton|null
     */
    protected $button;
    /**
     * The row the contact chose, as you declared it. `description` is present only when the row carried one.
     * 
     *
     * @var WhatsAppInteractiveReplyList|null
     */
    protected $list;
    /**
     * The contact's answer to a `call_permission_request` message or template, or WhatsApp's own change to that permission. Each answer is its own message.
     * 
     *
     * @var WhatsAppInteractiveReplyCallPermission|null
     */
    protected $callPermission;
    /**
     * Which kind of reply this is, and which field carries it.
     *
     * @return string|null
     */
    public function getType(): ?string
    {
        return $this->type;
    }
    /**
     * Which kind of reply this is, and which field carries it.
     *
     * @param string|null $type
     *
     * @return self
     */
    public function setType(?string $type): self
    {
        $this->initialized['type'] = true;
        $this->type = $type;
        return $this;
    }
    /**
     * The button the contact tapped, as you declared it. On a reply to a template's quick-reply button, `slug` is the button's payload, which WhatsApp sets to the button's own label.
     * 
     *
     * @return WhatsAppInteractiveReplyButton|null
     */
    public function getButton(): ?WhatsAppInteractiveReplyButton
    {
        return $this->button;
    }
    /**
     * The button the contact tapped, as you declared it. On a reply to a template's quick-reply button, `slug` is the button's payload, which WhatsApp sets to the button's own label.
     *
     * @param WhatsAppInteractiveReplyButton|WhatsAppInteractiveQuickReplyButton|array|null $button
     *
     * @return self
     */
    public function setButton($button): self
    {
        $this->initialized['button'] = true;
        $this->button = \MessageBird\Core\ModelWrapper::normalize($button, WhatsAppInteractiveReplyButton::class);
        return $this;
    }
    /**
     * The row the contact chose, as you declared it. `description` is present only when the row carried one.
     * 
     *
     * @return WhatsAppInteractiveReplyList|null
     */
    public function getList(): ?WhatsAppInteractiveReplyList
    {
        return $this->list;
    }
    /**
     * The row the contact chose, as you declared it. `description` is present only when the row carried one.
     *
     * @param WhatsAppInteractiveReplyList|WhatsAppInteractiveListRow|array|null $list
     *
     * @return self
     */
    public function setList($list): self
    {
        $this->initialized['list'] = true;
        $this->list = \MessageBird\Core\ModelWrapper::normalize($list, WhatsAppInteractiveReplyList::class);
        return $this;
    }
    /**
     * The contact's answer to a `call_permission_request` message or template, or WhatsApp's own change to that permission. Each answer is its own message.
     * 
     *
     * @return WhatsAppInteractiveReplyCallPermission|null
     */
    public function getCallPermission(): ?WhatsAppInteractiveReplyCallPermission
    {
        return $this->callPermission;
    }
    /**
     * The contact's answer to a `call_permission_request` message or template, or WhatsApp's own change to that permission. Each answer is its own message.
     *
     * @param WhatsAppInteractiveReplyCallPermission|WhatsAppCallPermissionReply|array|null $callPermission
     *
     * @return self
     */
    public function setCallPermission($callPermission): self
    {
        $this->initialized['callPermission'] = true;
        $this->callPermission = \MessageBird\Core\ModelWrapper::normalize($callPermission, WhatsAppInteractiveReplyCallPermission::class);
        return $this;
    }
}
