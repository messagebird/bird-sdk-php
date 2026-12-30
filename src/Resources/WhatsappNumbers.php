<?php

declare(strict_types=1);

namespace MessageBird\Resources;

use MessageBird\Bird;

/**
 * The WhatsApp numbers this workspace can send from. The number operations
 * are generated on WhatsappNumbersBase; this parent adds the nested resources:
 * `$bird->whatsapp->numbers->profile`, the business profile WhatsApp shows to
 * people a number messages, and `$bird->whatsapp->numbers->calling`, whether
 * and when people can call a number.
 */
final class WhatsappNumbers extends WhatsappNumbersBase
{
    public readonly WhatsappNumbersProfile $profile;

    public readonly WhatsappNumbersCalling $calling;

    public function __construct(Bird $client)
    {
        parent::__construct($client);
        $this->profile = new WhatsappNumbersProfile($client);
        $this->calling = new WhatsappNumbersCalling($client);
    }
}
