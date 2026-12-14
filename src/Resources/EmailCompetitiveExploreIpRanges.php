<?php

declare(strict_types=1);

namespace MessageBird\Resources;

use MessageBird\Bird;

/**
 * An IPv4 range's charged reads, reached as `$bird->email->competitive->explore->ipRanges`.
 * It has no operations of its own; the generated children carry them.
 */
final class EmailCompetitiveExploreIpRanges extends Resource
{
    public readonly EmailCompetitiveExploreIpRangesTotal $total;
    public readonly EmailCompetitiveExploreIpRangesIps $ips;

    public function __construct(Bird $client)
    {
        parent::__construct($client);
        $this->total = new EmailCompetitiveExploreIpRangesTotal($client);
        $this->ips = new EmailCompetitiveExploreIpRangesIps($client);
    }
}
