<?php

namespace MessageBird\Wire\Model;

/**
 * A panel company that sends from one or more of the workspace's verified sending domains.
 */
class EmailCompetitiveDeclarationSuggestion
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
     * The company's name in the panel.
     *
     * @var string|null
     */
    protected $companyName;
    /**
     * The workspace's verified sending domains the panel ties to this company. Declare the company with any one of them as `anchor_domain`.
     *
     * @var list<string>|null
     */
    protected $anchorDomains;
    /**
     * The company's brands and the domains each sends from.
     *
     * @var list<EmailCompetitiveCompanyBrand>|null
     */
    protected $brands;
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
     * The company's name in the panel.
     *
     * @return string|null
     */
    public function getCompanyName(): ?string
    {
        return $this->companyName;
    }
    /**
     * The company's name in the panel.
     *
     * @param string|null $companyName
     *
     * @return self
     */
    public function setCompanyName(?string $companyName): self
    {
        $this->initialized['companyName'] = true;
        $this->companyName = $companyName;
        return $this;
    }
    /**
     * The workspace's verified sending domains the panel ties to this company. Declare the company with any one of them as `anchor_domain`.
     *
     * @return list<string>|null
     */
    public function getAnchorDomains(): ?array
    {
        return $this->anchorDomains;
    }
    /**
     * The workspace's verified sending domains the panel ties to this company. Declare the company with any one of them as `anchor_domain`.
     *
     * @param list<string>|null $anchorDomains
     *
     * @return self
     */
    public function setAnchorDomains(?array $anchorDomains): self
    {
        $this->initialized['anchorDomains'] = true;
        $this->anchorDomains = $anchorDomains;
        return $this;
    }
    /**
     * The company's brands and the domains each sends from.
     *
     * @return list<EmailCompetitiveCompanyBrand>|null
     */
    public function getBrands(): ?array
    {
        return $this->brands;
    }
    /**
     * The company's brands and the domains each sends from.
     *
     * @param list<EmailCompetitiveCompanyBrand>|null $brands
     *
     * @return self
     */
    public function setBrands(?array $brands): self
    {
        $this->initialized['brands'] = true;
        $this->brands = $brands;
        return $this;
    }
}
