<?php

namespace MessageBird\Wire\Model;

/**
 * What your organization pays to receive one SMS segment. Rows with a `null` `mcc_mnc` or `sender_type` are fallbacks. To find the rate for a message, take the rows for the country of the number that received it, then look for a row with the sender's network and the receiving number's type, then that network and a `null` type, then a `null` network and that type, then the row where both are `null`. The first row found is the rate.
 */
class BillingSMSInboundRate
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
     * The mobile network of the subscriber who sent the message, as its MCC and MNC digits, not the network of the receiving number. `null` on a rate that applies to every network without a row of its own.
     * 
     *
     * @var string|null
     */
    protected $mccMnc;
    /**
     * The type of the receiving number this rate is specific to. A number that receives messages is a `long_code`, `short_code` or `toll_free`. `null` on a rate that applies to every number type without a row of its own.
     * 
     *
     * @var string|null
     */
    protected $senderType;
    /**
     * What an SMS rate is charged per:
     * - `segment`: One message segment. A long message is sent as several segments and charged for each.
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
     * The mobile network of the subscriber who sent the message, as its MCC and MNC digits, not the network of the receiving number. `null` on a rate that applies to every network without a row of its own.
     * 
     *
     * @return string|null
     */
    public function getMccMnc(): ?string
    {
        return $this->mccMnc;
    }
    /**
     * The mobile network of the subscriber who sent the message, as its MCC and MNC digits, not the network of the receiving number. `null` on a rate that applies to every network without a row of its own.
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
     * The type of the receiving number this rate is specific to. A number that receives messages is a `long_code`, `short_code` or `toll_free`. `null` on a rate that applies to every number type without a row of its own.
     * 
     *
     * @return string|null
     */
    public function getSenderType(): ?string
    {
        return $this->senderType;
    }
    /**
     * The type of the receiving number this rate is specific to. A number that receives messages is a `long_code`, `short_code` or `toll_free`. `null` on a rate that applies to every number type without a row of its own.
     *
     * @param string|null $senderType
     *
     * @return self
     */
    public function setSenderType(?string $senderType): self
    {
        $this->initialized['senderType'] = true;
        $this->senderType = $senderType;
        return $this;
    }
    /**
     * What an SMS rate is charged per:
     * - `segment`: One message segment. A long message is sent as several segments and charged for each.
     *
     * @return string|null
     */
    public function getUnit(): ?string
    {
        return $this->unit;
    }
    /**
    * What an SMS rate is charged per:
    - `segment`: One message segment. A long message is sent as several segments and charged for each.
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
