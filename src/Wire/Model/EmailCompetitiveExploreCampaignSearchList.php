<?php

namespace MessageBird\Wire\Model;

/**
 * When a competitive answer was read from the panel, whether it is one returned again, and what the request cost.
 */
class EmailCompetitiveExploreCampaignSearchList extends \ArrayObject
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
     * The page's campaigns. Campaigns sent from the workspace's own domains, the panel's synthetic daily low-volume entries and campaigns it recorded without a subject are left out, so a page can hold fewer than its size, or none. A campaign whose from address names no domain is credited to the search's `sending_domain` filter, then to its `from_address` filter's domain, and is left out when the search named neither. Such a campaign cannot be opened on its own (`E24004`), so use its figures here rather than searching again.
     * 
     *
     * @var list<EmailCompetitiveExploreCampaign>|null
     */
    protected $data;
    /**
     * The window an Explore answer covers, as UTC dates, both inclusive.
     *
     * @var EmailCompetitiveExplorePeriod|null
     */
    protected $period;
    /**
     * Whether campaigns sent from the workspace's own domains were left out of this page. The page is charged either way. Own sending is outside Competitive Insights; Inbox Insights covers the workspace's verified sending domains.
     *
     * @var bool|null
     */
    protected $ownResultsExcluded;
    /**
     * Cursor for the next page. Pass back as `starting_after` to advance forward. `null` when no next page exists.
     *
     * @var string|null
     */
    protected $nextCursor;
    /**
     * Cursor for the previous page. Pass back as `ending_before` to step backward. `null` when no previous page exists.
     *
     * @var string|null
     */
    protected $prevCursor;
    /**
     * Refresh anchor, the first row of this response. Pass back as `ending_before` to fetch what precedes it in the current sort order. On a newest-first sort those are the items that have appeared since; on any other sort they are the items that sort earlier, so refreshing such a list means re-fetching it instead. Non-`null` whenever `data` is non-empty; `null` only on an empty page. Distinct from `prev_cursor`.
     *
     * @var string|null
     */
    protected $refreshCursor;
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
     * The page's campaigns. Campaigns sent from the workspace's own domains, the panel's synthetic daily low-volume entries and campaigns it recorded without a subject are left out, so a page can hold fewer than its size, or none. A campaign whose from address names no domain is credited to the search's `sending_domain` filter, then to its `from_address` filter's domain, and is left out when the search named neither. Such a campaign cannot be opened on its own (`E24004`), so use its figures here rather than searching again.
     * 
     *
     * @return list<EmailCompetitiveExploreCampaign>|null
     */
    public function getData(): ?array
    {
        return $this->data;
    }
    /**
     * The page's campaigns. Campaigns sent from the workspace's own domains, the panel's synthetic daily low-volume entries and campaigns it recorded without a subject are left out, so a page can hold fewer than its size, or none. A campaign whose from address names no domain is credited to the search's `sending_domain` filter, then to its `from_address` filter's domain, and is left out when the search named neither. Such a campaign cannot be opened on its own (`E24004`), so use its figures here rather than searching again.
     *
     * @param list<EmailCompetitiveExploreCampaign>|null $data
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
     * Whether campaigns sent from the workspace's own domains were left out of this page. The page is charged either way. Own sending is outside Competitive Insights; Inbox Insights covers the workspace's verified sending domains.
     *
     * @return bool|null
     */
    public function getOwnResultsExcluded(): ?bool
    {
        return $this->ownResultsExcluded;
    }
    /**
     * Whether campaigns sent from the workspace's own domains were left out of this page. The page is charged either way. Own sending is outside Competitive Insights; Inbox Insights covers the workspace's verified sending domains.
     *
     * @param bool|null $ownResultsExcluded
     *
     * @return self
     */
    public function setOwnResultsExcluded(?bool $ownResultsExcluded): self
    {
        $this->initialized['ownResultsExcluded'] = true;
        $this->ownResultsExcluded = $ownResultsExcluded;
        return $this;
    }
    /**
     * Cursor for the next page. Pass back as `starting_after` to advance forward. `null` when no next page exists.
     *
     * @return string|null
     */
    public function getNextCursor(): ?string
    {
        return $this->nextCursor;
    }
    /**
     * Cursor for the next page. Pass back as `starting_after` to advance forward. `null` when no next page exists.
     *
     * @param string|null $nextCursor
     *
     * @return self
     */
    public function setNextCursor(?string $nextCursor): self
    {
        $this->initialized['nextCursor'] = true;
        $this->nextCursor = $nextCursor;
        return $this;
    }
    /**
     * Cursor for the previous page. Pass back as `ending_before` to step backward. `null` when no previous page exists.
     *
     * @return string|null
     */
    public function getPrevCursor(): ?string
    {
        return $this->prevCursor;
    }
    /**
     * Cursor for the previous page. Pass back as `ending_before` to step backward. `null` when no previous page exists.
     *
     * @param string|null $prevCursor
     *
     * @return self
     */
    public function setPrevCursor(?string $prevCursor): self
    {
        $this->initialized['prevCursor'] = true;
        $this->prevCursor = $prevCursor;
        return $this;
    }
    /**
     * Refresh anchor, the first row of this response. Pass back as `ending_before` to fetch what precedes it in the current sort order. On a newest-first sort those are the items that have appeared since; on any other sort they are the items that sort earlier, so refreshing such a list means re-fetching it instead. Non-`null` whenever `data` is non-empty; `null` only on an empty page. Distinct from `prev_cursor`.
     *
     * @return string|null
     */
    public function getRefreshCursor(): ?string
    {
        return $this->refreshCursor;
    }
    /**
     * Refresh anchor, the first row of this response. Pass back as `ending_before` to fetch what precedes it in the current sort order. On a newest-first sort those are the items that have appeared since; on any other sort they are the items that sort earlier, so refreshing such a list means re-fetching it instead. Non-`null` whenever `data` is non-empty; `null` only on an empty page. Distinct from `prev_cursor`.
     *
     * @param string|null $refreshCursor
     *
     * @return self
     */
    public function setRefreshCursor(?string $refreshCursor): self
    {
        $this->initialized['refreshCursor'] = true;
        $this->refreshCursor = $refreshCursor;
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
