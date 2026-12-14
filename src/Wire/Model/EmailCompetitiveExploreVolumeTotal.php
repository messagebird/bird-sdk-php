<?php

namespace MessageBird\Wire\Model;

/**
 * Volume over the whole window. Raw counts are what the panel's members received; projected counts scale them to the estimated mailbox population.
 */
class EmailCompetitiveExploreVolumeTotal extends \ArrayObject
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
     * Messages panel members received in the inbox.
     *
     * @var int|null
     */
    protected $rawInbox;
    /**
     * Messages panel members received in spam.
     *
     * @var int|null
     */
    protected $rawSpam;
    /**
     * Estimated inbox deliveries across all mailboxes.
     *
     * @var int|null
     */
    protected $projectedInbox;
    /**
     * Estimated spam deliveries across all mailboxes.
     *
     * @var int|null
     */
    protected $projectedSpam;
    /**
     * Messages panel members received in the inbox.
     *
     * @return int|null
     */
    public function getRawInbox(): ?int
    {
        return $this->rawInbox;
    }
    /**
     * Messages panel members received in the inbox.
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
     * Messages panel members received in spam.
     *
     * @return int|null
     */
    public function getRawSpam(): ?int
    {
        return $this->rawSpam;
    }
    /**
     * Messages panel members received in spam.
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
     * Estimated inbox deliveries across all mailboxes.
     *
     * @return int|null
     */
    public function getProjectedInbox(): ?int
    {
        return $this->projectedInbox;
    }
    /**
     * Estimated inbox deliveries across all mailboxes.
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
     * Estimated spam deliveries across all mailboxes.
     *
     * @return int|null
     */
    public function getProjectedSpam(): ?int
    {
        return $this->projectedSpam;
    }
    /**
     * Estimated spam deliveries across all mailboxes.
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
}
