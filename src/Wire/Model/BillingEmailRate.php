<?php

namespace MessageBird\Wire\Model;

/**
 * What your organization pays for one unit of an email item: an email charged to your balance, or a dedicated IP address for one period.
 */
class BillingEmailRate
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
     * What an email rate is for:
     * - `email`: One email charged to your balance: a message accepted for one recipient, sent on its own or in a broadcast, or one inbound email delivered to you. Email inside your plan's allowance is not charged at this rate.
     * - `dedicated_ip`: One dedicated IP address, charged per `recurring_period` for as long as you keep it.
     *
     * @var string|null
     */
    protected $item;
    /**
     * What one `rate` pays for.
     *
     * @var string|null
     */
    protected $unit;
    /**
     * The price of one unit on a rate card, net of tax, in `currency_code`. Every amount is a decimal string. Where the rate is made of our own fee and a third-party fee we pass on, the two are stated as well, under the names they have in `cost` on a message; a fee that does not apply is left out.
     * 
     *
     * @var BillingRate|null
     */
    protected $rate;
    /**
     * The period `rate` covers on `dedicated_ip`. `null` on `email`, which is charged per email.
     *
     * @var BillingEmailRateRecurringPeriod|null
     */
    protected $recurringPeriod;
    /**
     * How many `recurring_period`s one charge bills at once, so a charge for an IP address your plan does not include is `rate` multiplied by this. It is your signed contract's billing frequency where one applies, and the product's own count otherwise. `null` on `email`.
     * 
     *
     * @var int|null
     */
    protected $intervalsPerCharge;
    /**
     * What an email rate is for:
     * - `email`: One email charged to your balance: a message accepted for one recipient, sent on its own or in a broadcast, or one inbound email delivered to you. Email inside your plan's allowance is not charged at this rate.
     * - `dedicated_ip`: One dedicated IP address, charged per `recurring_period` for as long as you keep it.
     *
     * @return string|null
     */
    public function getItem(): ?string
    {
        return $this->item;
    }
    /**
    * What an email rate is for:
    - `email`: One email charged to your balance: a message accepted for one recipient, sent on its own or in a broadcast, or one inbound email delivered to you. Email inside your plan's allowance is not charged at this rate.
    - `dedicated_ip`: One dedicated IP address, charged per `recurring_period` for as long as you keep it.
    *
    * @param string|null $item
    *
    * @return self
    */
    public function setItem(?string $item): self
    {
        $this->initialized['item'] = true;
        $this->item = $item;
        return $this;
    }
    /**
     * What one `rate` pays for.
     *
     * @return string|null
     */
    public function getUnit(): ?string
    {
        return $this->unit;
    }
    /**
     * What one `rate` pays for.
     *
     * @param string|null $unit
     *
     * @return self
     */
    public function setUnit(?string $unit): self
    {
        $this->initialized['unit'] = true;
        $this->unit = $unit;
        return $this;
    }
    /**
     * The price of one unit on a rate card, net of tax, in `currency_code`. Every amount is a decimal string. Where the rate is made of our own fee and a third-party fee we pass on, the two are stated as well, under the names they have in `cost` on a message; a fee that does not apply is left out.
     * 
     *
     * @return BillingRate|null
     */
    public function getRate(): ?BillingRate
    {
        return $this->rate;
    }
    /**
     * The price of one unit on a rate card, net of tax, in `currency_code`. Every amount is a decimal string. Where the rate is made of our own fee and a third-party fee we pass on, the two are stated as well, under the names they have in `cost` on a message; a fee that does not apply is left out.
     *
     * @param BillingRate|null $rate
     *
     * @return self
     */
    public function setRate(?BillingRate $rate): self
    {
        $this->initialized['rate'] = true;
        $this->rate = $rate;
        return $this;
    }
    /**
     * The period `rate` covers on `dedicated_ip`. `null` on `email`, which is charged per email.
     *
     * @return BillingEmailRateRecurringPeriod|null
     */
    public function getRecurringPeriod(): ?BillingEmailRateRecurringPeriod
    {
        return $this->recurringPeriod;
    }
    /**
     * The period `rate` covers on `dedicated_ip`. `null` on `email`, which is charged per email.
     *
     * @param BillingEmailRateRecurringPeriod|null $recurringPeriod
     *
     * @return self
     */
    public function setRecurringPeriod(?BillingEmailRateRecurringPeriod $recurringPeriod): self
    {
        $this->initialized['recurringPeriod'] = true;
        $this->recurringPeriod = $recurringPeriod;
        return $this;
    }
    /**
     * How many `recurring_period`s one charge bills at once, so a charge for an IP address your plan does not include is `rate` multiplied by this. It is your signed contract's billing frequency where one applies, and the product's own count otherwise. `null` on `email`.
     * 
     *
     * @return int|null
     */
    public function getIntervalsPerCharge(): ?int
    {
        return $this->intervalsPerCharge;
    }
    /**
     * How many `recurring_period`s one charge bills at once, so a charge for an IP address your plan does not include is `rate` multiplied by this. It is your signed contract's billing frequency where one applies, and the product's own count otherwise. `null` on `email`.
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
