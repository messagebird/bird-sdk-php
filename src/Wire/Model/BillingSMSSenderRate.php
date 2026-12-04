<?php

namespace MessageBird\Wire\Model;

/**
 * What registering an SMS sender for a destination country costs your organization. Rows with a `null` `sender_type` are fallbacks: to find the fees of a sender, take the row for its destination country and sender type, then the row for that country with a `null` sender type. A country and sender type with no row has no sender registration fee; fees of other programmes, such as US 10DLC and toll-free verification, are not on this card.
 */
class BillingSMSSenderRate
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
     * The sender type these fees are specific to. `null` on a row that applies to every sender type in the country without a row of its own.
     * 
     *
     * @var string|null
     */
    protected $senderType;
    /**
     * What your organization pays for a sender registration, net of tax, in your billing currency. At least one of the two fees is present on a row.
     * 
     *
     * @var BillingSMSSenderRatePricing|null
     */
    protected $pricing;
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
     * The sender type these fees are specific to. `null` on a row that applies to every sender type in the country without a row of its own.
     * 
     *
     * @return string|null
     */
    public function getSenderType(): ?string
    {
        return $this->senderType;
    }
    /**
     * The sender type these fees are specific to. `null` on a row that applies to every sender type in the country without a row of its own.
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
     * What your organization pays for a sender registration, net of tax, in your billing currency. At least one of the two fees is present on a row.
     * 
     *
     * @return BillingSMSSenderRatePricing|null
     */
    public function getPricing(): ?BillingSMSSenderRatePricing
    {
        return $this->pricing;
    }
    /**
     * What your organization pays for a sender registration, net of tax, in your billing currency. At least one of the two fees is present on a row.
     *
     * @param BillingSMSSenderRatePricing|null $pricing
     *
     * @return self
     */
    public function setPricing(?BillingSMSSenderRatePricing $pricing): self
    {
        $this->initialized['pricing'] = true;
        $this->pricing = $pricing;
        return $this;
    }
}
