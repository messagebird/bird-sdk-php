<?php

namespace MessageBird\Wire\Model;

/**
 * What a phone number costs your organization to acquire in a country, by number type. It is the price a new number is subscribed at. A number you already hold can carry its own price, which is on the number itself.
 */
class BillingNumberRate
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
     * Physical type of a phone number. A `uifn` is a universal international freephone number (+800): it belongs to no country, so its `country_code` is `XX`, and it receives voice calls only. New number types may be added over time, so treat unrecognized values as supported types rather than errors.
     *
     * @var string|null
     */
    protected $numberType;
    /**
     * What your organization pays for a new number, net of tax, in your billing currency. The fields have the meaning of the same fields on an available number's `pricing`.
     * 
     *
     * @var BillingNumberRatePricing|null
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
     * Physical type of a phone number. A `uifn` is a universal international freephone number (+800): it belongs to no country, so its `country_code` is `XX`, and it receives voice calls only. New number types may be added over time, so treat unrecognized values as supported types rather than errors.
     *
     * @return string|null
     */
    public function getNumberType(): ?string
    {
        return $this->numberType;
    }
    /**
     * Physical type of a phone number. A `uifn` is a universal international freephone number (+800): it belongs to no country, so its `country_code` is `XX`, and it receives voice calls only. New number types may be added over time, so treat unrecognized values as supported types rather than errors.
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
     * What your organization pays for a new number, net of tax, in your billing currency. The fields have the meaning of the same fields on an available number's `pricing`.
     * 
     *
     * @return BillingNumberRatePricing|null
     */
    public function getPricing(): ?BillingNumberRatePricing
    {
        return $this->pricing;
    }
    /**
     * What your organization pays for a new number, net of tax, in your billing currency. The fields have the meaning of the same fields on an available number's `pricing`.
     *
     * @param BillingNumberRatePricing|null $pricing
     *
     * @return self
     */
    public function setPricing(?BillingNumberRatePricing $pricing): self
    {
        $this->initialized['pricing'] = true;
        $this->pricing = $pricing;
        return $this;
    }
}
