<?php

namespace MessageBird\Wire\Model;

/**
 * Button that starts a WhatsApp voice call to your number. Every field is optional.
 */
class WhatsAppInteractiveVoiceCallSend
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
     * The button's label. Defaults to WhatsApp's own `Call Now`.
     *
     * @var string|null
     */
    protected $text;
    /**
     * How long the button stays active, in minutes, up to 30 days. Defaults to 10,080 (7 days).
     *
     * @var int|null
     */
    protected $ttlMinutes;
    /**
     * Your own reference for this button, such as an order number. Returned when you read the message, not on the calls it starts. The recipient never sees it.
     *
     * @var string|null
     */
    protected $payload;
    /**
     * The button's label. Defaults to WhatsApp's own `Call Now`.
     *
     * @return string|null
     */
    public function getText(): ?string
    {
        return $this->text;
    }
    /**
     * The button's label. Defaults to WhatsApp's own `Call Now`.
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
     * How long the button stays active, in minutes, up to 30 days. Defaults to 10,080 (7 days).
     *
     * @return int|null
     */
    public function getTtlMinutes(): ?int
    {
        return $this->ttlMinutes;
    }
    /**
     * How long the button stays active, in minutes, up to 30 days. Defaults to 10,080 (7 days).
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
     * Your own reference for this button, such as an order number. Returned when you read the message, not on the calls it starts. The recipient never sees it.
     *
     * @return string|null
     */
    public function getPayload(): ?string
    {
        return $this->payload;
    }
    /**
     * Your own reference for this button, such as an order number. Returned when you read the message, not on the calls it starts. The recipient never sees it.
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
