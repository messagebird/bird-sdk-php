<?php

namespace MessageBird\Wire\Model;

/**
 * The panel company the workspace has declared itself to be, and the domains reported for that company or observed on its dedicated IPs. Its verified sending domains count as its own too and are listed with its domains.
 */
class EmailCompetitiveDeclaration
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
     * What the workspace has declared about itself. `undeclared` means nothing is
     * declared yet. `in_panel` names the panel company the workspace is, whose
     * brands' sending domains then count as the workspace's own. `not_in_panel`
     * declares that the panel does not list the workspace's company.
     * 
     *
     * @var string|null
     */
    protected $status;
    /**
     * The declared company, or `null` unless `status` is `in_panel`.
     *
     * @var string|null
     */
    protected $companyId;
    /**
     * The declared company's name in the panel, or `null` unless `status` is `in_panel`.
     *
     * @var string|null
     */
    protected $companyName;
    /**
     * The verified sending domain the company was found through, or `null` unless `status` is `in_panel`.
     *
     * @var string|null
     */
    protected $anchorDomain;
    /**
     * When the declaration was made, or `null` while `undeclared`.
     *
     * @var \DateTime|null
     */
    protected $declaredAt;
    /**
     * When the declared company's domains were last applied, or `null` unless `status` is `in_panel`.
     *
     * @var \DateTime|null
     */
    protected $refreshedAt;
    /**
     * Why the daily refresh kept the declared company's domains instead of updating them, or `null` when the last refresh updated them or none has run. Declare again to resolve it.
     *
     * @var string|null
     */
    protected $refreshIssue;
    /**
     * Domains reported for the declared company or observed on dedicated IPs. Public and private suffixes, such as `co.uk` and `myshopify.com`, are listed but ignored when matching own domains. Other entries and their subdomains count as the workspace's own, so brands sending from them cannot be watched.
     *
     * @var list<EmailCompetitiveExcludedDomain>|null
     */
    protected $excludedDomains;
    /**
     * The declared company's brands as the panel listed them when the declaration was saved. Returned only by the update.
     *
     * @var list<EmailCompetitiveCompanyBrand>|null
     */
    protected $brands;
    /**
     * What the workspace has declared about itself. `undeclared` means nothing is
     * declared yet. `in_panel` names the panel company the workspace is, whose
     * brands' sending domains then count as the workspace's own. `not_in_panel`
     * declares that the panel does not list the workspace's company.
     * 
     *
     * @return string|null
     */
    public function getStatus(): ?string
    {
        return $this->status;
    }
    /**
    * What the workspace has declared about itself. `undeclared` means nothing is
    declared yet. `in_panel` names the panel company the workspace is, whose
    brands' sending domains then count as the workspace's own. `not_in_panel`
    declares that the panel does not list the workspace's company.
    
    *
    * @param string|null $status
    *
    * @return self
    */
    public function setStatus(?string $status): self
    {
        $this->initialized['status'] = true;
        $this->status = $status;
        return $this;
    }
    /**
     * The declared company, or `null` unless `status` is `in_panel`.
     *
     * @return string|null
     */
    public function getCompanyId(): ?string
    {
        return $this->companyId;
    }
    /**
     * The declared company, or `null` unless `status` is `in_panel`.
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
     * The declared company's name in the panel, or `null` unless `status` is `in_panel`.
     *
     * @return string|null
     */
    public function getCompanyName(): ?string
    {
        return $this->companyName;
    }
    /**
     * The declared company's name in the panel, or `null` unless `status` is `in_panel`.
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
     * The verified sending domain the company was found through, or `null` unless `status` is `in_panel`.
     *
     * @return string|null
     */
    public function getAnchorDomain(): ?string
    {
        return $this->anchorDomain;
    }
    /**
     * The verified sending domain the company was found through, or `null` unless `status` is `in_panel`.
     *
     * @param string|null $anchorDomain
     *
     * @return self
     */
    public function setAnchorDomain(?string $anchorDomain): self
    {
        $this->initialized['anchorDomain'] = true;
        $this->anchorDomain = $anchorDomain;
        return $this;
    }
    /**
     * When the declaration was made, or `null` while `undeclared`.
     *
     * @return \DateTime|null
     */
    public function getDeclaredAt(): ?\DateTime
    {
        return $this->declaredAt;
    }
    /**
     * When the declaration was made, or `null` while `undeclared`.
     *
     * @param \DateTime|null $declaredAt
     *
     * @return self
     */
    public function setDeclaredAt(?\DateTime $declaredAt): self
    {
        $this->initialized['declaredAt'] = true;
        $this->declaredAt = $declaredAt;
        return $this;
    }
    /**
     * When the declared company's domains were last applied, or `null` unless `status` is `in_panel`.
     *
     * @return \DateTime|null
     */
    public function getRefreshedAt(): ?\DateTime
    {
        return $this->refreshedAt;
    }
    /**
     * When the declared company's domains were last applied, or `null` unless `status` is `in_panel`.
     *
     * @param \DateTime|null $refreshedAt
     *
     * @return self
     */
    public function setRefreshedAt(?\DateTime $refreshedAt): self
    {
        $this->initialized['refreshedAt'] = true;
        $this->refreshedAt = $refreshedAt;
        return $this;
    }
    /**
     * Why the daily refresh kept the declared company's domains instead of updating them, or `null` when the last refresh updated them or none has run. Declare again to resolve it.
     *
     * @return string|null
     */
    public function getRefreshIssue(): ?string
    {
        return $this->refreshIssue;
    }
    /**
     * Why the daily refresh kept the declared company's domains instead of updating them, or `null` when the last refresh updated them or none has run. Declare again to resolve it.
     *
     * @param string|null $refreshIssue
     *
     * @return self
     */
    public function setRefreshIssue(?string $refreshIssue): self
    {
        $this->initialized['refreshIssue'] = true;
        $this->refreshIssue = $refreshIssue;
        return $this;
    }
    /**
     * Domains reported for the declared company or observed on dedicated IPs. Public and private suffixes, such as `co.uk` and `myshopify.com`, are listed but ignored when matching own domains. Other entries and their subdomains count as the workspace's own, so brands sending from them cannot be watched.
     *
     * @return list<EmailCompetitiveExcludedDomain>|null
     */
    public function getExcludedDomains(): ?array
    {
        return $this->excludedDomains;
    }
    /**
     * Domains reported for the declared company or observed on dedicated IPs. Public and private suffixes, such as `co.uk` and `myshopify.com`, are listed but ignored when matching own domains. Other entries and their subdomains count as the workspace's own, so brands sending from them cannot be watched.
     *
     * @param list<EmailCompetitiveExcludedDomain>|null $excludedDomains
     *
     * @return self
     */
    public function setExcludedDomains(?array $excludedDomains): self
    {
        $this->initialized['excludedDomains'] = true;
        $this->excludedDomains = $excludedDomains;
        return $this;
    }
    /**
     * The declared company's brands as the panel listed them when the declaration was saved. Returned only by the update.
     *
     * @return list<EmailCompetitiveCompanyBrand>|null
     */
    public function getBrands(): ?array
    {
        return $this->brands;
    }
    /**
     * The declared company's brands as the panel listed them when the declaration was saved. Returned only by the update.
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
