<?php

namespace MessageBird\Wire\Model;

/**
 * One campaign the panel saw sent from the address. The panel gives a sample no campaign identifier, so it cannot be opened.
 */
class EmailCompetitiveExploreIpSampleCampaign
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
     * The domain the campaign was sent from.
     *
     * @var string|null
     */
    protected $sendingDomain;
    /**
     * The campaign's subject, with personal details redacted by the panel.
     *
     * @var string|null
     */
    protected $subject;
    /**
     * When the panel first saw the campaign.
     *
     * @var \DateTime|null
     */
    protected $firstSeenAt;
    /**
     * When the panel last saw the campaign.
     *
     * @var \DateTime|null
     */
    protected $lastSeenAt;
    /**
     * The domain the campaign was sent from.
     *
     * @return string|null
     */
    public function getSendingDomain(): ?string
    {
        return $this->sendingDomain;
    }
    /**
     * The domain the campaign was sent from.
     *
     * @param string|null $sendingDomain
     *
     * @return self
     */
    public function setSendingDomain(?string $sendingDomain): self
    {
        $this->initialized['sendingDomain'] = true;
        $this->sendingDomain = $sendingDomain;
        return $this;
    }
    /**
     * The campaign's subject, with personal details redacted by the panel.
     *
     * @return string|null
     */
    public function getSubject(): ?string
    {
        return $this->subject;
    }
    /**
     * The campaign's subject, with personal details redacted by the panel.
     *
     * @param string|null $subject
     *
     * @return self
     */
    public function setSubject(?string $subject): self
    {
        $this->initialized['subject'] = true;
        $this->subject = $subject;
        return $this;
    }
    /**
     * When the panel first saw the campaign.
     *
     * @return \DateTime|null
     */
    public function getFirstSeenAt(): ?\DateTime
    {
        return $this->firstSeenAt;
    }
    /**
     * When the panel first saw the campaign.
     *
     * @param \DateTime|null $firstSeenAt
     *
     * @return self
     */
    public function setFirstSeenAt(?\DateTime $firstSeenAt): self
    {
        $this->initialized['firstSeenAt'] = true;
        $this->firstSeenAt = $firstSeenAt;
        return $this;
    }
    /**
     * When the panel last saw the campaign.
     *
     * @return \DateTime|null
     */
    public function getLastSeenAt(): ?\DateTime
    {
        return $this->lastSeenAt;
    }
    /**
     * When the panel last saw the campaign.
     *
     * @param \DateTime|null $lastSeenAt
     *
     * @return self
     */
    public function setLastSeenAt(?\DateTime $lastSeenAt): self
    {
        $this->initialized['lastSeenAt'] = true;
        $this->lastSeenAt = $lastSeenAt;
        return $this;
    }
}
