<?php

namespace MessageBird\Wire\Model;

/**
 * A brand in the panel's catalog and the domains it sends from.
 */
class EmailCompetitiveExploreBrand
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
     * Identifier of the brand in the panel's catalog, used to add it to the watchlist. It is a string for the same reason a campaign id is: the values are wide enough that a client storing every number as a floating point value would round them, and a rounded identifier matches no brand at all.
     * 
     *
     * @var string|null
     */
    protected $brandId;
    /**
     * The domains the brand sends from, at most 100, ordered by the panel's rank (observed volume), not by `projected_volume`, so the figures need not descend. If `own_results_excluded` is true, creating a new watchlist entry is refused (`E24006`). Otherwise the first domain is the one a new entry would track. Existing entries keep their stored tracked domains; resuming an entry checks those domains for ownership.
     * 
     *
     * @var list<EmailCompetitiveExploreBrandDomain>|null
     */
    protected $domains;
    /**
     * Whether eligible domains were omitted because of the 100-domain limit. Own-domain filtering is reported separately in `own_results_excluded`.
     *
     * @var bool|null
     */
    protected $truncated;
    /**
     * Whether domains that are the workspace's own were left out. Own sending is outside Competitive Insights; Inbox Insights covers the workspace's verified sending domains.
     *
     * @var bool|null
     */
    protected $ownResultsExcluded;
    /**
     * Identifier of the brand in the panel's catalog, used to add it to the watchlist. It is a string for the same reason a campaign id is: the values are wide enough that a client storing every number as a floating point value would round them, and a rounded identifier matches no brand at all.
     * 
     *
     * @return string|null
     */
    public function getBrandId(): ?string
    {
        return $this->brandId;
    }
    /**
     * Identifier of the brand in the panel's catalog, used to add it to the watchlist. It is a string for the same reason a campaign id is: the values are wide enough that a client storing every number as a floating point value would round them, and a rounded identifier matches no brand at all.
     *
     * @param string|null $brandId
     *
     * @return self
     */
    public function setBrandId(?string $brandId): self
    {
        $this->initialized['brandId'] = true;
        $this->brandId = $brandId;
        return $this;
    }
    /**
     * The domains the brand sends from, at most 100, ordered by the panel's rank (observed volume), not by `projected_volume`, so the figures need not descend. If `own_results_excluded` is true, creating a new watchlist entry is refused (`E24006`). Otherwise the first domain is the one a new entry would track. Existing entries keep their stored tracked domains; resuming an entry checks those domains for ownership.
     * 
     *
     * @return list<EmailCompetitiveExploreBrandDomain>|null
     */
    public function getDomains(): ?array
    {
        return $this->domains;
    }
    /**
     * The domains the brand sends from, at most 100, ordered by the panel's rank (observed volume), not by `projected_volume`, so the figures need not descend. If `own_results_excluded` is true, creating a new watchlist entry is refused (`E24006`). Otherwise the first domain is the one a new entry would track. Existing entries keep their stored tracked domains; resuming an entry checks those domains for ownership.
     *
     * @param list<EmailCompetitiveExploreBrandDomain>|null $domains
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
     * Whether eligible domains were omitted because of the 100-domain limit. Own-domain filtering is reported separately in `own_results_excluded`.
     *
     * @return bool|null
     */
    public function getTruncated(): ?bool
    {
        return $this->truncated;
    }
    /**
     * Whether eligible domains were omitted because of the 100-domain limit. Own-domain filtering is reported separately in `own_results_excluded`.
     *
     * @param bool|null $truncated
     *
     * @return self
     */
    public function setTruncated(?bool $truncated): self
    {
        $this->initialized['truncated'] = true;
        $this->truncated = $truncated;
        return $this;
    }
    /**
     * Whether domains that are the workspace's own were left out. Own sending is outside Competitive Insights; Inbox Insights covers the workspace's verified sending domains.
     *
     * @return bool|null
     */
    public function getOwnResultsExcluded(): ?bool
    {
        return $this->ownResultsExcluded;
    }
    /**
     * Whether domains that are the workspace's own were left out. Own sending is outside Competitive Insights; Inbox Insights covers the workspace's verified sending domains.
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
