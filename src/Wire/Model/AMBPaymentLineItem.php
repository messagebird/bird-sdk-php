<?php

namespace MessageBird\Wire\Model;

class AMBPaymentLineItem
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
     * @var string|null
     */
    protected $label;
    /**
     * Exact decimal amount in the payment currency. Negative items are allowed, but each amount must be a whole number of minor units and within 99,999,999 minor units in magnitude. Extra trailing zeroes are allowed.
     * 
     *
     * @var string|null
     */
    protected $amount;
    /**
     * How Apple Pay shows the line. Defaults to `final`. The line counts toward the `amount` sum either way.
     * 
     * - `final`: A settled amount.
     * - `pending`: An estimate, such as tax before the address is known.
     * 
     *
     * @var string|null
     */
    protected $type;
    /**
     * @return string|null
     */
    public function getLabel(): ?string
    {
        return $this->label;
    }
    /**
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
     * Exact decimal amount in the payment currency. Negative items are allowed, but each amount must be a whole number of minor units and within 99,999,999 minor units in magnitude. Extra trailing zeroes are allowed.
     * 
     *
     * @return string|null
     */
    public function getAmount(): ?string
    {
        return $this->amount;
    }
    /**
     * Exact decimal amount in the payment currency. Negative items are allowed, but each amount must be a whole number of minor units and within 99,999,999 minor units in magnitude. Extra trailing zeroes are allowed.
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
    /**
     * How Apple Pay shows the line. Defaults to `final`. The line counts toward the `amount` sum either way.
     * 
     * - `final`: A settled amount.
     * - `pending`: An estimate, such as tax before the address is known.
     * 
     *
     * @return string|null
     */
    public function getType(): ?string
    {
        return $this->type;
    }
    /**
    * How Apple Pay shows the line. Defaults to `final`. The line counts toward the `amount` sum either way.
    
    - `final`: A settled amount.
    - `pending`: An estimate, such as tax before the address is known.
    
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
}
