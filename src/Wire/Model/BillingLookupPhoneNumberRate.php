<?php

namespace MessageBird\Wire\Model;

/**
 * What your organization pays for one item of a phone number lookup. Rows with a `null` `country_code` or `mcc_mnc` are fallbacks. To find the rate of an item, look for its row with the number's country and network, then its country and a `null` network, then the row where both are `null`. The first row found is the rate.
 */
class BillingLookupPhoneNumberRate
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
     * The country of the looked-up number this rate is specific to. `null` on a rate that applies to every country without a row of its own.
     * 
     *
     * @var string|null
     */
    protected $countryCode;
    /**
     * The mobile network of the looked-up number this rate is specific to, as its MCC and MNC digits. `null` on a rate that applies to every network without a row of its own.
     * 
     *
     * @var string|null
     */
    protected $mccMnc;
    /**
     * What a phone number lookup rate is for:
     * - `lookup`: The lookup itself, charged once per lookup.
     * - `classification`, `porting`, `presence`, `roaming`, `sim_swap`, `score`: One property, charged in addition to the lookup when you request it and it is delivered.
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
     * The country of the looked-up number this rate is specific to. `null` on a rate that applies to every country without a row of its own.
     * 
     *
     * @return string|null
     */
    public function getCountryCode(): ?string
    {
        return $this->countryCode;
    }
    /**
     * The country of the looked-up number this rate is specific to. `null` on a rate that applies to every country without a row of its own.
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
     * The mobile network of the looked-up number this rate is specific to, as its MCC and MNC digits. `null` on a rate that applies to every network without a row of its own.
     * 
     *
     * @return string|null
     */
    public function getMccMnc(): ?string
    {
        return $this->mccMnc;
    }
    /**
     * The mobile network of the looked-up number this rate is specific to, as its MCC and MNC digits. `null` on a rate that applies to every network without a row of its own.
     *
     * @param string|null $mccMnc
     *
     * @return self
     */
    public function setMccMnc(?string $mccMnc): self
    {
        $this->initialized['mccMnc'] = true;
        $this->mccMnc = $mccMnc;
        return $this;
    }
    /**
     * What a phone number lookup rate is for:
     * - `lookup`: The lookup itself, charged once per lookup.
     * - `classification`, `porting`, `presence`, `roaming`, `sim_swap`, `score`: One property, charged in addition to the lookup when you request it and it is delivered.
     *
     * @return string|null
     */
    public function getItem(): ?string
    {
        return $this->item;
    }
    /**
    * What a phone number lookup rate is for:
    - `lookup`: The lookup itself, charged once per lookup.
    - `classification`, `porting`, `presence`, `roaming`, `sim_swap`, `score`: One property, charged in addition to the lookup when you request it and it is delivered.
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
}
