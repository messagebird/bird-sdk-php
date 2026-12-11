<?php

namespace MessageBird\Wire\Model;

/**
 * A domain reported for the declared company or observed on a dedicated IP.
 */
class EmailCompetitiveExcludedDomain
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
     * The domain reported by the panel.
     *
     * @var string|null
     */
    protected $domain;
    /**
     * Why the domain is listed. `declared_company` is a sending
     * domain of a brand of the declared company. `dedicated_ip` is a domain the
     * panel saw sending from one of the workspace's dedicated IPs.
     * 
     *
     * @var string|null
     */
    protected $source;
    /**
     * The domain reported by the panel.
     *
     * @return string|null
     */
    public function getDomain(): ?string
    {
        return $this->domain;
    }
    /**
     * The domain reported by the panel.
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
     * Why the domain is listed. `declared_company` is a sending
     * domain of a brand of the declared company. `dedicated_ip` is a domain the
     * panel saw sending from one of the workspace's dedicated IPs.
     * 
     *
     * @return string|null
     */
    public function getSource(): ?string
    {
        return $this->source;
    }
    /**
    * Why the domain is listed. `declared_company` is a sending
    domain of a brand of the declared company. `dedicated_ip` is a domain the
    panel saw sending from one of the workspace's dedicated IPs.
    
    *
    * @param string|null $source
    *
    * @return self
    */
    public function setSource(?string $source): self
    {
        $this->initialized['source'] = true;
        $this->source = $source;
        return $this;
    }
}
