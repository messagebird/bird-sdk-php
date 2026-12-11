<?php

namespace MessageBird\Wire\Model;

/**
 * Seed addresses available at one mailbox provider for the selected options.
 */
class EmailInboxInsightsSeedProviderCoverage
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
     * @var string|null
     */
    protected $mailboxProvider;
    /**
     * Addresses at this provider matching all selected options.
     *
     * @var int|null
     */
    protected $seedCount;
    /**
     * @return string|null
     */
    public function getMailboxProvider(): ?string
    {
        return $this->mailboxProvider;
    }
    /**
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
     * Addresses at this provider matching all selected options.
     *
     * @return int|null
     */
    public function getSeedCount(): ?int
    {
        return $this->seedCount;
    }
    /**
     * Addresses at this provider matching all selected options.
     *
     * @param int|null $seedCount
     *
     * @return self
     */
    public function setSeedCount(?int $seedCount): self
    {
        $this->initialized['seedCount'] = true;
        $this->seedCount = $seedCount;
        return $this;
    }
}
