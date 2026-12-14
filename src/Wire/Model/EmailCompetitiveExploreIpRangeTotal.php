<?php

namespace MessageBird\Wire\Model;

/**
 * The panel's volume across an IPv4 range over the window. These are whole-range figures: they cover every sender on the addresses, so they can include the workspace's own sending through a shared address. They are not the sum of a range scan's per-address `volume`, which the panel counts differently.
 */
class EmailCompetitiveExploreIpRangeTotal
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
     * Messages panel members received in the inbox from the range.
     *
     * @var int|null
     */
    protected $rawInbox;
    /**
     * Messages panel members received in spam from the range.
     *
     * @var int|null
     */
    protected $rawSpam;
    /**
     * Estimated inbox deliveries from the range across all mailboxes.
     *
     * @var int|null
     */
    protected $projectedInbox;
    /**
     * Estimated spam deliveries from the range across all mailboxes.
     *
     * @var int|null
     */
    protected $projectedSpam;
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
     * Messages panel members received in the inbox from the range.
     *
     * @return int|null
     */
    public function getRawInbox(): ?int
    {
        return $this->rawInbox;
    }
    /**
     * Messages panel members received in the inbox from the range.
     *
     * @param int|null $rawInbox
     *
     * @return self
     */
    public function setRawInbox(?int $rawInbox): self
    {
        $this->initialized['rawInbox'] = true;
        $this->rawInbox = $rawInbox;
        return $this;
    }
    /**
     * Messages panel members received in spam from the range.
     *
     * @return int|null
     */
    public function getRawSpam(): ?int
    {
        return $this->rawSpam;
    }
    /**
     * Messages panel members received in spam from the range.
     *
     * @param int|null $rawSpam
     *
     * @return self
     */
    public function setRawSpam(?int $rawSpam): self
    {
        $this->initialized['rawSpam'] = true;
        $this->rawSpam = $rawSpam;
        return $this;
    }
    /**
     * Estimated inbox deliveries from the range across all mailboxes.
     *
     * @return int|null
     */
    public function getProjectedInbox(): ?int
    {
        return $this->projectedInbox;
    }
    /**
     * Estimated inbox deliveries from the range across all mailboxes.
     *
     * @param int|null $projectedInbox
     *
     * @return self
     */
    public function setProjectedInbox(?int $projectedInbox): self
    {
        $this->initialized['projectedInbox'] = true;
        $this->projectedInbox = $projectedInbox;
        return $this;
    }
    /**
     * Estimated spam deliveries from the range across all mailboxes.
     *
     * @return int|null
     */
    public function getProjectedSpam(): ?int
    {
        return $this->projectedSpam;
    }
    /**
     * Estimated spam deliveries from the range across all mailboxes.
     *
     * @param int|null $projectedSpam
     *
     * @return self
     */
    public function setProjectedSpam(?int $projectedSpam): self
    {
        $this->initialized['projectedSpam'] = true;
        $this->projectedSpam = $projectedSpam;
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
