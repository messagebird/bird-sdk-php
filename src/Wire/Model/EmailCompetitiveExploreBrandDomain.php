<?php

namespace MessageBird\Wire\Model;

/**
 * One domain a brand sends from.
 */
class EmailCompetitiveExploreBrandDomain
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
     * The sending domain.
     *
     * @var string|null
     */
    protected $domain;
    /**
     * Estimated messages sent from this domain over the panel's trailing 30 days, scaled from the panel's sample to the whole market. The list is not ordered by this figure.
     * 
     *
     * @var int|null
     */
    protected $projectedVolume;
    /**
     * The sending domain.
     *
     * @return string|null
     */
    public function getDomain(): ?string
    {
        return $this->domain;
    }
    /**
     * The sending domain.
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
     * Estimated messages sent from this domain over the panel's trailing 30 days, scaled from the panel's sample to the whole market. The list is not ordered by this figure.
     * 
     *
     * @return int|null
     */
    public function getProjectedVolume(): ?int
    {
        return $this->projectedVolume;
    }
    /**
     * Estimated messages sent from this domain over the panel's trailing 30 days, scaled from the panel's sample to the whole market. The list is not ordered by this figure.
     *
     * @param int|null $projectedVolume
     *
     * @return self
     */
    public function setProjectedVolume(?int $projectedVolume): self
    {
        $this->initialized['projectedVolume'] = true;
        $this->projectedVolume = $projectedVolume;
        return $this;
    }
}
