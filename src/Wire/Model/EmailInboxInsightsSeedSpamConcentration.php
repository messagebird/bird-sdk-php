<?php

namespace MessageBird\Wire\Model;

/**
 * Where the most seed messages landed in spam in one test, by count.
 */
class EmailInboxInsightsSeedSpamConcentration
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
     * Number of seed messages that landed in spam across all providers in this test.
     *
     * @var int|null
     */
    protected $totalSpamSeeds;
    /**
     * Number of spam placements at each provider in `top_providers`. Zero if no messages landed in spam.
     *
     * @var int|null
     */
    protected $topProviderSpamSeeds;
    /**
     * Providers with the most spam placements, sorted by identifier. Empty if no messages landed in spam.
     *
     * @var list<string>|null
     */
    protected $topProviders;
    /**
     * Number of seed messages that landed in spam across all providers in this test.
     *
     * @return int|null
     */
    public function getTotalSpamSeeds(): ?int
    {
        return $this->totalSpamSeeds;
    }
    /**
     * Number of seed messages that landed in spam across all providers in this test.
     *
     * @param int|null $totalSpamSeeds
     *
     * @return self
     */
    public function setTotalSpamSeeds(?int $totalSpamSeeds): self
    {
        $this->initialized['totalSpamSeeds'] = true;
        $this->totalSpamSeeds = $totalSpamSeeds;
        return $this;
    }
    /**
     * Number of spam placements at each provider in `top_providers`. Zero if no messages landed in spam.
     *
     * @return int|null
     */
    public function getTopProviderSpamSeeds(): ?int
    {
        return $this->topProviderSpamSeeds;
    }
    /**
     * Number of spam placements at each provider in `top_providers`. Zero if no messages landed in spam.
     *
     * @param int|null $topProviderSpamSeeds
     *
     * @return self
     */
    public function setTopProviderSpamSeeds(?int $topProviderSpamSeeds): self
    {
        $this->initialized['topProviderSpamSeeds'] = true;
        $this->topProviderSpamSeeds = $topProviderSpamSeeds;
        return $this;
    }
    /**
     * Providers with the most spam placements, sorted by identifier. Empty if no messages landed in spam.
     *
     * @return list<string>|null
     */
    public function getTopProviders(): ?array
    {
        return $this->topProviders;
    }
    /**
     * Providers with the most spam placements, sorted by identifier. Empty if no messages landed in spam.
     *
     * @param list<string>|null $topProviders
     *
     * @return self
     */
    public function setTopProviders(?array $topProviders): self
    {
        $this->initialized['topProviders'] = true;
        $this->topProviders = $topProviders;
        return $this;
    }
}
