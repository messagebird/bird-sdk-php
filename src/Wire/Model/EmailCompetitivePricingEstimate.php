<?php

namespace MessageBird\Wire\Model;

/**
 * Advisory cost of one fresh Competitive Insights read, using this month's included requests and current prices. It reserves nothing and does not authorize the read: the read takes included requests as it runs, so concurrent reads can change the outcome. Repeating a read within 24 hours returns the saved answer for free, which this estimate does not consider.
 */
class EmailCompetitivePricingEstimate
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
     * A paid Competitive Insights read: `watchlist`, `volume_series`, `notable_campaigns`, `brand_profile` (a single brand's figures), `brand_campaigns` (one page of a brand's campaigns), `brand_campaign` (opening one campaign) or `brand_send_time`.
     *
     * @var string|null
     */
    protected $operation;
    /**
     * Watched brands the read covers.
     *
     * @var int|null
     */
    protected $brands;
    /**
     * Covered brands with no included requests left this month, which the read would be charged for.
     *
     * @var int|null
     */
    protected $chargedBrands;
    /**
     * When the estimate was calculated. Included requests, prices and tax can change before the read.
     *
     * @var \DateTime|null
     */
    protected $asOf;
    /**
     * `covered` means the read would be free: every brand it covers has included requests left this month, or is not charged. `priced` includes the estimated charge. `no_price` means the read has no published price for your account; contact sales.
     *
     * @var string|null
     */
    protected $status;
    /**
     * Estimated charge in the organization's wallet currency, priced as the read's own charge would be, with tax calculated separately.
     *
     * @var EmailCompetitivePricingEstimatePrice|null
     */
    protected $price;
    /**
     * A paid Competitive Insights read: `watchlist`, `volume_series`, `notable_campaigns`, `brand_profile` (a single brand's figures), `brand_campaigns` (one page of a brand's campaigns), `brand_campaign` (opening one campaign) or `brand_send_time`.
     *
     * @return string|null
     */
    public function getOperation(): ?string
    {
        return $this->operation;
    }
    /**
     * A paid Competitive Insights read: `watchlist`, `volume_series`, `notable_campaigns`, `brand_profile` (a single brand's figures), `brand_campaigns` (one page of a brand's campaigns), `brand_campaign` (opening one campaign) or `brand_send_time`.
     *
     * @param string|null $operation
     *
     * @return self
     */
    public function setOperation(?string $operation): self
    {
        $this->initialized['operation'] = true;
        $this->operation = $operation;
        return $this;
    }
    /**
     * Watched brands the read covers.
     *
     * @return int|null
     */
    public function getBrands(): ?int
    {
        return $this->brands;
    }
    /**
     * Watched brands the read covers.
     *
     * @param int|null $brands
     *
     * @return self
     */
    public function setBrands(?int $brands): self
    {
        $this->initialized['brands'] = true;
        $this->brands = $brands;
        return $this;
    }
    /**
     * Covered brands with no included requests left this month, which the read would be charged for.
     *
     * @return int|null
     */
    public function getChargedBrands(): ?int
    {
        return $this->chargedBrands;
    }
    /**
     * Covered brands with no included requests left this month, which the read would be charged for.
     *
     * @param int|null $chargedBrands
     *
     * @return self
     */
    public function setChargedBrands(?int $chargedBrands): self
    {
        $this->initialized['chargedBrands'] = true;
        $this->chargedBrands = $chargedBrands;
        return $this;
    }
    /**
     * When the estimate was calculated. Included requests, prices and tax can change before the read.
     *
     * @return \DateTime|null
     */
    public function getAsOf(): ?\DateTime
    {
        return $this->asOf;
    }
    /**
     * When the estimate was calculated. Included requests, prices and tax can change before the read.
     *
     * @param \DateTime|null $asOf
     *
     * @return self
     */
    public function setAsOf(?\DateTime $asOf): self
    {
        $this->initialized['asOf'] = true;
        $this->asOf = $asOf;
        return $this;
    }
    /**
     * `covered` means the read would be free: every brand it covers has included requests left this month, or is not charged. `priced` includes the estimated charge. `no_price` means the read has no published price for your account; contact sales.
     *
     * @return string|null
     */
    public function getStatus(): ?string
    {
        return $this->status;
    }
    /**
     * `covered` means the read would be free: every brand it covers has included requests left this month, or is not charged. `priced` includes the estimated charge. `no_price` means the read has no published price for your account; contact sales.
     *
     * @param string|null $status
     *
     * @return self
     */
    public function setStatus(?string $status): self
    {
        $this->initialized['status'] = true;
        $this->status = $status;
        return $this;
    }
    /**
     * Estimated charge in the organization's wallet currency, priced as the read's own charge would be, with tax calculated separately.
     *
     * @return EmailCompetitivePricingEstimatePrice|null
     */
    public function getPrice(): ?EmailCompetitivePricingEstimatePrice
    {
        return $this->price;
    }
    /**
     * Estimated charge in the organization's wallet currency, priced as the read's own charge would be, with tax calculated separately.
     *
     * @param EmailCompetitivePricingEstimatePrice|null $price
     *
     * @return self
     */
    public function setPrice(?EmailCompetitivePricingEstimatePrice $price): self
    {
        $this->initialized['price'] = true;
        $this->price = $price;
        return $this;
    }
}
