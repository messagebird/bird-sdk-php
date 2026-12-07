<?php

namespace MessageBird\Wire\Model;

/**
 * The bubble Messages shows after the customer completes the Apple Pay sheet. Apple's reply doesn't confirm that the payment settled, so use a title that doesn't state the outcome, such as `Payment`, the title Bird's own reply bubble has.
 */
class AMBApplePayReplyMessage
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
     * Text shown on the bubble. Rendered, it is 1 to 100 characters. It may contain `{{ }}` placeholders.
     *
     * @var string|null
     */
    protected $title;
    /**
     * Text shown on the bubble. Rendered, it is 1 to 100 characters. It may contain `{{ }}` placeholders.
     *
     * @return string|null
     */
    public function getTitle(): ?string
    {
        return $this->title;
    }
    /**
     * Text shown on the bubble. Rendered, it is 1 to 100 characters. It may contain `{{ }}` placeholders.
     *
     * @param string|null $title
     *
     * @return self
     */
    public function setTitle(?string $title): self
    {
        $this->initialized['title'] = true;
        $this->title = $title;
        return $this;
    }
}
