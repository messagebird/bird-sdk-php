<?php

declare(strict_types=1);

namespace MessageBird\Resources;

use MessageBird\Bird;

final class EmailCompetitive extends EmailCompetitiveBase
{
    public readonly EmailCompetitiveBrands $brands;
    public readonly EmailCompetitiveDeclarationResource $declaration;
    public readonly EmailCompetitiveExplore $explore;
    public readonly EmailCompetitiveWatchlistResource $watchlist;

    public function __construct(Bird $client)
    {
        parent::__construct($client);
        $this->brands = new EmailCompetitiveBrands($client);
        $this->declaration = new EmailCompetitiveDeclarationResource($client);
        $this->explore = new EmailCompetitiveExplore($client);
        $this->watchlist = new EmailCompetitiveWatchlistResource($client);
    }
}
