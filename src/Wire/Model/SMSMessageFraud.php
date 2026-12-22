<?php

namespace MessageBird\Wire\Model;

/**
 * Fraud risk assessment recorded for an outbound SMS message when Bird processes the send. The assessment is frozen once recorded and is independent of delivery or enforcement outcomes: check the message `status` and error code to see whether Bird rejected or delivered the send. Bird currently returns `category: unknown`, `score: -1`, and `reason: null` for every outbound message while fraud scoring rolls out. An `unknown` assessment does not establish that a message is safe.
 */
class SMSMessageFraud extends SMSFraud
{
}
