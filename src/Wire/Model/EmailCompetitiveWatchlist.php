<?php

namespace MessageBird\Wire\Model;

/**
 * The workspace's competitor watchlist with its figures for the requested period.
 * 
 * The list is capped by the organization's competitor limit and is returned whole,
 * so it is not paginated. Your own row is included and is always first.
 */
class EmailCompetitiveWatchlist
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
     * The period the response describes. Most reports resolve a rolling window when
     * requested; send-time and notable reports can carry the panel's own window.
     * These bounds describe coverage, not a guarantee of measurement freshness.
     * 
     *
     * @var EmailCompetitivePeriod|null
     */
    protected $period;
    /**
     * Where your sending sits against the brands you watch, over the same period as the
     * rows.
     * 
     * Every figure here is derived from those rows rather than measured separately, so
     * the two always agree. As on a row, each is present and `null` when the rows cannot
     * support it: the peer medians need at least one watched brand the panel reported
     * on, and the share figures need sending of your own to compare.
     * 
     *
     * @var EmailCompetitiveWatchlistSummary|null
     */
    protected $summary;
    /**
     * Your own row first, then each watched brand in the order it was added. Your row is present once your workspace has sent email, since before that there is no sending of yours to compare against. Empty for a workspace that has neither sent nor added a brand.
     * 
     *
     * @var list<EmailCompetitiveWatchlistRow>|null
     */
    protected $data;
    /**
     * Watched brands whose rental could not pay its last renewal. They have no figures until the wallet can pay and they are bought again, which happens automatically, and they still count toward the organization's limit. The brand, campaign, and send-time reads return `404` for a paused brand's `id` until it is bought again. Adding the brand again buys it at once, and removing it takes it off the watchlist.
     * 
     *
     * @var list<EmailCompetitiveWatchlistBrand>|null
     */
    protected $pausedBrands;
    /**
     * Watched brands that now send from one of the workspace's own domains. Competitive Insights returns no figures for them and charges nothing for them, and the brand, campaign, send-time and volume reads refuse them. A brand like this stops renewing, and leaves the watchlist when its paid month ends; until then it still counts toward the organization's limit. Own sending is outside Competitive Insights; Inbox Insights covers the workspace's verified sending domains.
     * 
     *
     * @var list<EmailCompetitiveWatchlistBrand>|null
     */
    protected $ownBrands;
    /**
     * When Bird read this answer from the panel. On a returned answer this is the original read, up to 24 hours ago.
     * 
     *
     * @var \DateTime|null
     */
    protected $fetchedAt;
    /**
     * Whether this is the answer the workspace got for the same request in the last 24 hours, returned again for free. Pass `refresh=true` to read the panel again.
     * 
     *
     * @var bool|null
     */
    protected $replayed;
    /**
     * What this request was charged, net of tax, in the organization's wallet currency. Zero when it was free: covered by included requests, returned again within 24 hours, cut short by a panel failure, or a watched-brand read viewed in the dashboard (Explore reads are charged in the dashboard too). An answer with no data is charged like any other. `null` when the amount could not be read: Billing could not report the amount of a charge it made, or the wallet currency of a free request could not be read.
     * 
     *
     * @var EmailCompetitiveCost|null
     */
    protected $cost;
    /**
     * The period the response describes. Most reports resolve a rolling window when
     * requested; send-time and notable reports can carry the panel's own window.
     * These bounds describe coverage, not a guarantee of measurement freshness.
     * 
     *
     * @return EmailCompetitivePeriod|null
     */
    public function getPeriod(): ?EmailCompetitivePeriod
    {
        return $this->period;
    }
    /**
    * The period the response describes. Most reports resolve a rolling window when
    requested; send-time and notable reports can carry the panel's own window.
    These bounds describe coverage, not a guarantee of measurement freshness.
    
    *
    * @param EmailCompetitivePeriod|null $period
    *
    * @return self
    */
    public function setPeriod(?EmailCompetitivePeriod $period): self
    {
        $this->initialized['period'] = true;
        $this->period = $period;
        return $this;
    }
    /**
     * Where your sending sits against the brands you watch, over the same period as the
     * rows.
     * 
     * Every figure here is derived from those rows rather than measured separately, so
     * the two always agree. As on a row, each is present and `null` when the rows cannot
     * support it: the peer medians need at least one watched brand the panel reported
     * on, and the share figures need sending of your own to compare.
     * 
     *
     * @return EmailCompetitiveWatchlistSummary|null
     */
    public function getSummary(): ?EmailCompetitiveWatchlistSummary
    {
        return $this->summary;
    }
    /**
    * Where your sending sits against the brands you watch, over the same period as the
    rows.
    
    Every figure here is derived from those rows rather than measured separately, so
    the two always agree. As on a row, each is present and `null` when the rows cannot
    support it: the peer medians need at least one watched brand the panel reported
    on, and the share figures need sending of your own to compare.
    
    *
    * @param EmailCompetitiveWatchlistSummary|null $summary
    *
    * @return self
    */
    public function setSummary(?EmailCompetitiveWatchlistSummary $summary): self
    {
        $this->initialized['summary'] = true;
        $this->summary = $summary;
        return $this;
    }
    /**
     * Your own row first, then each watched brand in the order it was added. Your row is present once your workspace has sent email, since before that there is no sending of yours to compare against. Empty for a workspace that has neither sent nor added a brand.
     * 
     *
     * @return list<EmailCompetitiveWatchlistRow>|null
     */
    public function getData(): ?array
    {
        return $this->data;
    }
    /**
     * Your own row first, then each watched brand in the order it was added. Your row is present once your workspace has sent email, since before that there is no sending of yours to compare against. Empty for a workspace that has neither sent nor added a brand.
     *
     * @param list<EmailCompetitiveWatchlistRow>|null $data
     *
     * @return self
     */
    public function setData(?array $data): self
    {
        $this->initialized['data'] = true;
        $this->data = $data;
        return $this;
    }
    /**
     * Watched brands whose rental could not pay its last renewal. They have no figures until the wallet can pay and they are bought again, which happens automatically, and they still count toward the organization's limit. The brand, campaign, and send-time reads return `404` for a paused brand's `id` until it is bought again. Adding the brand again buys it at once, and removing it takes it off the watchlist.
     * 
     *
     * @return list<EmailCompetitiveWatchlistBrand>|null
     */
    public function getPausedBrands(): ?array
    {
        return $this->pausedBrands;
    }
    /**
     * Watched brands whose rental could not pay its last renewal. They have no figures until the wallet can pay and they are bought again, which happens automatically, and they still count toward the organization's limit. The brand, campaign, and send-time reads return `404` for a paused brand's `id` until it is bought again. Adding the brand again buys it at once, and removing it takes it off the watchlist.
     *
     * @param list<EmailCompetitiveWatchlistBrand>|null $pausedBrands
     *
     * @return self
     */
    public function setPausedBrands(?array $pausedBrands): self
    {
        $this->initialized['pausedBrands'] = true;
        $this->pausedBrands = $pausedBrands;
        return $this;
    }
    /**
     * Watched brands that now send from one of the workspace's own domains. Competitive Insights returns no figures for them and charges nothing for them, and the brand, campaign, send-time and volume reads refuse them. A brand like this stops renewing, and leaves the watchlist when its paid month ends; until then it still counts toward the organization's limit. Own sending is outside Competitive Insights; Inbox Insights covers the workspace's verified sending domains.
     * 
     *
     * @return list<EmailCompetitiveWatchlistBrand>|null
     */
    public function getOwnBrands(): ?array
    {
        return $this->ownBrands;
    }
    /**
     * Watched brands that now send from one of the workspace's own domains. Competitive Insights returns no figures for them and charges nothing for them, and the brand, campaign, send-time and volume reads refuse them. A brand like this stops renewing, and leaves the watchlist when its paid month ends; until then it still counts toward the organization's limit. Own sending is outside Competitive Insights; Inbox Insights covers the workspace's verified sending domains.
     *
     * @param list<EmailCompetitiveWatchlistBrand>|null $ownBrands
     *
     * @return self
     */
    public function setOwnBrands(?array $ownBrands): self
    {
        $this->initialized['ownBrands'] = true;
        $this->ownBrands = $ownBrands;
        return $this;
    }
    /**
     * When Bird read this answer from the panel. On a returned answer this is the original read, up to 24 hours ago.
     * 
     *
     * @return \DateTime|null
     */
    public function getFetchedAt(): ?\DateTime
    {
        return $this->fetchedAt;
    }
    /**
     * When Bird read this answer from the panel. On a returned answer this is the original read, up to 24 hours ago.
     *
     * @param \DateTime|null $fetchedAt
     *
     * @return self
     */
    public function setFetchedAt(?\DateTime $fetchedAt): self
    {
        $this->initialized['fetchedAt'] = true;
        $this->fetchedAt = $fetchedAt;
        return $this;
    }
    /**
     * Whether this is the answer the workspace got for the same request in the last 24 hours, returned again for free. Pass `refresh=true` to read the panel again.
     * 
     *
     * @return bool|null
     */
    public function getReplayed(): ?bool
    {
        return $this->replayed;
    }
    /**
     * Whether this is the answer the workspace got for the same request in the last 24 hours, returned again for free. Pass `refresh=true` to read the panel again.
     *
     * @param bool|null $replayed
     *
     * @return self
     */
    public function setReplayed(?bool $replayed): self
    {
        $this->initialized['replayed'] = true;
        $this->replayed = $replayed;
        return $this;
    }
    /**
     * What this request was charged, net of tax, in the organization's wallet currency. Zero when it was free: covered by included requests, returned again within 24 hours, cut short by a panel failure, or a watched-brand read viewed in the dashboard (Explore reads are charged in the dashboard too). An answer with no data is charged like any other. `null` when the amount could not be read: Billing could not report the amount of a charge it made, or the wallet currency of a free request could not be read.
     * 
     *
     * @return EmailCompetitiveCost|null
     */
    public function getCost(): ?EmailCompetitiveCost
    {
        return $this->cost;
    }
    /**
     * What this request was charged, net of tax, in the organization's wallet currency. Zero when it was free: covered by included requests, returned again within 24 hours, cut short by a panel failure, or a watched-brand read viewed in the dashboard (Explore reads are charged in the dashboard too). An answer with no data is charged like any other. `null` when the amount could not be read: Billing could not report the amount of a charge it made, or the wallet currency of a free request could not be read.
     *
     * @param EmailCompetitiveCost|null $cost
     *
     * @return self
     */
    public function setCost(?EmailCompetitiveCost $cost): self
    {
        $this->initialized['cost'] = true;
        $this->cost = $cost;
        return $this;
    }
}
