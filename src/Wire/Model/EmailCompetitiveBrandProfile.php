<?php

namespace MessageBird\Wire\Model;

/**
 * One watched brand's figures for the period, with its placement broken out by mailbox provider.
 */
class EmailCompetitiveBrandProfile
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
     * One brand on the watchlist, with its figures for the requested period. Your own
     * workspace appears as a row too, so the table can be read as a single ranking.
     * 
     * Metrics are present on every row. Interpret `null` using each field's
     * description: it can mean unavailable, no observed campaign, or no overlap
     * returned by the panel. A `0` is a measurement rather than a gap.
     * 
     * Your measured sends and cadence cover the workspace. Your panel rates and
     * overlap describe only its highest-volume sending domain.
     * 
     * `esp` and `list_size` are the exception. They are populated only when you read a
     * single brand, and are always `null` on the watchlist whatever `panel_status`
     * reports.
     * 
     *
     * @var EmailCompetitiveWatchlistRow|null
     */
    protected $brand;
    /**
     * Placement per mailbox provider, in the order the panel returned them. Empty when the panel published no breakdown for the brand's domains.
     * 
     *
     * @var list<EmailCompetitiveProviderPlacement>|null
     */
    protected $providers;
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
     * One brand on the watchlist, with its figures for the requested period. Your own
     * workspace appears as a row too, so the table can be read as a single ranking.
     * 
     * Metrics are present on every row. Interpret `null` using each field's
     * description: it can mean unavailable, no observed campaign, or no overlap
     * returned by the panel. A `0` is a measurement rather than a gap.
     * 
     * Your measured sends and cadence cover the workspace. Your panel rates and
     * overlap describe only its highest-volume sending domain.
     * 
     * `esp` and `list_size` are the exception. They are populated only when you read a
     * single brand, and are always `null` on the watchlist whatever `panel_status`
     * reports.
     * 
     *
     * @return EmailCompetitiveWatchlistRow|null
     */
    public function getBrand(): ?EmailCompetitiveWatchlistRow
    {
        return $this->brand;
    }
    /**
    * One brand on the watchlist, with its figures for the requested period. Your own
    workspace appears as a row too, so the table can be read as a single ranking.
    
    Metrics are present on every row. Interpret `null` using each field's
    description: it can mean unavailable, no observed campaign, or no overlap
    returned by the panel. A `0` is a measurement rather than a gap.
    
    Your measured sends and cadence cover the workspace. Your panel rates and
    overlap describe only its highest-volume sending domain.
    
    `esp` and `list_size` are the exception. They are populated only when you read a
    single brand, and are always `null` on the watchlist whatever `panel_status`
    reports.
    
    *
    * @param EmailCompetitiveWatchlistRow|null $brand
    *
    * @return self
    */
    public function setBrand(?EmailCompetitiveWatchlistRow $brand): self
    {
        $this->initialized['brand'] = true;
        $this->brand = $brand;
        return $this;
    }
    /**
     * Placement per mailbox provider, in the order the panel returned them. Empty when the panel published no breakdown for the brand's domains.
     * 
     *
     * @return list<EmailCompetitiveProviderPlacement>|null
     */
    public function getProviders(): ?array
    {
        return $this->providers;
    }
    /**
     * Placement per mailbox provider, in the order the panel returned them. Empty when the panel published no breakdown for the brand's domains.
     *
     * @param list<EmailCompetitiveProviderPlacement>|null $providers
     *
     * @return self
     */
    public function setProviders(?array $providers): self
    {
        $this->initialized['providers'] = true;
        $this->providers = $providers;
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
