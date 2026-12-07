<?php

namespace MessageBird\Wire\Model;

/**
 * The payment bubble the customer receives. Messages shows it in the large style, the only style Apple supports for Apple Pay.
 */
class AMBApplePayReceivedMessage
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
     * Secondary text shown below the title, such as the order reference. Rendered, it is 1 to 512 characters. It may contain `{{ }}` placeholders.
     *
     * @var string|null
     */
    protected $subtitle;
    /**
     * Identifier of the bubble's image in `images`.
     *
     * @var string|null
     */
    protected $imageIdentifier;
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
    /**
     * Secondary text shown below the title, such as the order reference. Rendered, it is 1 to 512 characters. It may contain `{{ }}` placeholders.
     *
     * @return string|null
     */
    public function getSubtitle(): ?string
    {
        return $this->subtitle;
    }
    /**
     * Secondary text shown below the title, such as the order reference. Rendered, it is 1 to 512 characters. It may contain `{{ }}` placeholders.
     *
     * @param string|null $subtitle
     *
     * @return self
     */
    public function setSubtitle(?string $subtitle): self
    {
        $this->initialized['subtitle'] = true;
        $this->subtitle = $subtitle;
        return $this;
    }
    /**
     * Identifier of the bubble's image in `images`.
     *
     * @return string|null
     */
    public function getImageIdentifier(): ?string
    {
        return $this->imageIdentifier;
    }
    /**
     * Identifier of the bubble's image in `images`.
     *
     * @param string|null $imageIdentifier
     *
     * @return self
     */
    public function setImageIdentifier(?string $imageIdentifier): self
    {
        $this->initialized['imageIdentifier'] = true;
        $this->imageIdentifier = $imageIdentifier;
        return $this;
    }
}
