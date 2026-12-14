<?php

namespace MessageBird\Wire\Model;

/**
 * An industry in the panel's catalog.
 */
class EmailCompetitiveExploreIndustryRef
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
     * Identifier of an industry in the panel's catalog. It is a string for the same reason a brand id is: the values are wide enough that a client storing every number as a floating point value would round them.
     * 
     *
     * @var string|null
     */
    protected $industryId;
    /**
     * The industry's name.
     *
     * @var string|null
     */
    protected $name;
    /**
     * Identifier of an industry in the panel's catalog. It is a string for the same reason a brand id is: the values are wide enough that a client storing every number as a floating point value would round them.
     * 
     *
     * @return string|null
     */
    public function getIndustryId(): ?string
    {
        return $this->industryId;
    }
    /**
     * Identifier of an industry in the panel's catalog. It is a string for the same reason a brand id is: the values are wide enough that a client storing every number as a floating point value would round them.
     *
     * @param string|null $industryId
     *
     * @return self
     */
    public function setIndustryId(?string $industryId): self
    {
        $this->initialized['industryId'] = true;
        $this->industryId = $industryId;
        return $this;
    }
    /**
     * The industry's name.
     *
     * @return string|null
     */
    public function getName(): ?string
    {
        return $this->name;
    }
    /**
     * The industry's name.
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
}
