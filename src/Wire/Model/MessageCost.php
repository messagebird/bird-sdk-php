<?php

namespace MessageBird\Wire\Model;

/**
 * Recorded charge breakdown for a message, split into its priced components. `null` when no recorded cost breakdown is available, such as before pricing completes, when nothing was billed, or when price detail is unavailable (including when a base charge currency is unavailable even if a third-party surcharge was charged separately). A `null` cost does not prove there was no wallet debit, and an amount may not appear later; organization billing users can check posted wallet debits in **Billing and payments** > **Spend** (though that view does not recover a missing per-message price).
 */
class MessageCost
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
     * Sum of the recorded components below, as a decimal string. Net of tax, which applies to your wallet balance rather than to an individual charge.
     * 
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
     * What we charged to carry the message, as a decimal string. `null` when no amount is recorded for this component; a numeric zero (such as `"0"` or `"0.00000"`) when it priced at zero, so parse numerically rather than comparing decimal scale. A `null` value does not prove there was no debit, and an amount may not appear later.
     * 
     *
     * @var string|null
     */
    protected $transactionAmount;
    /**
     * Third-party fees we pass on, as a decimal string, such as US 10DLC carrier surcharges. `null` when no amount is recorded for this component; a numeric zero (such as `"0"` or `"0.00000"`) when it priced at zero, so parse numerically rather than comparing decimal scale. A `null` value does not prove there was no debit, and an amount may not appear later.
     * 
     *
     * @var string|null
     */
    protected $passthroughAmount;
    /**
     * Sum of the recorded components below, as a decimal string. Net of tax, which applies to your wallet balance rather than to an individual charge.
     * 
     *
     * @return string|null
     */
    public function getAmount(): ?string
    {
        return $this->amount;
    }
    /**
     * Sum of the recorded components below, as a decimal string. Net of tax, which applies to your wallet balance rather than to an individual charge.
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
     * What we charged to carry the message, as a decimal string. `null` when no amount is recorded for this component; a numeric zero (such as `"0"` or `"0.00000"`) when it priced at zero, so parse numerically rather than comparing decimal scale. A `null` value does not prove there was no debit, and an amount may not appear later.
     * 
     *
     * @return string|null
     */
    public function getTransactionAmount(): ?string
    {
        return $this->transactionAmount;
    }
    /**
     * What we charged to carry the message, as a decimal string. `null` when no amount is recorded for this component; a numeric zero (such as `"0"` or `"0.00000"`) when it priced at zero, so parse numerically rather than comparing decimal scale. A `null` value does not prove there was no debit, and an amount may not appear later.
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
     * Third-party fees we pass on, as a decimal string, such as US 10DLC carrier surcharges. `null` when no amount is recorded for this component; a numeric zero (such as `"0"` or `"0.00000"`) when it priced at zero, so parse numerically rather than comparing decimal scale. A `null` value does not prove there was no debit, and an amount may not appear later.
     * 
     *
     * @return string|null
     */
    public function getPassthroughAmount(): ?string
    {
        return $this->passthroughAmount;
    }
    /**
     * Third-party fees we pass on, as a decimal string, such as US 10DLC carrier surcharges. `null` when no amount is recorded for this component; a numeric zero (such as `"0"` or `"0.00000"`) when it priced at zero, so parse numerically rather than comparing decimal scale. A `null` value does not prove there was no debit, and an amount may not appear later.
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
