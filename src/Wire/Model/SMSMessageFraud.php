<?php

namespace MessageBird\Wire\Model;

/**
 * Fraud risk assessment recorded for an outbound SMS message when Bird processes the send. Authentication messages are assessed asynchronously during processing. Synchronous `202 Accepted` responses and non-authentication messages return `category: unknown`, `score: -1`, and `reason: null`. The assessment is frozen once recorded and is independent of delivery or enforcement outcomes. Check the message `status` and error code to see whether Bird rejected or delivered the send. An `unknown` assessment does not establish that a message is safe.
 */
class SMSMessageFraud extends SMSFraud
{
}
