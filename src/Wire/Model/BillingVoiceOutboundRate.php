<?php

namespace MessageBird\Wire\Model;

/**
 * What your organization pays per minute for a call to the numbers of one breakout code, from one call zone. To find the rate for a call, send the dialled number as `number` on the list, or find its breakout code in the prefixes download, then take the row with that code and the call's zone.
 */
class BillingVoiceOutboundRate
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
     * The set of destination numbers this rate applies to. Codes can be renamed, split or merged when the breakout codes are revised, which changes `breakout_codes_version`.
     * 
     *
     * @var string|null
     */
    protected $breakoutCode;
    /**
     * The kind of line the code's numbers are. `null` when the code covers more than one kind of line, or lines Bird cannot classify; its rate still applies to every number its prefixes cover.
     * 
     *
     * @var string|null
     */
    protected $lineType;
    /**
     * Where a call comes from relative to its destination, decided from the country of the caller
     * ID the call presents:
     * - `domestic`: The caller is in the destination country.
     * - `eea`: The caller and the destination are in different countries of the European calling zone, which is the European Economic Area and the United Kingdom.
     * - `international`: Any other call, and any call whose caller ID is absent, is not verified or has no known country.
     *
     * @var string|null
     */
    protected $callZone;
    /**
     * The time a rate is quoted for:
     * - `minute`: The rate is the price of one minute.
     *
     * @var string|null
     */
    protected $unit;
    /**
     * How the call's duration is rounded before it is priced, as `{first}/{subsequent}` whole seconds. For example, `1/1` charges by the second and `60/60` charges whole minutes. To price a call, round its duration up by the increment, multiply the seconds by `rate` and divide by 60. `null` when the price carries no increment, and on a free rate, which is charged without one.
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
     * The version of the breakout codes this row's code belongs to. The prefixes download carries the same number; when your copy has another, download it again.
     * 
     *
     * @var int|null
     */
    protected $breakoutCodesVersion;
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
     * The set of destination numbers this rate applies to. Codes can be renamed, split or merged when the breakout codes are revised, which changes `breakout_codes_version`.
     * 
     *
     * @return string|null
     */
    public function getBreakoutCode(): ?string
    {
        return $this->breakoutCode;
    }
    /**
     * The set of destination numbers this rate applies to. Codes can be renamed, split or merged when the breakout codes are revised, which changes `breakout_codes_version`.
     *
     * @param string|null $breakoutCode
     *
     * @return self
     */
    public function setBreakoutCode(?string $breakoutCode): self
    {
        $this->initialized['breakoutCode'] = true;
        $this->breakoutCode = $breakoutCode;
        return $this;
    }
    /**
     * The kind of line the code's numbers are. `null` when the code covers more than one kind of line, or lines Bird cannot classify; its rate still applies to every number its prefixes cover.
     * 
     *
     * @return string|null
     */
    public function getLineType(): ?string
    {
        return $this->lineType;
    }
    /**
     * The kind of line the code's numbers are. `null` when the code covers more than one kind of line, or lines Bird cannot classify; its rate still applies to every number its prefixes cover.
     *
     * @param string|null $lineType
     *
     * @return self
     */
    public function setLineType(?string $lineType): self
    {
        $this->initialized['lineType'] = true;
        $this->lineType = $lineType;
        return $this;
    }
    /**
     * Where a call comes from relative to its destination, decided from the country of the caller
     * ID the call presents:
     * - `domestic`: The caller is in the destination country.
     * - `eea`: The caller and the destination are in different countries of the European calling zone, which is the European Economic Area and the United Kingdom.
     * - `international`: Any other call, and any call whose caller ID is absent, is not verified or has no known country.
     *
     * @return string|null
     */
    public function getCallZone(): ?string
    {
        return $this->callZone;
    }
    /**
    * Where a call comes from relative to its destination, decided from the country of the caller
    ID the call presents:
    - `domestic`: The caller is in the destination country.
    - `eea`: The caller and the destination are in different countries of the European calling zone, which is the European Economic Area and the United Kingdom.
    - `international`: Any other call, and any call whose caller ID is absent, is not verified or has no known country.
    *
    * @param string|null $callZone
    *
    * @return self
    */
    public function setCallZone(?string $callZone): self
    {
        $this->initialized['callZone'] = true;
        $this->callZone = $callZone;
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
     * How the call's duration is rounded before it is priced, as `{first}/{subsequent}` whole seconds. For example, `1/1` charges by the second and `60/60` charges whole minutes. To price a call, round its duration up by the increment, multiply the seconds by `rate` and divide by 60. `null` when the price carries no increment, and on a free rate, which is charged without one.
     * 
     *
     * @return string|null
     */
    public function getIncrement(): ?string
    {
        return $this->increment;
    }
    /**
     * How the call's duration is rounded before it is priced, as `{first}/{subsequent}` whole seconds. For example, `1/1` charges by the second and `60/60` charges whole minutes. To price a call, round its duration up by the increment, multiply the seconds by `rate` and divide by 60. `null` when the price carries no increment, and on a free rate, which is charged without one.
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
    /**
     * The version of the breakout codes this row's code belongs to. The prefixes download carries the same number; when your copy has another, download it again.
     * 
     *
     * @return int|null
     */
    public function getBreakoutCodesVersion(): ?int
    {
        return $this->breakoutCodesVersion;
    }
    /**
     * The version of the breakout codes this row's code belongs to. The prefixes download carries the same number; when your copy has another, download it again.
     *
     * @param int|null $breakoutCodesVersion
     *
     * @return self
     */
    public function setBreakoutCodesVersion(?int $breakoutCodesVersion): self
    {
        $this->initialized['breakoutCodesVersion'] = true;
        $this->breakoutCodesVersion = $breakoutCodesVersion;
        return $this;
    }
}
