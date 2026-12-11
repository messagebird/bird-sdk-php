<?php

declare(strict_types=1);

namespace MessageBird\Resources;

use MessageBird\Bird;

/**
 * Direct-callback settings namespace. Reached as `$bird->webhookCallbacks`;
 * holds `$oauthHosts` for managing the direct-callback OAuth host allowlist.
 */
final class WebhookCallbacks extends Resource
{
    public readonly WebhookCallbacksOauthHosts $oauthHosts;

    public function __construct(Bird $client)
    {
        parent::__construct($client);
        $this->oauthHosts = new WebhookCallbacksOauthHosts($client);
    }
}
