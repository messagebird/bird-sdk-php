<?php

namespace MessageBird\Wire\Model;

/**
 * When a competitive answer was read from the panel, whether it is one returned again, and what the request cost.
 */
class EmailCompetitiveExploreIp extends \ArrayObject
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
     * The address.
     *
     * @var string|null
     */
    protected $ip;
    /**
     * Messages the panel's members received from the address: a raw observation count, not a projection. A range's per-address counts do not add up to its range total.
     * 
     *
     * @var int|null
     */
    protected $volume;
    /**
     * Campaigns the panel saw sent from the address.
     *
     * @var int|null
     */
    protected $campaignCount;
    /**
     * The first UTC day in the window the panel saw mail from the address; the panel reports addresses by day. Null when it did not report one.
     * 
     *
     * @var \DateTime|null
     */
    protected $firstSeenOn;
    /**
     * The last UTC day in the window the panel saw mail from the address, inclusive. Null when it did not report one.
     * 
     *
     * @var \DateTime|null
     */
    protected $lastSeenOn;
    /**
     * Whether the panel found the address on a blocklist; null when it did not report it.
     *
     * @var bool|null
     */
    protected $blocklisted;
    /**
     * The sending domains the panel saw on the address, without the workspace's own. A shared ESP address lists many unrelated senders.
     * 
     *
     * @var list<string>|null
     */
    protected $domains;
    /**
     * Placement by mailbox provider, in the order the panel returned them.
     *
     * @var list<EmailCompetitiveExploreIpPlacementRow>|null
     */
    protected $placement;
    /**
     * The window an Explore answer covers, as UTC dates, both inclusive.
     *
     * @var EmailCompetitiveExplorePeriod|null
     */
    protected $period;
    /**
     * A sample of the campaigns the panel saw from the address, without those sent from the workspace's own domains.
     * 
     *
     * @var list<EmailCompetitiveExploreIpSampleCampaign>|null
     */
    protected $sampleCampaigns;
    /**
     * Whether domains or sample campaigns that are the workspace's own were left out. The address's figures still include them.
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
     * The address.
     *
     * @return string|null
     */
    public function getIp(): ?string
    {
        return $this->ip;
    }
    /**
     * The address.
     *
     * @param string|null $ip
     *
     * @return self
     */
    public function setIp(?string $ip): self
    {
        $this->initialized['ip'] = true;
        $this->ip = $ip;
        return $this;
    }
    /**
     * Messages the panel's members received from the address: a raw observation count, not a projection. A range's per-address counts do not add up to its range total.
     * 
     *
     * @return int|null
     */
    public function getVolume(): ?int
    {
        return $this->volume;
    }
    /**
     * Messages the panel's members received from the address: a raw observation count, not a projection. A range's per-address counts do not add up to its range total.
     *
     * @param int|null $volume
     *
     * @return self
     */
    public function setVolume(?int $volume): self
    {
        $this->initialized['volume'] = true;
        $this->volume = $volume;
        return $this;
    }
    /**
     * Campaigns the panel saw sent from the address.
     *
     * @return int|null
     */
    public function getCampaignCount(): ?int
    {
        return $this->campaignCount;
    }
    /**
     * Campaigns the panel saw sent from the address.
     *
     * @param int|null $campaignCount
     *
     * @return self
     */
    public function setCampaignCount(?int $campaignCount): self
    {
        $this->initialized['campaignCount'] = true;
        $this->campaignCount = $campaignCount;
        return $this;
    }
    /**
     * The first UTC day in the window the panel saw mail from the address; the panel reports addresses by day. Null when it did not report one.
     * 
     *
     * @return \DateTime|null
     */
    public function getFirstSeenOn(): ?\DateTime
    {
        return $this->firstSeenOn;
    }
    /**
     * The first UTC day in the window the panel saw mail from the address; the panel reports addresses by day. Null when it did not report one.
     *
     * @param \DateTime|null $firstSeenOn
     *
     * @return self
     */
    public function setFirstSeenOn(?\DateTime $firstSeenOn): self
    {
        $this->initialized['firstSeenOn'] = true;
        $this->firstSeenOn = $firstSeenOn;
        return $this;
    }
    /**
     * The last UTC day in the window the panel saw mail from the address, inclusive. Null when it did not report one.
     * 
     *
     * @return \DateTime|null
     */
    public function getLastSeenOn(): ?\DateTime
    {
        return $this->lastSeenOn;
    }
    /**
     * The last UTC day in the window the panel saw mail from the address, inclusive. Null when it did not report one.
     *
     * @param \DateTime|null $lastSeenOn
     *
     * @return self
     */
    public function setLastSeenOn(?\DateTime $lastSeenOn): self
    {
        $this->initialized['lastSeenOn'] = true;
        $this->lastSeenOn = $lastSeenOn;
        return $this;
    }
    /**
     * Whether the panel found the address on a blocklist; null when it did not report it.
     *
     * @return bool|null
     */
    public function getBlocklisted(): ?bool
    {
        return $this->blocklisted;
    }
    /**
     * Whether the panel found the address on a blocklist; null when it did not report it.
     *
     * @param bool|null $blocklisted
     *
     * @return self
     */
    public function setBlocklisted(?bool $blocklisted): self
    {
        $this->initialized['blocklisted'] = true;
        $this->blocklisted = $blocklisted;
        return $this;
    }
    /**
     * The sending domains the panel saw on the address, without the workspace's own. A shared ESP address lists many unrelated senders.
     * 
     *
     * @return list<string>|null
     */
    public function getDomains(): ?array
    {
        return $this->domains;
    }
    /**
     * The sending domains the panel saw on the address, without the workspace's own. A shared ESP address lists many unrelated senders.
     *
     * @param list<string>|null $domains
     *
     * @return self
     */
    public function setDomains(?array $domains): self
    {
        $this->initialized['domains'] = true;
        $this->domains = $domains;
        return $this;
    }
    /**
     * Placement by mailbox provider, in the order the panel returned them.
     *
     * @return list<EmailCompetitiveExploreIpPlacementRow>|null
     */
    public function getPlacement(): ?array
    {
        return $this->placement;
    }
    /**
     * Placement by mailbox provider, in the order the panel returned them.
     *
     * @param list<EmailCompetitiveExploreIpPlacementRow>|null $placement
     *
     * @return self
     */
    public function setPlacement(?array $placement): self
    {
        $this->initialized['placement'] = true;
        $this->placement = $placement;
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
     * A sample of the campaigns the panel saw from the address, without those sent from the workspace's own domains.
     * 
     *
     * @return list<EmailCompetitiveExploreIpSampleCampaign>|null
     */
    public function getSampleCampaigns(): ?array
    {
        return $this->sampleCampaigns;
    }
    /**
     * A sample of the campaigns the panel saw from the address, without those sent from the workspace's own domains.
     *
     * @param list<EmailCompetitiveExploreIpSampleCampaign>|null $sampleCampaigns
     *
     * @return self
     */
    public function setSampleCampaigns(?array $sampleCampaigns): self
    {
        $this->initialized['sampleCampaigns'] = true;
        $this->sampleCampaigns = $sampleCampaigns;
        return $this;
    }
    /**
     * Whether domains or sample campaigns that are the workspace's own were left out. The address's figures still include them.
     *
     * @return bool|null
     */
    public function getOwnResultsExcluded(): ?bool
    {
        return $this->ownResultsExcluded;
    }
    /**
     * Whether domains or sample campaigns that are the workspace's own were left out. The address's figures still include them.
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
