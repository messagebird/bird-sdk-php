<?php

namespace MessageBird\Wire\Model;

/**
 * One researched domain.
 */
class EmailCompetitiveExploreResearchRow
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
     * The domain, lowercased and without a trailing dot.
     *
     * @var string|null
     */
    protected $domain;
    /**
     * Whether the panel knows the domain. A domain it does not know has no brands and is still part of the charged answer.
     * 
     *
     * @var bool|null
     */
    protected $inPanel;
    /**
     * The brands the panel files the domain under, usually one.
     *
     * @var list<EmailCompetitiveExploreResearchBrand>|null
     */
    protected $brands;
    /**
     * The domain, lowercased and without a trailing dot.
     *
     * @return string|null
     */
    public function getDomain(): ?string
    {
        return $this->domain;
    }
    /**
     * The domain, lowercased and without a trailing dot.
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
     * Whether the panel knows the domain. A domain it does not know has no brands and is still part of the charged answer.
     * 
     *
     * @return bool|null
     */
    public function getInPanel(): ?bool
    {
        return $this->inPanel;
    }
    /**
     * Whether the panel knows the domain. A domain it does not know has no brands and is still part of the charged answer.
     *
     * @param bool|null $inPanel
     *
     * @return self
     */
    public function setInPanel(?bool $inPanel): self
    {
        $this->initialized['inPanel'] = true;
        $this->inPanel = $inPanel;
        return $this;
    }
    /**
     * The brands the panel files the domain under, usually one.
     *
     * @return list<EmailCompetitiveExploreResearchBrand>|null
     */
    public function getBrands(): ?array
    {
        return $this->brands;
    }
    /**
     * The brands the panel files the domain under, usually one.
     *
     * @param list<EmailCompetitiveExploreResearchBrand>|null $brands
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
