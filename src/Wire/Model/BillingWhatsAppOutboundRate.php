<?php

namespace MessageBird\Wire\Model;

/**
 * What your organization pays to send one WhatsApp message to a country in a category.
 */
class BillingWhatsAppOutboundRate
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
     * The category a WhatsApp message is charged under:
     * - `service`: A message that is not a template, and any message a Meta Business Agent sends.
     * - `authentication`: A template message that delivers a one-time passcode.
     * - `authentication_international`: An authentication message to a recipient in another country, as Meta bills it.
     * - `utility`: A template message about something the recipient did or asked for.
     * - `marketing`: A promotional template message.
     *
     * @var string|null
     */
    protected $category;
    /**
     * What a message rate is charged per:
     * - `message`: One message, whatever its length.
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
     * The category a WhatsApp message is charged under:
     * - `service`: A message that is not a template, and any message a Meta Business Agent sends.
     * - `authentication`: A template message that delivers a one-time passcode.
     * - `authentication_international`: An authentication message to a recipient in another country, as Meta bills it.
     * - `utility`: A template message about something the recipient did or asked for.
     * - `marketing`: A promotional template message.
     *
     * @return string|null
     */
    public function getCategory(): ?string
    {
        return $this->category;
    }
    /**
    * The category a WhatsApp message is charged under:
    - `service`: A message that is not a template, and any message a Meta Business Agent sends.
    - `authentication`: A template message that delivers a one-time passcode.
    - `authentication_international`: An authentication message to a recipient in another country, as Meta bills it.
    - `utility`: A template message about something the recipient did or asked for.
    - `marketing`: A promotional template message.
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
     * What a message rate is charged per:
     * - `message`: One message, whatever its length.
     *
     * @return string|null
     */
    public function getUnit(): ?string
    {
        return $this->unit;
    }
    /**
    * What a message rate is charged per:
    - `message`: One message, whatever its length.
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
