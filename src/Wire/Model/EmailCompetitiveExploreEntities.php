<?php

namespace MessageBird\Wire\Model;

/**
 * The brands, companies, email service providers and industries whose names match the search, best match first, with at most 100 of each.
 */
class EmailCompetitiveExploreEntities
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
     * Matching brands. Look one up to see the domains it sends from.
     *
     * @var list<EmailCompetitiveExploreBrandRef>|null
     */
    protected $brands;
    /**
     * Matching companies. Look one up to see its brands.
     *
     * @var list<EmailCompetitiveExploreCompanyRef>|null
     */
    protected $companies;
    /**
     * Matching email service providers.
     *
     * @var list<EmailCompetitiveExploreEspRef>|null
     */
    protected $esps;
    /**
     * Matching industries. Look one up to see its brands.
     *
     * @var list<EmailCompetitiveExploreIndustryRef>|null
     */
    protected $industries;
    /**
     * Matching brands. Look one up to see the domains it sends from.
     *
     * @return list<EmailCompetitiveExploreBrandRef>|null
     */
    public function getBrands(): ?array
    {
        return $this->brands;
    }
    /**
     * Matching brands. Look one up to see the domains it sends from.
     *
     * @param list<EmailCompetitiveExploreBrandRef>|null $brands
     *
     * @return self
     */
    public function setBrands(?array $brands): self
    {
        $this->initialized['brands'] = true;
        $this->brands = $brands;
        return $this;
    }
    /**
     * Matching companies. Look one up to see its brands.
     *
     * @return list<EmailCompetitiveExploreCompanyRef>|null
     */
    public function getCompanies(): ?array
    {
        return $this->companies;
    }
    /**
     * Matching companies. Look one up to see its brands.
     *
     * @param list<EmailCompetitiveExploreCompanyRef>|null $companies
     *
     * @return self
     */
    public function setCompanies(?array $companies): self
    {
        $this->initialized['companies'] = true;
        $this->companies = $companies;
        return $this;
    }
    /**
     * Matching email service providers.
     *
     * @return list<EmailCompetitiveExploreEspRef>|null
     */
    public function getEsps(): ?array
    {
        return $this->esps;
    }
    /**
     * Matching email service providers.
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
    /**
     * Matching industries. Look one up to see its brands.
     *
     * @return list<EmailCompetitiveExploreIndustryRef>|null
     */
    public function getIndustries(): ?array
    {
        return $this->industries;
    }
    /**
     * Matching industries. Look one up to see its brands.
     *
     * @param list<EmailCompetitiveExploreIndustryRef>|null $industries
     *
     * @return self
     */
    public function setIndustries(?array $industries): self
    {
        $this->initialized['industries'] = true;
        $this->industries = $industries;
        return $this;
    }
}
