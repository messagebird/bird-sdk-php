<?php

declare(strict_types=1);

namespace MessageBird\Resources;

use MessageBird\Bird;

final class EmailCompetitiveExplore extends EmailCompetitiveExploreBase
{
    public readonly EmailCompetitiveExploreBrands $brands;
    public readonly EmailCompetitiveExploreCampaigns $campaigns;
    public readonly EmailCompetitiveExploreCompanies $companies;
    public readonly EmailCompetitiveExploreDomains $domains;
    public readonly EmailCompetitiveExploreIndustries $industries;
    public readonly EmailCompetitiveExploreIps $ips;
    public readonly EmailCompetitiveExploreIpRanges $ipRanges;

    public function __construct(Bird $client)
    {
        parent::__construct($client);
        $this->brands = new EmailCompetitiveExploreBrands($client);
        $this->campaigns = new EmailCompetitiveExploreCampaigns($client);
        $this->companies = new EmailCompetitiveExploreCompanies($client);
        $this->domains = new EmailCompetitiveExploreDomains($client);
        $this->industries = new EmailCompetitiveExploreIndustries($client);
        $this->ips = new EmailCompetitiveExploreIps($client);
        $this->ipRanges = new EmailCompetitiveExploreIpRanges($client);
    }
}
