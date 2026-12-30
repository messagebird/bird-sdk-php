<?php

namespace MessageBird\Wire\Model;

/**
 * What the contact answered, on an inbound message responding to an interactive message, a template's quick-reply button or a request for permission to call. `type` names the kind and the field it names carries it, as everywhere else in this arm. Inbound only: a message that offers something to tap reads as `interactive` instead, and the two never appear together.
 */
class WhatsAppMessageInteractiveReply extends WhatsAppInteractiveReply
{
}
