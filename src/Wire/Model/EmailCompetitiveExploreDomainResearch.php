<?php

namespace MessageBird\Wire\Model;

/**
 * When a competitive answer was read from the panel, whether it is one returned again, and what the request cost.
 */
class EmailCompetitiveExploreDomainResearch extends \ArrayObject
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
     * The window an Explore answer covers, as UTC dates, both inclusive.
     *
     * @var EmailCompetitiveExplorePeriod|null
     */
    protected $period;
    /**
     * One row per researched domain, sorted by domain. Domains of the workspace's own are left out.
     * 
     *
     * @var list<EmailCompetitiveExploreResearchRow>|null
     */
    protected $data;
    /**
     * Whether own domains were left out of the delivered answer, including domains excluded when a saved answer was first fetched. Replay does not fetch rows omitted earlier. The answer is charged either way. Own sending is outside Competitive Insights; Inbox Insights covers the workspace's verified sending domains.
     *
     * @var bool|null
     */
    protected $ownResultsExcluded;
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
     * One row per researched domain, sorted by domain. Domains of the workspace's own are left out.
     * 
     *
     * @return list<EmailCompetitiveExploreResearchRow>|null
     */
    public function getData(): ?array
    {
        return $this->data;
    }
    /**
     * One row per researched domain, sorted by domain. Domains of the workspace's own are left out.
     *
     * @param list<EmailCompetitiveExploreResearchRow>|null $data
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
     * Whether own domains were left out of the delivered answer, including domains excluded when a saved answer was first fetched. Replay does not fetch rows omitted earlier. The answer is charged either way. Own sending is outside Competitive Insights; Inbox Insights covers the workspace's verified sending domains.
     *
     * @return bool|null
     */
    public function getOwnResultsExcluded(): ?bool
    {
        return $this->ownResultsExcluded;
    }
    /**
     * Whether own domains were left out of the delivered answer, including domains excluded when a saved answer was first fetched. Replay does not fetch rows omitted earlier. The answer is charged either way. Own sending is outside Competitive Insights; Inbox Insights covers the workspace's verified sending domains.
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
