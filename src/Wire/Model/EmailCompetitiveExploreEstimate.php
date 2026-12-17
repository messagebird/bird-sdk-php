<?php

namespace MessageBird\Wire\Model;

/**
 * Advisory cost of one fresh Explore read, and whether anything would refuse it now. It reserves nothing and does not authorize the read: the wallet, spend caps and day usage can change before it runs. Repeating a read within 24 hours returns the saved answer for free, which this estimate does not consider.
 */
class EmailCompetitiveExploreEstimate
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
     * A charged Explore read: `measure` reads a domain's figures (`email.competitive.explore.domains.measures.get`), `domain_campaigns` one page of a domain's campaigns (`email.competitive.explore.domains.campaigns.list`), `campaign` opens one campaign (`email.competitive.explore.campaigns.get`), `campaign_search` and `body_search` read one page of a campaign search (`email.competitive.explore.campaigns.search`) without and with `body`, `ip` one IPv4 address (`email.competitive.explore.ips.get`), `ip_range_total` a range's total volume (`email.competitive.explore.ip_ranges.total.get`), `ip_range_scan` a range address by address (`email.competitive.explore.ip_ranges.ips.list`), `overlap` compares a domain's audience with named domains (`email.competitive.explore.domains.overlap.get`), `competing_audiences` lists the domains whose audiences overlap most with a domain's (`email.competitive.explore.domains.competing_audiences.get`), and `domain_research` researches multiple domains (`email.competitive.explore.research`).
     * 
     *
     * @var string|null
     */
    protected $operation;
    /**
     * The product the read is charged as, as it appears on usage and invoices.
     *
     * @var string|null
     */
    protected $product;
    /**
     * Billing dimensions identifying the rate-card row for this read.
     *
     * @var array<string, string>|null
     */
    protected $dimensions;
    /**
     * Units the read would be charged for, such as one per Measure metric.
     *
     * @var int|null
     */
    protected $units;
    /**
     * `priced` includes the estimated charge. `no_price` means the read has no published price for your account; contact sales. Explore has no included requests, so the price is what a fresh run that answers in full is charged; a run a failure cuts short, or a replay of a charged answer, costs nothing.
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
     * What would refuse the run now, the first in the order the run checks them; `null` when
     * nothing would:
     * 
     * - `exploration_days_used`: a target has used its days this month (`E24012`), and they
     *   reset on the 1st (UTC). Watching the domain's brand adds no days. Its watched
     *   reports cover the last 7, 30, or 90 days, so they replace this read only when one
     *   of them answers the same question and the brand tracks this domain. For a brand on
     *   the watchlist, including a paused one, that means its `sending_domains` include
     *   the domain. For a new brand, the brand lookup lists the domain first. Watched
     *   domains are refused by audience overlap and competing audiences. For those, wait
     *   for the reset or compare other domains.
     * - `insufficient_funds`: the wallet cannot pay (`E03000`). Top it up.
     * - `spend_cap_reached`: the caller's monthly spend cap would be passed (`E24007`). An
     *   organization admin must raise it, or set it again when it is in another currency
     *   than the wallet.
     * 
     *
     * @var string|null
     */
    protected $blockedBy;
    /**
     * The organization's Explore plan limits and the days the run would use.
     *
     * @var EmailCompetitiveExploration|null
     */
    protected $exploration;
    /**
     * When the estimate was calculated.
     *
     * @var \DateTime|null
     */
    protected $asOf;
    /**
     * A charged Explore read: `measure` reads a domain's figures (`email.competitive.explore.domains.measures.get`), `domain_campaigns` one page of a domain's campaigns (`email.competitive.explore.domains.campaigns.list`), `campaign` opens one campaign (`email.competitive.explore.campaigns.get`), `campaign_search` and `body_search` read one page of a campaign search (`email.competitive.explore.campaigns.search`) without and with `body`, `ip` one IPv4 address (`email.competitive.explore.ips.get`), `ip_range_total` a range's total volume (`email.competitive.explore.ip_ranges.total.get`), `ip_range_scan` a range address by address (`email.competitive.explore.ip_ranges.ips.list`), `overlap` compares a domain's audience with named domains (`email.competitive.explore.domains.overlap.get`), `competing_audiences` lists the domains whose audiences overlap most with a domain's (`email.competitive.explore.domains.competing_audiences.get`), and `domain_research` researches multiple domains (`email.competitive.explore.research`).
     * 
     *
     * @return string|null
     */
    public function getOperation(): ?string
    {
        return $this->operation;
    }
    /**
     * A charged Explore read: `measure` reads a domain's figures (`email.competitive.explore.domains.measures.get`), `domain_campaigns` one page of a domain's campaigns (`email.competitive.explore.domains.campaigns.list`), `campaign` opens one campaign (`email.competitive.explore.campaigns.get`), `campaign_search` and `body_search` read one page of a campaign search (`email.competitive.explore.campaigns.search`) without and with `body`, `ip` one IPv4 address (`email.competitive.explore.ips.get`), `ip_range_total` a range's total volume (`email.competitive.explore.ip_ranges.total.get`), `ip_range_scan` a range address by address (`email.competitive.explore.ip_ranges.ips.list`), `overlap` compares a domain's audience with named domains (`email.competitive.explore.domains.overlap.get`), `competing_audiences` lists the domains whose audiences overlap most with a domain's (`email.competitive.explore.domains.competing_audiences.get`), and `domain_research` researches multiple domains (`email.competitive.explore.research`).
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
     * The product the read is charged as, as it appears on usage and invoices.
     *
     * @return string|null
     */
    public function getProduct(): ?string
    {
        return $this->product;
    }
    /**
     * The product the read is charged as, as it appears on usage and invoices.
     *
     * @param string|null $product
     *
     * @return self
     */
    public function setProduct(?string $product): self
    {
        $this->initialized['product'] = true;
        $this->product = $product;
        return $this;
    }
    /**
     * Billing dimensions identifying the rate-card row for this read.
     *
     * @return array<string, string>|null
     */
    public function getDimensions(): ?iterable
    {
        return $this->dimensions;
    }
    /**
     * Billing dimensions identifying the rate-card row for this read.
     *
     * @param array<string, string>|null $dimensions
     *
     * @return self
     */
    public function setDimensions(?iterable $dimensions): self
    {
        $this->initialized['dimensions'] = true;
        $this->dimensions = $dimensions;
        return $this;
    }
    /**
     * Units the read would be charged for, such as one per Measure metric.
     *
     * @return int|null
     */
    public function getUnits(): ?int
    {
        return $this->units;
    }
    /**
     * Units the read would be charged for, such as one per Measure metric.
     *
     * @param int|null $units
     *
     * @return self
     */
    public function setUnits(?int $units): self
    {
        $this->initialized['units'] = true;
        $this->units = $units;
        return $this;
    }
    /**
     * `priced` includes the estimated charge. `no_price` means the read has no published price for your account; contact sales. Explore has no included requests, so the price is what a fresh run that answers in full is charged; a run a failure cuts short, or a replay of a charged answer, costs nothing.
     *
     * @return string|null
     */
    public function getStatus(): ?string
    {
        return $this->status;
    }
    /**
     * `priced` includes the estimated charge. `no_price` means the read has no published price for your account; contact sales. Explore has no included requests, so the price is what a fresh run that answers in full is charged; a run a failure cuts short, or a replay of a charged answer, costs nothing.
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
    /**
     * What would refuse the run now, the first in the order the run checks them; `null` when
     * nothing would:
     * 
     * - `exploration_days_used`: a target has used its days this month (`E24012`), and they
     *   reset on the 1st (UTC). Watching the domain's brand adds no days. Its watched
     *   reports cover the last 7, 30, or 90 days, so they replace this read only when one
     *   of them answers the same question and the brand tracks this domain. For a brand on
     *   the watchlist, including a paused one, that means its `sending_domains` include
     *   the domain. For a new brand, the brand lookup lists the domain first. Watched
     *   domains are refused by audience overlap and competing audiences. For those, wait
     *   for the reset or compare other domains.
     * - `insufficient_funds`: the wallet cannot pay (`E03000`). Top it up.
     * - `spend_cap_reached`: the caller's monthly spend cap would be passed (`E24007`). An
     *   organization admin must raise it, or set it again when it is in another currency
     *   than the wallet.
     * 
     *
     * @return string|null
     */
    public function getBlockedBy(): ?string
    {
        return $this->blockedBy;
    }
    /**
    * What would refuse the run now, the first in the order the run checks them; `null` when
    nothing would:
    
    - `exploration_days_used`: a target has used its days this month (`E24012`), and they
     reset on the 1st (UTC). Watching the domain's brand adds no days. Its watched
     reports cover the last 7, 30, or 90 days, so they replace this read only when one
     of them answers the same question and the brand tracks this domain. For a brand on
     the watchlist, including a paused one, that means its `sending_domains` include
     the domain. For a new brand, the brand lookup lists the domain first. Watched
     domains are refused by audience overlap and competing audiences. For those, wait
     for the reset or compare other domains.
    - `insufficient_funds`: the wallet cannot pay (`E03000`). Top it up.
    - `spend_cap_reached`: the caller's monthly spend cap would be passed (`E24007`). An
     organization admin must raise it, or set it again when it is in another currency
     than the wallet.
    
    *
    * @param string|null $blockedBy
    *
    * @return self
    */
    public function setBlockedBy(?string $blockedBy): self
    {
        $this->initialized['blockedBy'] = true;
        $this->blockedBy = $blockedBy;
        return $this;
    }
    /**
     * The organization's Explore plan limits and the days the run would use.
     *
     * @return EmailCompetitiveExploration|null
     */
    public function getExploration(): ?EmailCompetitiveExploration
    {
        return $this->exploration;
    }
    /**
     * The organization's Explore plan limits and the days the run would use.
     *
     * @param EmailCompetitiveExploration|null $exploration
     *
     * @return self
     */
    public function setExploration(?EmailCompetitiveExploration $exploration): self
    {
        $this->initialized['exploration'] = true;
        $this->exploration = $exploration;
        return $this;
    }
    /**
     * When the estimate was calculated.
     *
     * @return \DateTime|null
     */
    public function getAsOf(): ?\DateTime
    {
        return $this->asOf;
    }
    /**
     * When the estimate was calculated.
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
}
