<?php

namespace MessageBird\Wire\Model;

/**
 * The workspace's declaration. Declare `in_panel` with a `company_id` and the verified sending domain it was found through, as a suggestion returns them, or `not_in_panel` with neither.
 */
class EmailCompetitiveDeclarationUpdate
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
     * `in_panel` declares the panel company found through one of the workspace's
     * verified sending domains, and needs `company_id` and `anchor_domain`.
     * `not_in_panel` declares that the panel does not list the workspace's company,
     * and takes neither.
     * 
     *
     * @var string|null
     */
    protected $status;
    /**
     * The panel company to declare. Required for `in_panel`.
     *
     * @var string|null
     */
    protected $companyId;
    /**
     * One of the workspace's verified sending domains that the company sends from. Required for `in_panel`.
     *
     * @var string|null
     */
    protected $anchorDomain;
    /**
     * `in_panel` declares the panel company found through one of the workspace's
     * verified sending domains, and needs `company_id` and `anchor_domain`.
     * `not_in_panel` declares that the panel does not list the workspace's company,
     * and takes neither.
     * 
     *
     * @return string|null
     */
    public function getStatus(): ?string
    {
        return $this->status;
    }
    /**
    * `in_panel` declares the panel company found through one of the workspace's
    verified sending domains, and needs `company_id` and `anchor_domain`.
    `not_in_panel` declares that the panel does not list the workspace's company,
    and takes neither.
    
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
     * The panel company to declare. Required for `in_panel`.
     *
     * @return string|null
     */
    public function getCompanyId(): ?string
    {
        return $this->companyId;
    }
    /**
     * The panel company to declare. Required for `in_panel`.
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
     * One of the workspace's verified sending domains that the company sends from. Required for `in_panel`.
     *
     * @return string|null
     */
    public function getAnchorDomain(): ?string
    {
        return $this->anchorDomain;
    }
    /**
     * One of the workspace's verified sending domains that the company sends from. Required for `in_panel`.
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
}
