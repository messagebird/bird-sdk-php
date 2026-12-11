<?php

namespace MessageBird\Wire\Model;

/**
 * Brands matching the search. Ranked by how well they match, best first, and capped at 8 results because this backs a type-ahead. The panel's own answer is often shorter than the cap, in which case the cap was never the reason the list is short.
 */
class EmailCompetitiveBrandSearchResults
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
     * Watchable matches returned for this query. A capped search or an unresolved sending domain can omit a brand; an empty result does not establish that the panel has never observed it.
     * 
     *
     * @var list<EmailCompetitiveBrandMatch>|null
     */
    protected $data;
    /**
     * Whether brands that send from the workspace's own domains were left out, or the query was one of those domains. Own sending is outside Competitive Insights; Inbox Insights covers the workspace's verified sending domains.
     *
     * @var bool|null
     */
    protected $ownResultsExcluded;
    /**
     * Watchable matches returned for this query. A capped search or an unresolved sending domain can omit a brand; an empty result does not establish that the panel has never observed it.
     * 
     *
     * @return list<EmailCompetitiveBrandMatch>|null
     */
    public function getData(): ?array
    {
        return $this->data;
    }
    /**
     * Watchable matches returned for this query. A capped search or an unresolved sending domain can omit a brand; an empty result does not establish that the panel has never observed it.
     *
     * @param list<EmailCompetitiveBrandMatch>|null $data
     *
     * @return self
     */
    public function setData(?array $data): self
    {
        $this->initialized['data'] = true;
        $this->data = $data;
        return $this;
    }
    /**
     * Whether brands that send from the workspace's own domains were left out, or the query was one of those domains. Own sending is outside Competitive Insights; Inbox Insights covers the workspace's verified sending domains.
     *
     * @return bool|null
     */
    public function getOwnResultsExcluded(): ?bool
    {
        return $this->ownResultsExcluded;
    }
    /**
     * Whether brands that send from the workspace's own domains were left out, or the query was one of those domains. Own sending is outside Competitive Insights; Inbox Insights covers the workspace's verified sending domains.
     *
     * @param bool|null $ownResultsExcluded
     *
     * @return self
     */
    public function setOwnResultsExcluded(?bool $ownResultsExcluded): self
    {
        $this->initialized['ownResultsExcluded'] = true;
        $this->ownResultsExcluded = $ownResultsExcluded;
        return $this;
    }
}
