<?php

namespace MessageBird\Wire\Model;

/**
 * The addresses in an IPv4 range the panel saw mail from over the window, one row each. Addresses with no traffic are left out, so `data` can be short or empty.
 */
class EmailCompetitiveExploreIpRangeScan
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
     * The range's first address.
     *
     * @var string|null
     */
    protected $startIp;
    /**
     * The range's last address, inclusive.
     *
     * @var string|null
     */
    protected $endIp;
    /**
     * The window an Explore answer covers, as UTC dates, both inclusive.
     *
     * @var EmailCompetitiveExplorePeriod|null
     */
    protected $period;
    /**
     * One row per address with traffic, in the panel's order. The organization's own dedicated IP addresses are left out, and so are the workspace's own domains within each row.
     * 
     *
     * @var list<EmailCompetitiveExploreIpRow>|null
     */
    protected $data;
    /**
     * Whether an own dedicated IP address with traffic, or one of the workspace's own domains, was left out. Each remaining row's figures still cover every sender on its address.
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
     * The range's first address.
     *
     * @return string|null
     */
    public function getStartIp(): ?string
    {
        return $this->startIp;
    }
    /**
     * The range's first address.
     *
     * @param string|null $startIp
     *
     * @return self
     */
    public function setStartIp(?string $startIp): self
    {
        $this->initialized['startIp'] = true;
        $this->startIp = $startIp;
        return $this;
    }
    /**
     * The range's last address, inclusive.
     *
     * @return string|null
     */
    public function getEndIp(): ?string
    {
        return $this->endIp;
    }
    /**
     * The range's last address, inclusive.
     *
     * @param string|null $endIp
     *
     * @return self
     */
    public function setEndIp(?string $endIp): self
    {
        $this->initialized['endIp'] = true;
        $this->endIp = $endIp;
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
     * One row per address with traffic, in the panel's order. The organization's own dedicated IP addresses are left out, and so are the workspace's own domains within each row.
     * 
     *
     * @return list<EmailCompetitiveExploreIpRow>|null
     */
    public function getData(): ?array
    {
        return $this->data;
    }
    /**
     * One row per address with traffic, in the panel's order. The organization's own dedicated IP addresses are left out, and so are the workspace's own domains within each row.
     *
     * @param list<EmailCompetitiveExploreIpRow>|null $data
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
     * Whether an own dedicated IP address with traffic, or one of the workspace's own domains, was left out. Each remaining row's figures still cover every sender on its address.
     *
     * @return bool|null
     */
    public function getOwnResultsExcluded(): ?bool
    {
        return $this->ownResultsExcluded;
    }
    /**
     * Whether an own dedicated IP address with traffic, or one of the workspace's own domains, was left out. Each remaining row's figures still cover every sender on its address.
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
