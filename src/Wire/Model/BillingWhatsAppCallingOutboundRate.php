<?php

namespace MessageBird\Wire\Model;

/**
 * What your organization pays per minute to place an outbound (business-initiated) WhatsApp call to a destination country. Each rate carries our call fee, Meta's fee for that country, and their sum. It does not include the voice call handling fee or any other voice feature, which are charged separately.
 */
class BillingWhatsAppCallingOutboundRate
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
     * The time a rate is quoted for:
     * - `minute`: The rate is the price of one minute.
     *
     * @var string|null
     */
    protected $unit;
    /**
     * How the call's duration is rounded before it is priced, as `{first}/{subsequent}` whole seconds. For example, `6/6` bills in 6-second increments. To price a call, round its duration up by the increment, multiply the seconds by `rate` and divide by 60. `null` when the price carries no increment.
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
     * How the call's duration is rounded before it is priced, as `{first}/{subsequent}` whole seconds. For example, `6/6` bills in 6-second increments. To price a call, round its duration up by the increment, multiply the seconds by `rate` and divide by 60. `null` when the price carries no increment.
     * 
     *
     * @return string|null
     */
    public function getIncrement(): ?string
    {
        return $this->increment;
    }
    /**
     * How the call's duration is rounded before it is priced, as `{first}/{subsequent}` whole seconds. For example, `6/6` bills in 6-second increments. To price a call, round its duration up by the increment, multiply the seconds by `rate` and divide by 60. `null` when the price carries no increment.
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
