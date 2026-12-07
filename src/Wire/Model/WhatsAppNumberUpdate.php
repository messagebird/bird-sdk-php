<?php

namespace MessageBird\Wire\Model;

class WhatsAppNumberUpdate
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
     * Your workspace's own label for this number. This has no bearing on what WhatsApp displays to people the number messages.
     * 
     *
     * @var string|null
     */
    protected $name;
    /**
     * Turn conversation tracking on or off for this number. While it is on, each contact or group this number messages gets a conversation carrying its unread count, labels and most recent message. Turning it off stops new conversations from being kept and stops existing ones from being updated; it deletes nothing.
     * 
     *
     * @var bool|null
     */
    protected $conversationsEnabled;
    /**
     * Your workspace's own label for this number. This has no bearing on what WhatsApp displays to people the number messages.
     * 
     *
     * @return string|null
     */
    public function getName(): ?string
    {
        return $this->name;
    }
    /**
     * Your workspace's own label for this number. This has no bearing on what WhatsApp displays to people the number messages.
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
     * Turn conversation tracking on or off for this number. While it is on, each contact or group this number messages gets a conversation carrying its unread count, labels and most recent message. Turning it off stops new conversations from being kept and stops existing ones from being updated; it deletes nothing.
     * 
     *
     * @return bool|null
     */
    public function getConversationsEnabled(): ?bool
    {
        return $this->conversationsEnabled;
    }
    /**
     * Turn conversation tracking on or off for this number. While it is on, each contact or group this number messages gets a conversation carrying its unread count, labels and most recent message. Turning it off stops new conversations from being kept and stops existing ones from being updated; it deletes nothing.
     *
     * @param bool|null $conversationsEnabled
     *
     * @return self
     */
    public function setConversationsEnabled(?bool $conversationsEnabled): self
    {
        $this->initialized['conversationsEnabled'] = true;
        $this->conversationsEnabled = $conversationsEnabled;
        return $this;
    }
}
