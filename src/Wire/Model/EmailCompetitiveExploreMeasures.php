<?php

namespace MessageBird\Wire\Model;

/**
 * A domain's figures over the window. Each requested metric is present with its own `status`, and those not requested are absent.
 */
class EmailCompetitiveExploreMeasures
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
     * The domain measured, lowercased and without a trailing dot.
     *
     * @var string|null
     */
    protected $domain;
    /**
     * The window an Explore answer covers, as UTC dates, both inclusive.
     *
     * @var EmailCompetitiveExplorePeriod|null
     */
    protected $period;
    /**
     * The domain's volume over the window, in total and as a series.
     *
     * @var EmailCompetitiveExploreVolume|null
     */
    protected $volume;
    /**
     * Placement by mailbox provider over the window.
     *
     * @var EmailCompetitiveExplorePlacement|null
     */
    protected $placement;
    /**
     * How often the domain sends campaigns. The panel averages whole weeks counted back from now, so this covers the whole weeks between `from` and now (at least one and at most 52), not the window's end: for a window ending in the past it spans more than the window, and for a start less than a week ago it spans the last 7 days.
     * 
     *
     * @var EmailCompetitiveExploreCadence|null
     */
    protected $cadence;
    /**
     * The share of the domain's mail that panel members read over the window. A panel read rate is not an open rate.
     * 
     *
     * @var EmailCompetitiveExploreReadRate|null
     */
    protected $readRate;
    /**
     * The email service providers the domain sends through and its estimated list size, over the panel's own trailing 30 days rather than the window.
     * 
     *
     * @var EmailCompetitiveExploreEsp|null
     */
    protected $esp;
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
     * The domain measured, lowercased and without a trailing dot.
     *
     * @return string|null
     */
    public function getDomain(): ?string
    {
        return $this->domain;
    }
    /**
     * The domain measured, lowercased and without a trailing dot.
     *
     * @param string|null $domain
     *
     * @return self
     */
    public function setDomain(?string $domain): self
    {
        $this->initialized['domain'] = true;
        $this->domain = $domain;
        return $this;
    }
    /**
     * The window an Explore answer covers, as UTC dates, both inclusive.
     *
     * @return EmailCompetitiveExplorePeriod|null
     */
    public function getPeriod(): ?EmailCompetitiveExplorePeriod
    {
        return $this->period;
    }
    /**
     * The window an Explore answer covers, as UTC dates, both inclusive.
     *
     * @param EmailCompetitiveExplorePeriod|null $period
     *
     * @return self
     */
    public function setPeriod(?EmailCompetitiveExplorePeriod $period): self
    {
        $this->initialized['period'] = true;
        $this->period = $period;
        return $this;
    }
    /**
     * The domain's volume over the window, in total and as a series.
     *
     * @return EmailCompetitiveExploreVolume|null
     */
    public function getVolume(): ?EmailCompetitiveExploreVolume
    {
        return $this->volume;
    }
    /**
     * The domain's volume over the window, in total and as a series.
     *
     * @param EmailCompetitiveExploreVolume|null $volume
     *
     * @return self
     */
    public function setVolume(?EmailCompetitiveExploreVolume $volume): self
    {
        $this->initialized['volume'] = true;
        $this->volume = $volume;
        return $this;
    }
    /**
     * Placement by mailbox provider over the window.
     *
     * @return EmailCompetitiveExplorePlacement|null
     */
    public function getPlacement(): ?EmailCompetitiveExplorePlacement
    {
        return $this->placement;
    }
    /**
     * Placement by mailbox provider over the window.
     *
     * @param EmailCompetitiveExplorePlacement|null $placement
     *
     * @return self
     */
    public function setPlacement(?EmailCompetitiveExplorePlacement $placement): self
    {
        $this->initialized['placement'] = true;
        $this->placement = $placement;
        return $this;
    }
    /**
     * How often the domain sends campaigns. The panel averages whole weeks counted back from now, so this covers the whole weeks between `from` and now (at least one and at most 52), not the window's end: for a window ending in the past it spans more than the window, and for a start less than a week ago it spans the last 7 days.
     * 
     *
     * @return EmailCompetitiveExploreCadence|null
     */
    public function getCadence(): ?EmailCompetitiveExploreCadence
    {
        return $this->cadence;
    }
    /**
     * How often the domain sends campaigns. The panel averages whole weeks counted back from now, so this covers the whole weeks between `from` and now (at least one and at most 52), not the window's end: for a window ending in the past it spans more than the window, and for a start less than a week ago it spans the last 7 days.
     *
     * @param EmailCompetitiveExploreCadence|null $cadence
     *
     * @return self
     */
    public function setCadence(?EmailCompetitiveExploreCadence $cadence): self
    {
        $this->initialized['cadence'] = true;
        $this->cadence = $cadence;
        return $this;
    }
    /**
     * The share of the domain's mail that panel members read over the window. A panel read rate is not an open rate.
     * 
     *
     * @return EmailCompetitiveExploreReadRate|null
     */
    public function getReadRate(): ?EmailCompetitiveExploreReadRate
    {
        return $this->readRate;
    }
    /**
     * The share of the domain's mail that panel members read over the window. A panel read rate is not an open rate.
     *
     * @param EmailCompetitiveExploreReadRate|null $readRate
     *
     * @return self
     */
    public function setReadRate(?EmailCompetitiveExploreReadRate $readRate): self
    {
        $this->initialized['readRate'] = true;
        $this->readRate = $readRate;
        return $this;
    }
    /**
     * The email service providers the domain sends through and its estimated list size, over the panel's own trailing 30 days rather than the window.
     * 
     *
     * @return EmailCompetitiveExploreEsp|null
     */
    public function getEsp(): ?EmailCompetitiveExploreEsp
    {
        return $this->esp;
    }
    /**
     * The email service providers the domain sends through and its estimated list size, over the panel's own trailing 30 days rather than the window.
     *
     * @param EmailCompetitiveExploreEsp|null $esp
     *
     * @return self
     */
    public function setEsp(?EmailCompetitiveExploreEsp $esp): self
    {
        $this->initialized['esp'] = true;
        $this->esp = $esp;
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
