<?php

declare(strict_types=1);

namespace MessageBird\Resources;

use MessageBird\Bird;

/**
 * A domain's charged reads, reached as `$bird->email->competitive->explore->domains`.
 * It has no operations of its own; the generated children carry them.
 */
final class EmailCompetitiveExploreDomains extends Resource
{
    public readonly EmailCompetitiveExploreDomainsCampaigns $campaigns;
    public readonly EmailCompetitiveExploreDomainsMeasures $measures;

    public function __construct(Bird $client)
    {
        parent::__construct($client);
        $this->campaigns = new EmailCompetitiveExploreDomainsCampaigns($client);
        $this->measures = new EmailCompetitiveExploreDomainsMeasures($client);
    }
}
