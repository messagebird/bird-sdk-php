<?php

namespace MessageBird\Wire\Model;

/**
 * How one mailbox provider placed the domain's mail over the window.
 */
class EmailCompetitiveExplorePlacementRow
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
     * A mailbox provider, as the email panel identifies it. A lowercase identifier rather than a
     * display name, so pick your own label for it, and treat the set as open: the panel reports
     * whichever providers it observed, and `gmail`, `hotmail`, `yahoo`, `aol` and `comcast` are the
     * ones it returns most. Apple never appears, because the panel does not measure it, so a surface
     * offering an Apple row has no measurement behind it.
     * 
     * The panel's buckets are not the same as the ones the [mailbox-provider stats
     * breakdown](/docs/api/reference/get-email-stats-by-mailbox-provider) reports: Microsoft's
     * properties appear here as `hotmail` rather than `microsoft`, and Apple is absent, so the two
     * are not a joinable dimension.
     * 
     *
     * @var string|null
     */
    protected $mailboxProvider;
    /**
     * Share of the domain's mail this provider put in the inbox, as a fraction.
     *
     * @var float|null
     */
    protected $inboxRate;
    /**
     * Share of the domain's mail this provider put in spam, as a fraction.
     *
     * @var float|null
     */
    protected $spamRate;
    /**
     * A mailbox provider, as the email panel identifies it. A lowercase identifier rather than a
     * display name, so pick your own label for it, and treat the set as open: the panel reports
     * whichever providers it observed, and `gmail`, `hotmail`, `yahoo`, `aol` and `comcast` are the
     * ones it returns most. Apple never appears, because the panel does not measure it, so a surface
     * offering an Apple row has no measurement behind it.
     * 
     * The panel's buckets are not the same as the ones the [mailbox-provider stats
     * breakdown](/docs/api/reference/get-email-stats-by-mailbox-provider) reports: Microsoft's
     * properties appear here as `hotmail` rather than `microsoft`, and Apple is absent, so the two
     * are not a joinable dimension.
     * 
     *
     * @return string|null
     */
    public function getMailboxProvider(): ?string
    {
        return $this->mailboxProvider;
    }
    /**
    * A mailbox provider, as the email panel identifies it. A lowercase identifier rather than a
    display name, so pick your own label for it, and treat the set as open: the panel reports
    whichever providers it observed, and `gmail`, `hotmail`, `yahoo`, `aol` and `comcast` are the
    ones it returns most. Apple never appears, because the panel does not measure it, so a surface
    offering an Apple row has no measurement behind it.
    
    The panel's buckets are not the same as the ones the [mailbox-provider stats
    breakdown](/docs/api/reference/get-email-stats-by-mailbox-provider) reports: Microsoft's
    properties appear here as `hotmail` rather than `microsoft`, and Apple is absent, so the two
    are not a joinable dimension.
    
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
     * Share of the domain's mail this provider put in the inbox, as a fraction.
     *
     * @return float|null
     */
    public function getInboxRate(): ?float
    {
        return $this->inboxRate;
    }
    /**
     * Share of the domain's mail this provider put in the inbox, as a fraction.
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
     * Share of the domain's mail this provider put in spam, as a fraction.
     *
     * @return float|null
     */
    public function getSpamRate(): ?float
    {
        return $this->spamRate;
    }
    /**
     * Share of the domain's mail this provider put in spam, as a fraction.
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
