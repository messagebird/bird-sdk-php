<?php

namespace MessageBird\Wire\Model;

/**
 * How much of the subject domain's audience also receives a domain's email, among the panel's members.
 */
class EmailCompetitiveExploreAudienceRow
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
     * The compared domain, lowercased.
     *
     * @var string|null
     */
    protected $domain;
    /**
     * The fraction of the subject's panel recipients who also receive this domain's email (0.32 means 32%).
     * 
     *
     * @var float|null
     */
    protected $overlapRate;
    /**
     * Panel members who receive email from both domains. A count of the panel's sample, not projected to the mailbox population.
     * 
     *
     * @var int|null
     */
    protected $recipientCount;
    /**
     * The fraction of this domain's panel email that was read; null when the panel reports none. A panel read rate is not an open rate.
     * 
     *
     * @var float|null
     */
    protected $readRate;
    /**
     * The compared domain, lowercased.
     *
     * @return string|null
     */
    public function getDomain(): ?string
    {
        return $this->domain;
    }
    /**
     * The compared domain, lowercased.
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
     * The fraction of the subject's panel recipients who also receive this domain's email (0.32 means 32%).
     * 
     *
     * @return float|null
     */
    public function getOverlapRate(): ?float
    {
        return $this->overlapRate;
    }
    /**
     * The fraction of the subject's panel recipients who also receive this domain's email (0.32 means 32%).
     *
     * @param float|null $overlapRate
     *
     * @return self
     */
    public function setOverlapRate(?float $overlapRate): self
    {
        $this->initialized['overlapRate'] = true;
        $this->overlapRate = $overlapRate;
        return $this;
    }
    /**
     * Panel members who receive email from both domains. A count of the panel's sample, not projected to the mailbox population.
     * 
     *
     * @return int|null
     */
    public function getRecipientCount(): ?int
    {
        return $this->recipientCount;
    }
    /**
     * Panel members who receive email from both domains. A count of the panel's sample, not projected to the mailbox population.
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
     * The fraction of this domain's panel email that was read; null when the panel reports none. A panel read rate is not an open rate.
     * 
     *
     * @return float|null
     */
    public function getReadRate(): ?float
    {
        return $this->readRate;
    }
    /**
     * The fraction of this domain's panel email that was read; null when the panel reports none. A panel read rate is not an open rate.
     *
     * @param float|null $readRate
     *
     * @return self
     */
    public function setReadRate(?float $readRate): self
    {
        $this->initialized['readRate'] = true;
        $this->readRate = $readRate;
        return $this;
    }
}
