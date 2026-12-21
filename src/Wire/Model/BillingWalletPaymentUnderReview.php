<?php

namespace MessageBird\Wire\Model;

/**
 * A payment Bird is reviewing before adding it to the wallet balance or applying it to a plan payment.
 */
class BillingWalletPaymentUnderReview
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
    protected $paymentIntentId;
    /**
     * Amount paid, as a decimal string.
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
     * Brand of the saved card that paid. Absent when the payment used no saved card.
     *
     * @var string|null
     */
    protected $cardBrand;
    /**
     * Last four digits of the saved card that paid. Absent when the payment used no saved card.
     *
     * @var string|null
     */
    protected $cardLastFour;
    /**
     * @var string|null
     */
    protected $planPaymentId;
    /**
     * When Bird expects to finish reviewing the payment. A review can stay open longer if it needs more checks.
     *
     * @var \DateTime|null
     */
    protected $decidesBy;
    /**
     * @return string|null
     */
    public function getPaymentIntentId(): ?string
    {
        return $this->paymentIntentId;
    }
    /**
     * @param string|null $paymentIntentId
     *
     * @return self
     */
    public function setPaymentIntentId(?string $paymentIntentId): self
    {
        $this->initialized['paymentIntentId'] = true;
        $this->paymentIntentId = $paymentIntentId;
        return $this;
    }
    /**
     * Amount paid, as a decimal string.
     *
     * @return string|null
     */
    public function getAmount(): ?string
    {
        return $this->amount;
    }
    /**
     * Amount paid, as a decimal string.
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
     * Brand of the saved card that paid. Absent when the payment used no saved card.
     *
     * @return string|null
     */
    public function getCardBrand(): ?string
    {
        return $this->cardBrand;
    }
    /**
     * Brand of the saved card that paid. Absent when the payment used no saved card.
     *
     * @param string|null $cardBrand
     *
     * @return self
     */
    public function setCardBrand(?string $cardBrand): self
    {
        $this->initialized['cardBrand'] = true;
        $this->cardBrand = $cardBrand;
        return $this;
    }
    /**
     * Last four digits of the saved card that paid. Absent when the payment used no saved card.
     *
     * @return string|null
     */
    public function getCardLastFour(): ?string
    {
        return $this->cardLastFour;
    }
    /**
     * Last four digits of the saved card that paid. Absent when the payment used no saved card.
     *
     * @param string|null $cardLastFour
     *
     * @return self
     */
    public function setCardLastFour(?string $cardLastFour): self
    {
        $this->initialized['cardLastFour'] = true;
        $this->cardLastFour = $cardLastFour;
        return $this;
    }
    /**
     * @return string|null
     */
    public function getPlanPaymentId(): ?string
    {
        return $this->planPaymentId;
    }
    /**
     * @param string|null $planPaymentId
     *
     * @return self
     */
    public function setPlanPaymentId(?string $planPaymentId): self
    {
        $this->initialized['planPaymentId'] = true;
        $this->planPaymentId = $planPaymentId;
        return $this;
    }
    /**
     * When Bird expects to finish reviewing the payment. A review can stay open longer if it needs more checks.
     *
     * @return \DateTime|null
     */
    public function getDecidesBy(): ?\DateTime
    {
        return $this->decidesBy;
    }
    /**
     * When Bird expects to finish reviewing the payment. A review can stay open longer if it needs more checks.
     *
     * @param \DateTime|null $decidesBy
     *
     * @return self
     */
    public function setDecidesBy(?\DateTime $decidesBy): self
    {
        $this->initialized['decidesBy'] = true;
        $this->decidesBy = $decidesBy;
        return $this;
    }
}
