<?php

namespace MessageBird\Wire\Model;

/**
 * What the panel saw sent from one address over the window. These are whole-IP figures: they cover every sender on the address, so on a shared address they can include the workspace's own sending even though its domains are left out of `domains`.
 */
class EmailCompetitiveExploreIpRow extends \ArrayObject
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
}
