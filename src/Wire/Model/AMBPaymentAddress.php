<?php

namespace MessageBird\Wire\Model;

class AMBPaymentAddress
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
     * Street address lines, first line first.
     *
     * @var list<string>|null
     */
    protected $lines;
    /**
     * City or town.
     *
     * @var string|null
     */
    protected $locality;
    /**
     * District or neighbourhood, where the country uses one.
     *
     * @var string|null
     */
    protected $subLocality;
    /**
     * State, province or region.
     *
     * @var string|null
     */
    protected $administrativeArea;
    /**
     * County or other subdivision, where the country uses one.
     *
     * @var string|null
     */
    protected $subAdministrativeArea;
    /**
     * @var string|null
     */
    protected $postalCode;
    /**
     * ISO 3166-1 alpha-2 country code.
     *
     * @var string|null
     */
    protected $countryCode;
    /**
     * Street address lines, first line first.
     *
     * @return list<string>|null
     */
    public function getLines(): ?array
    {
        return $this->lines;
    }
    /**
     * Street address lines, first line first.
     *
     * @param list<string>|null $lines
     *
     * @return self
     */
    public function setLines(?array $lines): self
    {
        $this->initialized['lines'] = true;
        $this->lines = $lines;
        return $this;
    }
    /**
     * City or town.
     *
     * @return string|null
     */
    public function getLocality(): ?string
    {
        return $this->locality;
    }
    /**
     * City or town.
     *
     * @param string|null $locality
     *
     * @return self
     */
    public function setLocality(?string $locality): self
    {
        $this->initialized['locality'] = true;
        $this->locality = $locality;
        return $this;
    }
    /**
     * District or neighbourhood, where the country uses one.
     *
     * @return string|null
     */
    public function getSubLocality(): ?string
    {
        return $this->subLocality;
    }
    /**
     * District or neighbourhood, where the country uses one.
     *
     * @param string|null $subLocality
     *
     * @return self
     */
    public function setSubLocality(?string $subLocality): self
    {
        $this->initialized['subLocality'] = true;
        $this->subLocality = $subLocality;
        return $this;
    }
    /**
     * State, province or region.
     *
     * @return string|null
     */
    public function getAdministrativeArea(): ?string
    {
        return $this->administrativeArea;
    }
    /**
     * State, province or region.
     *
     * @param string|null $administrativeArea
     *
     * @return self
     */
    public function setAdministrativeArea(?string $administrativeArea): self
    {
        $this->initialized['administrativeArea'] = true;
        $this->administrativeArea = $administrativeArea;
        return $this;
    }
    /**
     * County or other subdivision, where the country uses one.
     *
     * @return string|null
     */
    public function getSubAdministrativeArea(): ?string
    {
        return $this->subAdministrativeArea;
    }
    /**
     * County or other subdivision, where the country uses one.
     *
     * @param string|null $subAdministrativeArea
     *
     * @return self
     */
    public function setSubAdministrativeArea(?string $subAdministrativeArea): self
    {
        $this->initialized['subAdministrativeArea'] = true;
        $this->subAdministrativeArea = $subAdministrativeArea;
        return $this;
    }
    /**
     * @return string|null
     */
    public function getPostalCode(): ?string
    {
        return $this->postalCode;
    }
    /**
     * @param string|null $postalCode
     *
     * @return self
     */
    public function setPostalCode(?string $postalCode): self
    {
        $this->initialized['postalCode'] = true;
        $this->postalCode = $postalCode;
        return $this;
    }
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
}
