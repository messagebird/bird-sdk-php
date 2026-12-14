<?php

declare(strict_types=1);

namespace MessageBird\Resources;

use MessageBird\Bird;

/**
 * A panel company's sub-resources, reached as `$bird->email->competitive->explore->companies`.
 * It has no operations of its own; the generated children carry them.
 */
final class EmailCompetitiveExploreCompanies extends Resource
{
    public readonly EmailCompetitiveExploreCompaniesBrands $brands;

    public function __construct(Bird $client)
    {
        parent::__construct($client);
        $this->brands = new EmailCompetitiveExploreCompaniesBrands($client);
    }
}
