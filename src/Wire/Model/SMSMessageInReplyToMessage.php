<?php

namespace MessageBird\Wire\Model;

/**
 * The outbound message a received message was paired with. Bird pairs a reply with the latest recorded outbound message sent to this subscriber with `messaging_profile_id` naming the reply's attributed profile and from the receiving number, within the matching window captured at acceptance and counted from `sent_at`. The pairing is inferred from timing; the subscriber does not report which message they answered.
 */
class SMSMessageInReplyToMessage extends SMSInReplyToMessage
{
}
