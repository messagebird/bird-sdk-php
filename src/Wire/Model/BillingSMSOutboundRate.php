<?php

namespace MessageBird\Wire\Model;

/**
 * What your organization pays to send one SMS segment to a destination. Rows with a `null` `category` or `mcc_mnc` are fallbacks. To find the rate for a message, take the rows for its destination country and sender type, then look for a row with the message's category and network, then its category and a `null` network, then a `null` category and its network, then the row where both are `null`. The first row found is the rate.
 */
class BillingSMSOutboundRate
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
     * The destination mobile network this rate is specific to, as its MCC and MNC digits. `null` on a rate that applies to every network without a row of its own.
     * 
     *
     * @var string|null
     */
    protected $mccMnc;
    /**
     * The kind of sender identity a message was sent from: a standard long-code number, a short code, an alphanumeric sender ID, or a toll-free number. Toll-free is its own value rather than a kind of long code, because it carries a separate regulatory regime and both sending policy and pricing key on it directly.
     * 
     *
     * @var string|null
     */
    protected $senderType;
    /**
     * The message category this rate is specific to. `null` on a rate that applies to every category without a row of its own.
     * 
     *
     * @var string|null
     */
    protected $category;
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
     * The destination mobile network this rate is specific to, as its MCC and MNC digits. `null` on a rate that applies to every network without a row of its own.
     * 
     *
     * @return string|null
     */
    public function getMccMnc(): ?string
    {
        return $this->mccMnc;
    }
    /**
     * The destination mobile network this rate is specific to, as its MCC and MNC digits. `null` on a rate that applies to every network without a row of its own.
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
     * The kind of sender identity a message was sent from: a standard long-code number, a short code, an alphanumeric sender ID, or a toll-free number. Toll-free is its own value rather than a kind of long code, because it carries a separate regulatory regime and both sending policy and pricing key on it directly.
     * 
     *
     * @return string|null
     */
    public function getSenderType(): ?string
    {
        return $this->senderType;
    }
    /**
     * The kind of sender identity a message was sent from: a standard long-code number, a short code, an alphanumeric sender ID, or a toll-free number. Toll-free is its own value rather than a kind of long code, because it carries a separate regulatory regime and both sending policy and pricing key on it directly.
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
     * The message category this rate is specific to. `null` on a rate that applies to every category without a row of its own.
     * 
     *
     * @return string|null
     */
    public function getCategory(): ?string
    {
        return $this->category;
    }
    /**
     * The message category this rate is specific to. `null` on a rate that applies to every category without a row of its own.
     *
     * @param string|null $category
     *
     * @return self
     */
    public function setCategory(?string $category): self
    {
        $this->initialized['category'] = true;
        $this->category = $category;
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
