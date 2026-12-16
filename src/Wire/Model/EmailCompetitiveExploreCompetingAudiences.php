<?php

namespace MessageBird\Wire\Model;

/**
 * When a competitive answer was read from the panel, whether it is one returned again, and what the request cost.
 */
class EmailCompetitiveExploreCompetingAudiences extends \ArrayObject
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
     * The subject domain, lowercased and without a trailing dot.
     *
     * @var string|null
     */
    protected $domain;
    /**
     * Panel members who receive the subject domain's email, the base each `overlap_rate` is a fraction of. A count of the panel's sample, not projected.
     * 
     *
     * @var int|null
     */
    protected $recipientCount;
    /**
     * The competing domains, strongest overlap first. Domains the workspace watches are included; its own domains are left out. Empty when no domain shares 10% of the audience, which is still a charged answer.
     * 
     *
     * @var list<EmailCompetitiveExploreAudienceRow>|null
     */
    protected $data;
    /**
     * Whether domains of the workspace's own were left out. The answer is charged either way. Own sending is outside Competitive Insights; Inbox Insights covers the workspace's verified sending domains.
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
     * The subject domain, lowercased and without a trailing dot.
     *
     * @return string|null
     */
    public function getDomain(): ?string
    {
        return $this->domain;
    }
    /**
     * The subject domain, lowercased and without a trailing dot.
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
     * Panel members who receive the subject domain's email, the base each `overlap_rate` is a fraction of. A count of the panel's sample, not projected.
     * 
     *
     * @return int|null
     */
    public function getRecipientCount(): ?int
    {
        return $this->recipientCount;
    }
    /**
     * Panel members who receive the subject domain's email, the base each `overlap_rate` is a fraction of. A count of the panel's sample, not projected.
     *
     * @param int|null $recipientCount
     *
     * @return self
     */
    public function setRecipientCount(?int $recipientCount): self
    {
        $this->initialized['recipientCount'] = true;
        $this->recipientCount = $recipientCount;
        return $this;
    }
    /**
     * The competing domains, strongest overlap first. Domains the workspace watches are included; its own domains are left out. Empty when no domain shares 10% of the audience, which is still a charged answer.
     * 
     *
     * @return list<EmailCompetitiveExploreAudienceRow>|null
     */
    public function getData(): ?array
    {
        return $this->data;
    }
    /**
     * The competing domains, strongest overlap first. Domains the workspace watches are included; its own domains are left out. Empty when no domain shares 10% of the audience, which is still a charged answer.
     *
     * @param list<EmailCompetitiveExploreAudienceRow>|null $data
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
     * Whether domains of the workspace's own were left out. The answer is charged either way. Own sending is outside Competitive Insights; Inbox Insights covers the workspace's verified sending domains.
     *
     * @return bool|null
     */
    public function getOwnResultsExcluded(): ?bool
    {
        return $this->ownResultsExcluded;
    }
    /**
     * Whether domains of the workspace's own were left out. The answer is charged either way. Own sending is outside Competitive Insights; Inbox Insights covers the workspace's verified sending domains.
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
