<?php

namespace MessageBird\Wire\Model;

/**
 * Estimated charge in the organization's wallet currency, priced as the read's own charge would be, with tax calculated separately.
 */
class EmailCompetitivePricingEstimatePrice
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
     * Units the read would be charged for, such as six Measures for each brand profile beyond its included requests.
     *
     * @var int|null
     */
    protected $billableUnits;
    /**
     * @var Money|null
     */
    protected $unitPrice;
    /**
     * @var Money|null
     */
    protected $netAmount;
    /**
     * Applicable tax fraction expressed as a decimal string, such as 0.21 for 21 percent.
     *
     * @var string|null
     */
    protected $taxRate;
    /**
     * @var Money|null
     */
    protected $taxAmount;
    /**
     * @var Money|null
     */
    protected $grossAmount;
    /**
     * Units the read would be charged for, such as six Measures for each brand profile beyond its included requests.
     *
     * @return int|null
     */
    public function getBillableUnits(): ?int
    {
        return $this->billableUnits;
    }
    /**
     * Units the read would be charged for, such as six Measures for each brand profile beyond its included requests.
     *
     * @param int|null $billableUnits
     *
     * @return self
     */
    public function setBillableUnits(?int $billableUnits): self
    {
        $this->initialized['billableUnits'] = true;
        $this->billableUnits = $billableUnits;
        return $this;
    }
    /**
     * @return Money|null
     */
    public function getUnitPrice(): ?Money
    {
        return $this->unitPrice;
    }
    /**
     * @param Money|null $unitPrice
     *
     * @return self
     */
    public function setUnitPrice(?Money $unitPrice): self
    {
        $this->initialized['unitPrice'] = true;
        $this->unitPrice = $unitPrice;
        return $this;
    }
    /**
     * @return Money|null
     */
    public function getNetAmount(): ?Money
    {
        return $this->netAmount;
    }
    /**
     * @param Money|null $netAmount
     *
     * @return self
     */
    public function setNetAmount(?Money $netAmount): self
    {
        $this->initialized['netAmount'] = true;
        $this->netAmount = $netAmount;
        return $this;
    }
    /**
     * Applicable tax fraction expressed as a decimal string, such as 0.21 for 21 percent.
     *
     * @return string|null
     */
    public function getTaxRate(): ?string
    {
        return $this->taxRate;
    }
    /**
     * Applicable tax fraction expressed as a decimal string, such as 0.21 for 21 percent.
     *
     * @param string|null $taxRate
     *
     * @return self
     */
    public function setTaxRate(?string $taxRate): self
    {
        $this->initialized['taxRate'] = true;
        $this->taxRate = $taxRate;
        return $this;
    }
    /**
     * @return Money|null
     */
    public function getTaxAmount(): ?Money
    {
        return $this->taxAmount;
    }
    /**
     * @param Money|null $taxAmount
     *
     * @return self
     */
    public function setTaxAmount(?Money $taxAmount): self
    {
        $this->initialized['taxAmount'] = true;
        $this->taxAmount = $taxAmount;
        return $this;
    }
    /**
     * @return Money|null
     */
    public function getGrossAmount(): ?Money
    {
        return $this->grossAmount;
    }
    /**
     * @param Money|null $grossAmount
     *
     * @return self
     */
    public function setGrossAmount(?Money $grossAmount): self
    {
        $this->initialized['grossAmount'] = true;
        $this->grossAmount = $grossAmount;
        return $this;
    }
}
