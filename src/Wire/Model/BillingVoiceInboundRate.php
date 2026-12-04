<?php

namespace MessageBird\Wire\Model;

/**
 * What your organization pays per minute for a call arriving on one of its numbers. It does not include the call handling fee or any other call feature, which are charged separately. Rows with a `null` `number_type` or `caller_line_type` are fallbacks. To find the rate for a call, take the rows for the country of the number that received it, then look for a row with the number's type and the caller's line, then that type and a `null` line, then a `null` type and that line, then the row where both are `null`. The first row found is the rate.
 */
class BillingVoiceInboundRate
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
     * ISO 3166-1 alpha-2 country code.
     *
     * @var string|null
     */
    protected $countryCode;
    /**
     * The type of the receiving number this rate is specific to. `null` on a rate that applies to every number type without a row of its own.
     * 
     *
     * @var string|null
     */
    protected $numberType;
    /**
     * The caller's line this rate is specific to. A line-specific rate applies only when the caller is in the number's own country; every other call pays the row with a `null` line. `null` on a rate that applies to every caller without a row of their own.
     * 
     *
     * @var string|null
     */
    protected $callerLineType;
    /**
     * The time a rate is quoted for:
     * - `minute`: The rate is the price of one minute.
     *
     * @var string|null
     */
    protected $unit;
    /**
     * How the call's duration is rounded before it is priced, as `{first}/{subsequent}` whole seconds. For example, `1/1` charges by the second and `60/60` charges whole minutes. To price a call, round its duration up by the increment, multiply the seconds by `rate` and divide by 60. `null` when the price carries no increment.
     * 
     *
     * @var string|null
     */
    protected $increment;
    /**
     * The price of one unit on a rate card, net of tax, in `currency_code`. Every amount is a decimal string. Where the rate is made of our own fee and a third-party fee we pass on, the two are stated as well, under the names they have in `cost` on a message; a fee that does not apply is left out.
     * 
     *
     * @var BillingRate|null
     */
    protected $rate;
    /**
     * ISO 3166-1 alpha-2 country code.
     *
     * @return string|null
     */
    public function getCountryCode(): ?string
    {
        return $this->countryCode;
    }
    /**
     * ISO 3166-1 alpha-2 country code.
     *
     * @param string|null $countryCode
     *
     * @return self
     */
    public function setCountryCode(?string $countryCode): self
    {
        $this->initialized['countryCode'] = true;
        $this->countryCode = $countryCode;
        return $this;
    }
    /**
     * The type of the receiving number this rate is specific to. `null` on a rate that applies to every number type without a row of its own.
     * 
     *
     * @return string|null
     */
    public function getNumberType(): ?string
    {
        return $this->numberType;
    }
    /**
     * The type of the receiving number this rate is specific to. `null` on a rate that applies to every number type without a row of its own.
     *
     * @param string|null $numberType
     *
     * @return self
     */
    public function setNumberType(?string $numberType): self
    {
        $this->initialized['numberType'] = true;
        $this->numberType = $numberType;
        return $this;
    }
    /**
     * The caller's line this rate is specific to. A line-specific rate applies only when the caller is in the number's own country; every other call pays the row with a `null` line. `null` on a rate that applies to every caller without a row of their own.
     * 
     *
     * @return string|null
     */
    public function getCallerLineType(): ?string
    {
        return $this->callerLineType;
    }
    /**
     * The caller's line this rate is specific to. A line-specific rate applies only when the caller is in the number's own country; every other call pays the row with a `null` line. `null` on a rate that applies to every caller without a row of their own.
     *
     * @param string|null $callerLineType
     *
     * @return self
     */
    public function setCallerLineType(?string $callerLineType): self
    {
        $this->initialized['callerLineType'] = true;
        $this->callerLineType = $callerLineType;
        return $this;
    }
    /**
     * The time a rate is quoted for:
     * - `minute`: The rate is the price of one minute.
     *
     * @return string|null
     */
    public function getUnit(): ?string
    {
        return $this->unit;
    }
    /**
    * The time a rate is quoted for:
    - `minute`: The rate is the price of one minute.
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
     * How the call's duration is rounded before it is priced, as `{first}/{subsequent}` whole seconds. For example, `1/1` charges by the second and `60/60` charges whole minutes. To price a call, round its duration up by the increment, multiply the seconds by `rate` and divide by 60. `null` when the price carries no increment.
     * 
     *
     * @return string|null
     */
    public function getIncrement(): ?string
    {
        return $this->increment;
    }
    /**
     * How the call's duration is rounded before it is priced, as `{first}/{subsequent}` whole seconds. For example, `1/1` charges by the second and `60/60` charges whole minutes. To price a call, round its duration up by the increment, multiply the seconds by `rate` and divide by 60. `null` when the price carries no increment.
     *
     * @param string|null $increment
     *
     * @return self
     */
    public function setIncrement(?string $increment): self
    {
        $this->initialized['increment'] = true;
        $this->increment = $increment;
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
}
