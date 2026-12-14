<?php

namespace MessageBird\Wire\Model;

/**
 * A company in the panel's catalog, which owns one or more brands.
 */
class EmailCompetitiveExploreCompanyRef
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
     * Identifier of a company in the panel's catalog. It is a string for the same reason a brand id is: the values are wide enough that a client storing every number as a floating point value would round them.
     * 
     *
     * @var string|null
     */
    protected $companyId;
    /**
     * The company's name.
     *
     * @var string|null
     */
    protected $name;
    /**
     * Identifier of a company in the panel's catalog. It is a string for the same reason a brand id is: the values are wide enough that a client storing every number as a floating point value would round them.
     * 
     *
     * @return string|null
     */
    public function getCompanyId(): ?string
    {
        return $this->companyId;
    }
    /**
     * Identifier of a company in the panel's catalog. It is a string for the same reason a brand id is: the values are wide enough that a client storing every number as a floating point value would round them.
     *
     * @param string|null $companyId
     *
     * @return self
     */
    public function setCompanyId(?string $companyId): self
    {
        $this->initialized['companyId'] = true;
        $this->companyId = $companyId;
        return $this;
    }
    /**
     * The company's name.
     *
     * @return string|null
     */
    public function getName(): ?string
    {
        return $this->name;
    }
    /**
     * The company's name.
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
