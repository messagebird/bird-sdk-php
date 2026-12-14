<?php

namespace MessageBird\Wire\Model;

/**
 * An email service provider in the panel's catalog.
 */
class EmailCompetitiveExploreEspRef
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
     * Identifier of an email service provider in the panel's catalog. It is a string for the same reason a brand id is: the values are wide enough that a client storing every number as a floating point value would round them.
     * 
     *
     * @var string|null
     */
    protected $espId;
    /**
     * The email service provider's name.
     *
     * @var string|null
     */
    protected $name;
    /**
     * Identifier of an email service provider in the panel's catalog. It is a string for the same reason a brand id is: the values are wide enough that a client storing every number as a floating point value would round them.
     * 
     *
     * @return string|null
     */
    public function getEspId(): ?string
    {
        return $this->espId;
    }
    /**
     * Identifier of an email service provider in the panel's catalog. It is a string for the same reason a brand id is: the values are wide enough that a client storing every number as a floating point value would round them.
     *
     * @param string|null $espId
     *
     * @return self
     */
    public function setEspId(?string $espId): self
    {
        $this->initialized['espId'] = true;
        $this->espId = $espId;
        return $this;
    }
    /**
     * The email service provider's name.
     *
     * @return string|null
     */
    public function getName(): ?string
    {
        return $this->name;
    }
    /**
     * The email service provider's name.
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
