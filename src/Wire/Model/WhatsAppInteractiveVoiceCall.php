<?php

namespace MessageBird\Wire\Model;

/**
 * The call button the message offered, as the send supplied it. A field the send left out is absent, and WhatsApp applied its own default.
 */
class WhatsAppInteractiveVoiceCall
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
     * The button's label.
     *
     * @var string|null
     */
    protected $text;
    /**
     * How long the button stays active, in minutes.
     *
     * @var int|null
     */
    protected $ttlMinutes;
    /**
     * Your own reference for this button, as the send supplied it.
     *
     * @var string|null
     */
    protected $payload;
    /**
     * The button's label.
     *
     * @return string|null
     */
    public function getText(): ?string
    {
        return $this->text;
    }
    /**
     * The button's label.
     *
     * @param string|null $text
     *
     * @return self
     */
    public function setText(?string $text): self
    {
        $this->initialized['text'] = true;
        $this->text = $text;
        return $this;
    }
    /**
     * How long the button stays active, in minutes.
     *
     * @return int|null
     */
    public function getTtlMinutes(): ?int
    {
        return $this->ttlMinutes;
    }
    /**
     * How long the button stays active, in minutes.
     *
     * @param int|null $ttlMinutes
     *
     * @return self
     */
    public function setTtlMinutes(?int $ttlMinutes): self
    {
        $this->initialized['ttlMinutes'] = true;
        $this->ttlMinutes = $ttlMinutes;
        return $this;
    }
    /**
     * Your own reference for this button, as the send supplied it.
     *
     * @return string|null
     */
    public function getPayload(): ?string
    {
        return $this->payload;
    }
    /**
     * Your own reference for this button, as the send supplied it.
     *
     * @param string|null $payload
     *
     * @return self
     */
    public function setPayload(?string $payload): self
    {
        $this->initialized['payload'] = true;
        $this->payload = $payload;
        return $this;
    }
}
