<?php

namespace MessageBird\Wire\Model;

class AMBPaymentShippingMethod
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
     * Your identifier for the shipping option, unique within the request.
     *
     * @var string|null
     */
    protected $identifier;
    /**
     * Name of the option on the Apple Pay sheet, such as `Express delivery`. At most 256 UTF-8 bytes.
     *
     * @var string|null
     */
    protected $label;
    /**
     * Detail under the label, such as `Arrives tomorrow`. At most 256 UTF-8 bytes.
     *
     * @var string|null
     */
    protected $detail;
    /**
     * Shipping price in exact decimal units of the payment currency, in whole minor units. Zero is allowed.
     *
     * @var string|null
     */
    protected $amount;
    /**
     * Your identifier for the shipping option, unique within the request.
     *
     * @return string|null
     */
    public function getIdentifier(): ?string
    {
        return $this->identifier;
    }
    /**
     * Your identifier for the shipping option, unique within the request.
     *
     * @param string|null $identifier
     *
     * @return self
     */
    public function setIdentifier(?string $identifier): self
    {
        $this->initialized['identifier'] = true;
        $this->identifier = $identifier;
        return $this;
    }
    /**
     * Name of the option on the Apple Pay sheet, such as `Express delivery`. At most 256 UTF-8 bytes.
     *
     * @return string|null
     */
    public function getLabel(): ?string
    {
        return $this->label;
    }
    /**
     * Name of the option on the Apple Pay sheet, such as `Express delivery`. At most 256 UTF-8 bytes.
     *
     * @param string|null $label
     *
     * @return self
     */
    public function setLabel(?string $label): self
    {
        $this->initialized['label'] = true;
        $this->label = $label;
        return $this;
    }
    /**
     * Detail under the label, such as `Arrives tomorrow`. At most 256 UTF-8 bytes.
     *
     * @return string|null
     */
    public function getDetail(): ?string
    {
        return $this->detail;
    }
    /**
     * Detail under the label, such as `Arrives tomorrow`. At most 256 UTF-8 bytes.
     *
     * @param string|null $detail
     *
     * @return self
     */
    public function setDetail(?string $detail): self
    {
        $this->initialized['detail'] = true;
        $this->detail = $detail;
        return $this;
    }
    /**
     * Shipping price in exact decimal units of the payment currency, in whole minor units. Zero is allowed.
     *
     * @return string|null
     */
    public function getAmount(): ?string
    {
        return $this->amount;
    }
    /**
     * Shipping price in exact decimal units of the payment currency, in whole minor units. Zero is allowed.
     *
     * @param string|null $amount
     *
     * @return self
     */
    public function setAmount(?string $amount): self
    {
        $this->initialized['amount'] = true;
        $this->amount = $amount;
        return $this;
    }
}
