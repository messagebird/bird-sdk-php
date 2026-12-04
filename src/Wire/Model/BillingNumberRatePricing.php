<?php

namespace MessageBird\Wire\Model;

/**
 * What your organization pays for a new number, net of tax, in your billing currency. The fields have the meaning of the same fields on an available number's `pricing`.
 */
class BillingNumberRatePricing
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
     * One-off setup fee, net of tax. Its `amount` is `"0"` when the published fee is zero. `null` when no setup fee applies to this country and number type.
     * 
     *
     * @var BillingNumberRatePricingSetupPrice|null
     */
    protected $setupPrice;
    /**
     * @var Money|null
     */
    protected $recurringPrice;
    /**
     * A period: a unit and a count. A day is a fixed 24-hour UTC period. A larger `count` lengthens the period without multiplying the amount quoted for it.
     *
     * @var BillingPricingInterval|null
     */
    protected $recurringPeriod;
    /**
     * How many `recurring_period`s one charge bills at once. Your organization is charged `recurring_price` multiplied by this at purchase and at each renewal.
     * 
     *
     * @var int|null
     */
    protected $intervalsPerCharge;
    /**
     * One-off setup fee, net of tax. Its `amount` is `"0"` when the published fee is zero. `null` when no setup fee applies to this country and number type.
     * 
     *
     * @return BillingNumberRatePricingSetupPrice|null
     */
    public function getSetupPrice(): ?BillingNumberRatePricingSetupPrice
    {
        return $this->setupPrice;
    }
    /**
     * One-off setup fee, net of tax. Its `amount` is `"0"` when the published fee is zero. `null` when no setup fee applies to this country and number type.
     *
     * @param BillingNumberRatePricingSetupPrice|null $setupPrice
     *
     * @return self
     */
    public function setSetupPrice(?BillingNumberRatePricingSetupPrice $setupPrice): self
    {
        $this->initialized['setupPrice'] = true;
        $this->setupPrice = $setupPrice;
        return $this;
    }
    /**
     * @return Money|null
     */
    public function getRecurringPrice(): ?Money
    {
        return $this->recurringPrice;
    }
    /**
     * @param Money|null $recurringPrice
     *
     * @return self
     */
    public function setRecurringPrice(?Money $recurringPrice): self
    {
        $this->initialized['recurringPrice'] = true;
        $this->recurringPrice = $recurringPrice;
        return $this;
    }
    /**
     * A period: a unit and a count. A day is a fixed 24-hour UTC period. A larger `count` lengthens the period without multiplying the amount quoted for it.
     *
     * @return BillingPricingInterval|null
     */
    public function getRecurringPeriod(): ?BillingPricingInterval
    {
        return $this->recurringPeriod;
    }
    /**
     * A period: a unit and a count. A day is a fixed 24-hour UTC period. A larger `count` lengthens the period without multiplying the amount quoted for it.
     *
     * @param BillingPricingInterval|null $recurringPeriod
     *
     * @return self
     */
    public function setRecurringPeriod(?BillingPricingInterval $recurringPeriod): self
    {
        $this->initialized['recurringPeriod'] = true;
        $this->recurringPeriod = $recurringPeriod;
        return $this;
    }
    /**
     * How many `recurring_period`s one charge bills at once. Your organization is charged `recurring_price` multiplied by this at purchase and at each renewal.
     * 
     *
     * @return int|null
     */
    public function getIntervalsPerCharge(): ?int
    {
        return $this->intervalsPerCharge;
    }
    /**
     * How many `recurring_period`s one charge bills at once. Your organization is charged `recurring_price` multiplied by this at purchase and at each renewal.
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
