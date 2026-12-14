<?php

namespace MessageBird\Wire\Model;

/**
 * How one mailbox provider placed the mail sent from the address over the window.
 */
class EmailCompetitiveExploreIpPlacementRow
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
     * The provider exactly as the panel names it on IP reads, such as `Google`, `Hotmail` or `Mail.com`. Treat the set as open. These names are not the identifiers Measure and the watched reads use (`gmail`, `hotmail`), so the two cannot be joined.
     * 
     *
     * @var string|null
     */
    protected $mailboxProvider;
    /**
     * Share of the address's mail this provider put in the inbox, as a fraction.
     *
     * @var float|null
     */
    protected $inboxRate;
    /**
     * Share of the address's mail this provider put in spam, as a fraction.
     *
     * @var float|null
     */
    protected $spamRate;
    /**
     * The provider exactly as the panel names it on IP reads, such as `Google`, `Hotmail` or `Mail.com`. Treat the set as open. These names are not the identifiers Measure and the watched reads use (`gmail`, `hotmail`), so the two cannot be joined.
     * 
     *
     * @return string|null
     */
    public function getMailboxProvider(): ?string
    {
        return $this->mailboxProvider;
    }
    /**
     * The provider exactly as the panel names it on IP reads, such as `Google`, `Hotmail` or `Mail.com`. Treat the set as open. These names are not the identifiers Measure and the watched reads use (`gmail`, `hotmail`), so the two cannot be joined.
     *
     * @param string|null $mailboxProvider
     *
     * @return self
     */
    public function setMailboxProvider(?string $mailboxProvider): self
    {
        $this->initialized['mailboxProvider'] = true;
        $this->mailboxProvider = $mailboxProvider;
        return $this;
    }
    /**
     * Share of the address's mail this provider put in the inbox, as a fraction.
     *
     * @return float|null
     */
    public function getInboxRate(): ?float
    {
        return $this->inboxRate;
    }
    /**
     * Share of the address's mail this provider put in the inbox, as a fraction.
     *
     * @param float|null $inboxRate
     *
     * @return self
     */
    public function setInboxRate(?float $inboxRate): self
    {
        $this->initialized['inboxRate'] = true;
        $this->inboxRate = $inboxRate;
        return $this;
    }
    /**
     * Share of the address's mail this provider put in spam, as a fraction.
     *
     * @return float|null
     */
    public function getSpamRate(): ?float
    {
        return $this->spamRate;
    }
    /**
     * Share of the address's mail this provider put in spam, as a fraction.
     *
     * @param float|null $spamRate
     *
     * @return self
     */
    public function setSpamRate(?float $spamRate): self
    {
        $this->initialized['spamRate'] = true;
        $this->spamRate = $spamRate;
        return $this;
    }
}
