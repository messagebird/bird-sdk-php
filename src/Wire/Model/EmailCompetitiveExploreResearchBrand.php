<?php

namespace MessageBird\Wire\Model;

/**
 * The panel brand a researched domain belongs to, with the brand's volume and email service providers. Every figure is the whole brand's.
 */
class EmailCompetitiveExploreResearchBrand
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
     * Identifier of the brand in the panel's catalog, used to add it to the watchlist. It is a string for the same reason a campaign id is: the values are wide enough that a client storing every number as a floating point value would round them, and a rounded identifier matches no brand at all.
     * 
     *
     * @var string|null
     */
    protected $brandId;
    /**
     * The brand's name.
     *
     * @var string|null
     */
    protected $name;
    /**
     * The brand's average daily projected email volume over the last 30 days: an average, not a total, and not comparable with the volume Measure reports. Every domain of one brand repeats the same figure, so never add rows together. It covers the whole brand, which can include the workspace's own sending when it shares the brand.
     * 
     *
     * @var int|null
     */
    protected $projectedVolumeAverage;
    /**
     * The email service providers the panel has detected for the brand. Often empty even for a brand that sends through one, so an empty list does not mean none.
     * 
     *
     * @var list<EmailCompetitiveExploreEspRef>|null
     */
    protected $esps;
    /**
     * Identifier of the brand in the panel's catalog, used to add it to the watchlist. It is a string for the same reason a campaign id is: the values are wide enough that a client storing every number as a floating point value would round them, and a rounded identifier matches no brand at all.
     * 
     *
     * @return string|null
     */
    public function getBrandId(): ?string
    {
        return $this->brandId;
    }
    /**
     * Identifier of the brand in the panel's catalog, used to add it to the watchlist. It is a string for the same reason a campaign id is: the values are wide enough that a client storing every number as a floating point value would round them, and a rounded identifier matches no brand at all.
     *
     * @param string|null $brandId
     *
     * @return self
     */
    public function setBrandId(?string $brandId): self
    {
        $this->initialized['brandId'] = true;
        $this->brandId = $brandId;
        return $this;
    }
    /**
     * The brand's name.
     *
     * @return string|null
     */
    public function getName(): ?string
    {
        return $this->name;
    }
    /**
     * The brand's name.
     *
     * @param string|null $name
     *
     * @return self
     */
    public function setName(?string $name): self
    {
        $this->initialized['name'] = true;
        $this->name = $name;
        return $this;
    }
    /**
     * The brand's average daily projected email volume over the last 30 days: an average, not a total, and not comparable with the volume Measure reports. Every domain of one brand repeats the same figure, so never add rows together. It covers the whole brand, which can include the workspace's own sending when it shares the brand.
     * 
     *
     * @return int|null
     */
    public function getProjectedVolumeAverage(): ?int
    {
        return $this->projectedVolumeAverage;
    }
    /**
     * The brand's average daily projected email volume over the last 30 days: an average, not a total, and not comparable with the volume Measure reports. Every domain of one brand repeats the same figure, so never add rows together. It covers the whole brand, which can include the workspace's own sending when it shares the brand.
     *
     * @param int|null $projectedVolumeAverage
     *
     * @return self
     */
    public function setProjectedVolumeAverage(?int $projectedVolumeAverage): self
    {
        $this->initialized['projectedVolumeAverage'] = true;
        $this->projectedVolumeAverage = $projectedVolumeAverage;
        return $this;
    }
    /**
     * The email service providers the panel has detected for the brand. Often empty even for a brand that sends through one, so an empty list does not mean none.
     * 
     *
     * @return list<EmailCompetitiveExploreEspRef>|null
     */
    public function getEsps(): ?array
    {
        return $this->esps;
    }
    /**
     * The email service providers the panel has detected for the brand. Often empty even for a brand that sends through one, so an empty list does not mean none.
     *
     * @param list<EmailCompetitiveExploreEspRef>|null $esps
     *
     * @return self
     */
    public function setEsps(?array $esps): self
    {
        $this->initialized['esps'] = true;
        $this->esps = $esps;
        return $this;
    }
}
