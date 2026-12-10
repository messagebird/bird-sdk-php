<?php

namespace MessageBird\Wire\Model;

/**
 * The checkout the Apple Pay sheet shows. Version 0 is the request's line items and shipping options. Each sheet change Bird saves adds one, whether an answer from the checkout update URL or the customer's pick of a shipping option.
 */
class AMBPaymentCheckout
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
     * @var int|null
     */
    protected $version;
    /**
     * The order before shipping. Empty when the request named only an `amount`.
     *
     * @var list<AMBPaymentLineItem>|null
     */
    protected $lineItems;
    /**
     * The shipping options the customer chooses from. The first is the default. Omitted when none.
     *
     * @var list<AMBPaymentShippingMethod>|null
     */
    protected $shippingMethods;
    /**
     * @return int|null
     */
    public function getVersion(): ?int
    {
        return $this->version;
    }
    /**
     * @param int|null $version
     *
     * @return self
     */
    public function setVersion(?int $version): self
    {
        $this->initialized['version'] = true;
        $this->version = $version;
        return $this;
    }
    /**
     * The order before shipping. Empty when the request named only an `amount`.
     *
     * @return list<AMBPaymentLineItem>|null
     */
    public function getLineItems(): ?array
    {
        return $this->lineItems;
    }
    /**
     * The order before shipping. Empty when the request named only an `amount`.
     *
     * @param list<AMBPaymentLineItem>|null $lineItems
     *
     * @return self
     */
    public function setLineItems(?array $lineItems): self
    {
        $this->initialized['lineItems'] = true;
        $this->lineItems = $lineItems;
        return $this;
    }
    /**
     * The shipping options the customer chooses from. The first is the default. Omitted when none.
     *
     * @return list<AMBPaymentShippingMethod>|null
     */
    public function getShippingMethods(): ?array
    {
        return $this->shippingMethods;
    }
    /**
     * The shipping options the customer chooses from. The first is the default. Omitted when none.
     *
     * @param list<AMBPaymentShippingMethod>|null $shippingMethods
     *
     * @return self
     */
    public function setShippingMethods(?array $shippingMethods): self
    {
        $this->initialized['shippingMethods'] = true;
        $this->shippingMethods = $shippingMethods;
        return $this;
    }
}
