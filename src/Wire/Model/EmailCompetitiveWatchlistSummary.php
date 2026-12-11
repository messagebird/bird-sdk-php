<?php

namespace MessageBird\Wire\Model;

/**
 * Where your sending sits against the brands you watch, over the same period as the
 * rows.
 * 
 * Every figure here is derived from those rows rather than measured separately, so
 * the two always agree. As on a row, each is present and `null` when the rows cannot
 * support it: the peer medians need at least one watched brand the panel reported
 * on, and the share figures need sending of your own to compare.
 */
class EmailCompetitiveWatchlistSummary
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
     * Your share of everything the watched set sent over the period, your own sending included in the total. Your half of the ratio is an exact count of your own sending while the rest is the panel's estimate, so the two sides are measured differently.
     * 
     *
     * @var float|null
     */
    protected $shareOfVolumePercent;
    /**
     * How that share moved against the period immediately before, in percentage points. A share that went from 11.7 to 10.5 reports -1.2.
     * 
     *
     * @var float|null
     */
    protected $shareOfVolumeChangePoints;
    /**
     * Estimated volume the watched brands sent between them, excluding your own sending. A panel estimate, so read it as an order of magnitude rather than a count.
     * 
     *
     * @var int|null
     */
    protected $competitorSends;
    /**
     * Change in that volume against the period immediately before.
     *
     * @var float|null
     */
    protected $competitorSendsChangePercent;
    /**
     * Median campaigns per week across the brands you watch, per sending domain. Your own row is excluded, since it is the figure being held against this one.
     * 
     *
     * @var float|null
     */
    protected $peerCadenceMedianPerWeek;
    /**
     * Median inbox placement across the brands you watch. Your own row is excluded, as with the cadence median.
     * 
     *
     * @var float|null
     */
    protected $peerInboxPlacementMedianRate;
    /**
     * Where your inbox placement ranks among the brands in that median and your own sending, 1 being the highest. Brands whose placements round to the same tenth of a percent, halves rounding up, share a rank. `null` when you have no placement figure or no watched brand has one.
     * 
     *
     * @var int|null
     */
    protected $inboxPlacementRank;
    /**
     * How many placements that rank is out of, your own included. `null` exactly when the rank is.
     * 
     *
     * @var int|null
     */
    protected $inboxPlacementRankedBrands;
    /**
     * Your inbox placement minus the peer median, in percentage points and not rounded. A placement of 0.921 against a median of 0.892 is 2.9. `null` when either figure is.
     * 
     *
     * @var float|null
     */
    protected $inboxPlacementGapPoints;
    /**
     * Your share of everything the watched set sent over the period, your own sending included in the total. Your half of the ratio is an exact count of your own sending while the rest is the panel's estimate, so the two sides are measured differently.
     * 
     *
     * @return float|null
     */
    public function getShareOfVolumePercent(): ?float
    {
        return $this->shareOfVolumePercent;
    }
    /**
     * Your share of everything the watched set sent over the period, your own sending included in the total. Your half of the ratio is an exact count of your own sending while the rest is the panel's estimate, so the two sides are measured differently.
     *
     * @param float|null $shareOfVolumePercent
     *
     * @return self
     */
    public function setShareOfVolumePercent(?float $shareOfVolumePercent): self
    {
        $this->initialized['shareOfVolumePercent'] = true;
        $this->shareOfVolumePercent = $shareOfVolumePercent;
        return $this;
    }
    /**
     * How that share moved against the period immediately before, in percentage points. A share that went from 11.7 to 10.5 reports -1.2.
     * 
     *
     * @return float|null
     */
    public function getShareOfVolumeChangePoints(): ?float
    {
        return $this->shareOfVolumeChangePoints;
    }
    /**
     * How that share moved against the period immediately before, in percentage points. A share that went from 11.7 to 10.5 reports -1.2.
     *
     * @param float|null $shareOfVolumeChangePoints
     *
     * @return self
     */
    public function setShareOfVolumeChangePoints(?float $shareOfVolumeChangePoints): self
    {
        $this->initialized['shareOfVolumeChangePoints'] = true;
        $this->shareOfVolumeChangePoints = $shareOfVolumeChangePoints;
        return $this;
    }
    /**
     * Estimated volume the watched brands sent between them, excluding your own sending. A panel estimate, so read it as an order of magnitude rather than a count.
     * 
     *
     * @return int|null
     */
    public function getCompetitorSends(): ?int
    {
        return $this->competitorSends;
    }
    /**
     * Estimated volume the watched brands sent between them, excluding your own sending. A panel estimate, so read it as an order of magnitude rather than a count.
     *
     * @param int|null $competitorSends
     *
     * @return self
     */
    public function setCompetitorSends(?int $competitorSends): self
    {
        $this->initialized['competitorSends'] = true;
        $this->competitorSends = $competitorSends;
        return $this;
    }
    /**
     * Change in that volume against the period immediately before.
     *
     * @return float|null
     */
    public function getCompetitorSendsChangePercent(): ?float
    {
        return $this->competitorSendsChangePercent;
    }
    /**
     * Change in that volume against the period immediately before.
     *
     * @param float|null $competitorSendsChangePercent
     *
     * @return self
     */
    public function setCompetitorSendsChangePercent(?float $competitorSendsChangePercent): self
    {
        $this->initialized['competitorSendsChangePercent'] = true;
        $this->competitorSendsChangePercent = $competitorSendsChangePercent;
        return $this;
    }
    /**
     * Median campaigns per week across the brands you watch, per sending domain. Your own row is excluded, since it is the figure being held against this one.
     * 
     *
     * @return float|null
     */
    public function getPeerCadenceMedianPerWeek(): ?float
    {
        return $this->peerCadenceMedianPerWeek;
    }
    /**
     * Median campaigns per week across the brands you watch, per sending domain. Your own row is excluded, since it is the figure being held against this one.
     *
     * @param float|null $peerCadenceMedianPerWeek
     *
     * @return self
     */
    public function setPeerCadenceMedianPerWeek(?float $peerCadenceMedianPerWeek): self
    {
        $this->initialized['peerCadenceMedianPerWeek'] = true;
        $this->peerCadenceMedianPerWeek = $peerCadenceMedianPerWeek;
        return $this;
    }
    /**
     * Median inbox placement across the brands you watch. Your own row is excluded, as with the cadence median.
     * 
     *
     * @return float|null
     */
    public function getPeerInboxPlacementMedianRate(): ?float
    {
        return $this->peerInboxPlacementMedianRate;
    }
    /**
     * Median inbox placement across the brands you watch. Your own row is excluded, as with the cadence median.
     *
     * @param float|null $peerInboxPlacementMedianRate
     *
     * @return self
     */
    public function setPeerInboxPlacementMedianRate(?float $peerInboxPlacementMedianRate): self
    {
        $this->initialized['peerInboxPlacementMedianRate'] = true;
        $this->peerInboxPlacementMedianRate = $peerInboxPlacementMedianRate;
        return $this;
    }
    /**
     * Where your inbox placement ranks among the brands in that median and your own sending, 1 being the highest. Brands whose placements round to the same tenth of a percent, halves rounding up, share a rank. `null` when you have no placement figure or no watched brand has one.
     * 
     *
     * @return int|null
     */
    public function getInboxPlacementRank(): ?int
    {
        return $this->inboxPlacementRank;
    }
    /**
     * Where your inbox placement ranks among the brands in that median and your own sending, 1 being the highest. Brands whose placements round to the same tenth of a percent, halves rounding up, share a rank. `null` when you have no placement figure or no watched brand has one.
     *
     * @param int|null $inboxPlacementRank
     *
     * @return self
     */
    public function setInboxPlacementRank(?int $inboxPlacementRank): self
    {
        $this->initialized['inboxPlacementRank'] = true;
        $this->inboxPlacementRank = $inboxPlacementRank;
        return $this;
    }
    /**
     * How many placements that rank is out of, your own included. `null` exactly when the rank is.
     * 
     *
     * @return int|null
     */
    public function getInboxPlacementRankedBrands(): ?int
    {
        return $this->inboxPlacementRankedBrands;
    }
    /**
     * How many placements that rank is out of, your own included. `null` exactly when the rank is.
     *
     * @param int|null $inboxPlacementRankedBrands
     *
     * @return self
     */
    public function setInboxPlacementRankedBrands(?int $inboxPlacementRankedBrands): self
    {
        $this->initialized['inboxPlacementRankedBrands'] = true;
        $this->inboxPlacementRankedBrands = $inboxPlacementRankedBrands;
        return $this;
    }
    /**
     * Your inbox placement minus the peer median, in percentage points and not rounded. A placement of 0.921 against a median of 0.892 is 2.9. `null` when either figure is.
     * 
     *
     * @return float|null
     */
    public function getInboxPlacementGapPoints(): ?float
    {
        return $this->inboxPlacementGapPoints;
    }
    /**
     * Your inbox placement minus the peer median, in percentage points and not rounded. A placement of 0.921 against a median of 0.892 is 2.9. `null` when either figure is.
     *
     * @param float|null $inboxPlacementGapPoints
     *
     * @return self
     */
    public function setInboxPlacementGapPoints(?float $inboxPlacementGapPoints): self
    {
        $this->initialized['inboxPlacementGapPoints'] = true;
        $this->inboxPlacementGapPoints = $inboxPlacementGapPoints;
        return $this;
    }
}
