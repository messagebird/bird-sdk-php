<?php

namespace MessageBird\Wire\Model;

class EmailCompetitiveExploreResearchRequest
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
     * The domains to research, at most 100. Case, order and a trailing dot are ignored, and a domain named twice is researched once. The whole list is charged as one unit.
     * 
     *
     * @var list<string>|null
     */
    protected $domains;
    /**
     * Whether to read the panel again rather than return the answer this workspace got for the same request in the last 24 hours. A returned answer is free; a fresh one is charged again, including in the dashboard.
     * 
     *
     * @var bool|null
     */
    protected $refresh = false;
    /**
     * The domains to research, at most 100. Case, order and a trailing dot are ignored, and a domain named twice is researched once. The whole list is charged as one unit.
     * 
     *
     * @return list<string>|null
     */
    public function getDomains(): ?array
    {
        return $this->domains;
    }
    /**
     * The domains to research, at most 100. Case, order and a trailing dot are ignored, and a domain named twice is researched once. The whole list is charged as one unit.
     *
     * @param list<string>|null $domains
     *
     * @return self
     */
    public function setDomains(?array $domains): self
    {
        $this->initialized['domains'] = true;
        $this->domains = $domains;
        return $this;
    }
    /**
     * Whether to read the panel again rather than return the answer this workspace got for the same request in the last 24 hours. A returned answer is free; a fresh one is charged again, including in the dashboard.
     * 
     *
     * @return bool|null
     */
    public function getRefresh(): ?bool
    {
        return $this->refresh;
    }
    /**
     * Whether to read the panel again rather than return the answer this workspace got for the same request in the last 24 hours. A returned answer is free; a fresh one is charged again, including in the dashboard.
     *
     * @param bool|null $refresh
     *
     * @return self
     */
    public function setRefresh(?bool $refresh): self
    {
        $this->initialized['refresh'] = true;
        $this->refresh = $refresh;
        return $this;
    }
}
