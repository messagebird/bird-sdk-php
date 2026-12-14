<?php

declare(strict_types=1);

namespace MessageBird\Resources;

use MessageBird\Bird;

/**
 * A panel industry's sub-resources, reached as `$bird->email->competitive->explore->industries`.
 * It has no operations of its own; the generated children carry them.
 */
final class EmailCompetitiveExploreIndustries extends Resource
{
    public readonly EmailCompetitiveExploreIndustriesBrands $brands;

    public function __construct(Bird $client)
    {
        parent::__construct($client);
        $this->brands = new EmailCompetitiveExploreIndustriesBrands($client);
    }
}
