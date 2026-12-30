<?php

namespace MessageBird\Wire\Model;

/**
 * Set `type` and its matching field: `buttons`, `list`, `cta_url`, or `cards`. `location_request_message`, `request_contact_info` and `call_permission_request` take only `body_text`. `voice_call` takes an optional `voice_call` field.
 */
class WhatsAppMessageSendRequestInteractive extends WhatsAppInteractiveSend
{
}
