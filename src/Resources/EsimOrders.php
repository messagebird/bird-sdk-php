<?php

declare(strict_types=1);

namespace MessageBird\Resources;

use MessageBird\Bird;

final class EsimOrders extends EsimOrdersBase
{
    public readonly EsimOrdersBatches $batches;

    public function __construct(Bird $client)
    {
        parent::__construct($client);
        $this->batches = new EsimOrdersBatches($client);
    }
}
