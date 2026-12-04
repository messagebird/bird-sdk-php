<?php

namespace MessageBird\Wire\Model;

/**
 * What your organization pays for a sender registration, net of tax, in your billing currency. At least one of the two fees is present on a row.
 */
class BillingSMSSenderRatePricing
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
     * One-off fee charged once for the registration, net of tax. Its `amount` is `"0"` when the published fee is zero. `null` when no registration fee applies.
     * 
     *
     * @var BillingSMSSenderRatePricingSetupPrice|null
     */
    protected $setupPrice;
    /**
     * The rate per `recurring_period` a new registration is subscribed at for keeping the sender registered, net of tax, after your agreed prices are applied. It is the rate before any registrations your plan includes, which are not charged. A renewal is charged the rate that applies when it renews. `null` when no recurring fee applies.
     * 
     *
     * @var BillingSMSSenderRatePricingRecurringPrice|null
     */
    protected $recurringPrice;
    /**
     * The period `recurring_price` covers. `null` when no recurring fee applies.
     *
     * @var BillingSMSSenderRatePricingRecurringPeriod|null
     */
    protected $recurringPeriod;
    /**
     * How many `recurring_period`s one charge bills at once, so a charge is `recurring_price` multiplied by this. It is your signed contract's billing frequency where one applies, and the product's own count otherwise. `null` when no recurring fee applies.
     * 
     *
     * @var int|null
     */
    protected $intervalsPerCharge;
    /**
     * One-off fee charged once for the registration, net of tax. Its `amount` is `"0"` when the published fee is zero. `null` when no registration fee applies.
     * 
     *
     * @return BillingSMSSenderRatePricingSetupPrice|null
     */
    public function getSetupPrice(): ?BillingSMSSenderRatePricingSetupPrice
    {
        return $this->setupPrice;
    }
    /**
     * One-off fee charged once for the registration, net of tax. Its `amount` is `"0"` when the published fee is zero. `null` when no registration fee applies.
     *
     * @param BillingSMSSenderRatePricingSetupPrice|null $setupPrice
     *
     * @return self
     */
    public function setSetupPrice(?BillingSMSSenderRatePricingSetupPrice $setupPrice): self
    {
        $this->initialized['setupPrice'] = true;
        $this->setupPrice = $setupPrice;
        return $this;
    }
    /**
     * The rate per `recurring_period` a new registration is subscribed at for keeping the sender registered, net of tax, after your agreed prices are applied. It is the rate before any registrations your plan includes, which are not charged. A renewal is charged the rate that applies when it renews. `null` when no recurring fee applies.
     * 
     *
     * @return BillingSMSSenderRatePricingRecurringPrice|null
     */
    public function getRecurringPrice(): ?BillingSMSSenderRatePricingRecurringPrice
    {
        return $this->recurringPrice;
    }
    /**
     * The rate per `recurring_period` a new registration is subscribed at for keeping the sender registered, net of tax, after your agreed prices are applied. It is the rate before any registrations your plan includes, which are not charged. A renewal is charged the rate that applies when it renews. `null` when no recurring fee applies.
     *
     * @param BillingSMSSenderRatePricingRecurringPrice|null $recurringPrice
     *
     * @return self
     */
    public function setRecurringPrice(?BillingSMSSenderRatePricingRecurringPrice $recurringPrice): self
    {
        $this->initialized['recurringPrice'] = true;
        $this->recurringPrice = $recurringPrice;
        return $this;
    }
    /**
     * The period `recurring_price` covers. `null` when no recurring fee applies.
     *
     * @return BillingSMSSenderRatePricingRecurringPeriod|null
     */
    public function getRecurringPeriod(): ?BillingSMSSenderRatePricingRecurringPeriod
    {
        return $this->recurringPeriod;
    }
    /**
     * The period `recurring_price` covers. `null` when no recurring fee applies.
     *
     * @param BillingSMSSenderRatePricingRecurringPeriod|null $recurringPeriod
     *
     * @return self
     */
    public function setRecurringPeriod(?BillingSMSSenderRatePricingRecurringPeriod $recurringPeriod): self
    {
        $this->initialized['recurringPeriod'] = true;
        $this->recurringPeriod = $recurringPeriod;
        return $this;
    }
    /**
     * How many `recurring_period`s one charge bills at once, so a charge is `recurring_price` multiplied by this. It is your signed contract's billing frequency where one applies, and the product's own count otherwise. `null` when no recurring fee applies.
     * 
     *
     * @return int|null
     */
    public function getIntervalsPerCharge(): ?int
    {
        return $this->intervalsPerCharge;
    }
    /**
     * How many `recurring_period`s one charge bills at once, so a charge is `recurring_price` multiplied by this. It is your signed contract's billing frequency where one applies, and the product's own count otherwise. `null` when no recurring fee applies.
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
