<?php

namespace MessageBird\Wire\Model;

/**
 * The fee of one `unit`, net of tax, in your organization's billing currency, after your agreed prices are applied, in the shape the SMS sender rates use. A `brand_registration` or `campaign_vetting` fee is the `setup_price` and a `campaign` fee the `recurring_price`; the other price is `null`.
 */
class BillingSMS10DLCRatePricing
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
     * The fee charged once for each `unit`: a brand registration, or a campaign's submission for vetting. `null` on a `campaign` rate.
     * 
     *
     * @var BillingSMS10DLCRatePricingSetupPrice|null
     */
    protected $setupPrice;
    /**
     * The price per `recurring_period` a new campaign is subscribed at. A renewal is charged the rate that applies when it renews. `null` on a fee charged once.
     * 
     *
     * @var BillingSMS10DLCRatePricingRecurringPrice|null
     */
    protected $recurringPrice;
    /**
     * The period `recurring_price` covers. `null` on a fee charged once.
     *
     * @var BillingSMS10DLCRatePricingRecurringPeriod|null
     */
    protected $recurringPeriod;
    /**
     * How many `recurring_period`s one charge bills at once, so a charge is `recurring_price` multiplied by this. It is your signed contract's billing frequency where one applies, and the product's own count otherwise. `null` on a fee charged once.
     * 
     *
     * @var int|null
     */
    protected $intervalsPerCharge;
    /**
     * The fee charged once for each `unit`: a brand registration, or a campaign's submission for vetting. `null` on a `campaign` rate.
     * 
     *
     * @return BillingSMS10DLCRatePricingSetupPrice|null
     */
    public function getSetupPrice(): ?BillingSMS10DLCRatePricingSetupPrice
    {
        return $this->setupPrice;
    }
    /**
     * The fee charged once for each `unit`: a brand registration, or a campaign's submission for vetting. `null` on a `campaign` rate.
     *
     * @param BillingSMS10DLCRatePricingSetupPrice|null $setupPrice
     *
     * @return self
     */
    public function setSetupPrice(?BillingSMS10DLCRatePricingSetupPrice $setupPrice): self
    {
        $this->initialized['setupPrice'] = true;
        $this->setupPrice = $setupPrice;
        return $this;
    }
    /**
     * The price per `recurring_period` a new campaign is subscribed at. A renewal is charged the rate that applies when it renews. `null` on a fee charged once.
     * 
     *
     * @return BillingSMS10DLCRatePricingRecurringPrice|null
     */
    public function getRecurringPrice(): ?BillingSMS10DLCRatePricingRecurringPrice
    {
        return $this->recurringPrice;
    }
    /**
     * The price per `recurring_period` a new campaign is subscribed at. A renewal is charged the rate that applies when it renews. `null` on a fee charged once.
     *
     * @param BillingSMS10DLCRatePricingRecurringPrice|null $recurringPrice
     *
     * @return self
     */
    public function setRecurringPrice(?BillingSMS10DLCRatePricingRecurringPrice $recurringPrice): self
    {
        $this->initialized['recurringPrice'] = true;
        $this->recurringPrice = $recurringPrice;
        return $this;
    }
    /**
     * The period `recurring_price` covers. `null` on a fee charged once.
     *
     * @return BillingSMS10DLCRatePricingRecurringPeriod|null
     */
    public function getRecurringPeriod(): ?BillingSMS10DLCRatePricingRecurringPeriod
    {
        return $this->recurringPeriod;
    }
    /**
     * The period `recurring_price` covers. `null` on a fee charged once.
     *
     * @param BillingSMS10DLCRatePricingRecurringPeriod|null $recurringPeriod
     *
     * @return self
     */
    public function setRecurringPeriod(?BillingSMS10DLCRatePricingRecurringPeriod $recurringPeriod): self
    {
        $this->initialized['recurringPeriod'] = true;
        $this->recurringPeriod = $recurringPeriod;
        return $this;
    }
    /**
     * How many `recurring_period`s one charge bills at once, so a charge is `recurring_price` multiplied by this. It is your signed contract's billing frequency where one applies, and the product's own count otherwise. `null` on a fee charged once.
     * 
     *
     * @return int|null
     */
    public function getIntervalsPerCharge(): ?int
    {
        return $this->intervalsPerCharge;
    }
    /**
     * How many `recurring_period`s one charge bills at once, so a charge is `recurring_price` multiplied by this. It is your signed contract's billing frequency where one applies, and the product's own count otherwise. `null` on a fee charged once.
     *
     * @param int|null $intervalsPerCharge
     *
     * @return self
     */
    public function setIntervalsPerCharge(?int $intervalsPerCharge): self
    {
        $this->initialized['intervalsPerCharge'] = true;
        $this->intervalsPerCharge = $intervalsPerCharge;
        return $this;
    }
}
