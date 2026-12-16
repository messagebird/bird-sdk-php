<?php

declare(strict_types=1);

namespace MessageBird\Resources;

use MessageBird\Bird;

final class VerifyFlashCalls extends VerifyFlashCallsBase
{
    public readonly VerifyFlashCallsSettings $settings;

    public function __construct(Bird $client)
    {
        parent::__construct($client);
        $this->settings = new VerifyFlashCallsSettings($client);
    }
}
