<?php

namespace MessageBird\Wire\Model;

/**
 * The price of one unit on a rate card, net of tax, in `currency_code`. Every amount is a decimal string. Where the rate is made of our own fee and a third-party fee we pass on, the two are stated as well, under the names they have in `cost` on a message; a fee that does not apply is left out.
 */
class BillingRate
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
     * The price of one unit. Where the rate has two fees, it is the sum of the fees present.
     *
     * @var string|null
     */
    protected $amount;
    /**
     * ISO 4217 three-letter currency code.
     *
     * @var string|null
     */
    protected $currencyCode;
    /**
     * Our own fee for one unit, on a rate made of two fees. It is the rate behind `cost.transaction_amount` on a message. Left out on a rate with a single fee, and where this fee is not priced.
     * 
     *
     * @var string|null
     */
    protected $transactionAmount;
    /**
     * The third-party fee passed on for one unit. It is the rate behind `cost.passthrough_amount` on a message. Left out on a rate with a single fee, and where no such fee applies.
     * 
     *
     * @var string|null
     */
    protected $passthroughAmount;
    /**
     * The price of one unit. Where the rate has two fees, it is the sum of the fees present.
     *
     * @return string|null
     */
    public function getAmount(): ?string
    {
        return $this->amount;
    }
    /**
     * The price of one unit. Where the rate has two fees, it is the sum of the fees present.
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
     * ISO 4217 three-letter currency code.
     *
     * @return string|null
     */
    public function getCurrencyCode(): ?string
    {
        return $this->currencyCode;
    }
    /**
     * ISO 4217 three-letter currency code.
     *
     * @param string|null $currencyCode
     *
     * @return self
     */
    public function setCurrencyCode(?string $currencyCode): self
    {
        $this->initialized['currencyCode'] = true;
        $this->currencyCode = $currencyCode;
        return $this;
    }
    /**
     * Our own fee for one unit, on a rate made of two fees. It is the rate behind `cost.transaction_amount` on a message. Left out on a rate with a single fee, and where this fee is not priced.
     * 
     *
     * @return string|null
     */
    public function getTransactionAmount(): ?string
    {
        return $this->transactionAmount;
    }
    /**
     * Our own fee for one unit, on a rate made of two fees. It is the rate behind `cost.transaction_amount` on a message. Left out on a rate with a single fee, and where this fee is not priced.
     *
     * @param string|null $transactionAmount
     *
     * @return self
     */
    public function setTransactionAmount(?string $transactionAmount): self
    {
        $this->initialized['transactionAmount'] = true;
        $this->transactionAmount = $transactionAmount;
        return $this;
    }
    /**
     * The third-party fee passed on for one unit. It is the rate behind `cost.passthrough_amount` on a message. Left out on a rate with a single fee, and where no such fee applies.
     * 
     *
     * @return string|null
     */
    public function getPassthroughAmount(): ?string
    {
        return $this->passthroughAmount;
    }
    /**
     * The third-party fee passed on for one unit. It is the rate behind `cost.passthrough_amount` on a message. Left out on a rate with a single fee, and where no such fee applies.
     *
     * @param string|null $passthroughAmount
     *
     * @return self
     */
    public function setPassthroughAmount(?string $passthroughAmount): self
    {
        $this->initialized['passthroughAmount'] = true;
        $this->passthroughAmount = $passthroughAmount;
        return $this;
    }
}
