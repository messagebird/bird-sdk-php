<?php

namespace MessageBird\Wire\Model;

class AMBMessage
{
    /**
     * @var array
     */
    protected $initialized = [];
    public function isInitialized($property): bool
    {
        return array_key_exists($property, $this->initialized);
    }
    /**
     * @var string|null
     */
    protected $id;
    /**
     * @var string|null
     */
    protected $conversationId;
    /**
     * @var string|null
     */
    protected $businessAccountId;
    /**
     * Apple business identifier on outbound messages, or the customer's opaque Apple identifier on inbound messages. Omitted when that address is unavailable on a historical record.
     *
     * @var string|null
     */
    protected $from;
    /**
     * Customer's opaque Apple identifier on outbound messages, or the Apple business identifier on inbound messages. Omitted when that address is unavailable on a historical record.
     *
     * @var string|null
     */
    protected $to;
    /**
     * Whether a message was sent by the business or received from the customer:
     * 
     * - `outbound`: A reply the business sent into the conversation.
     * - `inbound`: A message the customer sent.
     * 
     *
     * @var string|null
     */
    protected $direction;
    /**
     * Send status:
     * 
     * - `accepted`: Accepted and queued for delivery to Apple.
     * - `sent`: Handed to Apple. There is no delivery or read receipt on this
     *   channel, so `sent` is the furthest an outbound message's status
     *   advances.
     * - `send_failed`: Sending stopped because of a business or conversation
     *   restriction, a recipient opt-out, an Apple refusal, a workspace
     *   suspension, or exhausted attempts. A message stopped after it was charged
     *   keeps its charge. An earlier attempt may have reached Apple if its
     *   response or the local record of success was lost. See `last_error` for
     *   why sending stopped.
     * - `rejected`: Refused by Bird before any send attempt and never charged:
     *   the destination has no price, the wallet could not fund the send, the
     *   workspace is suspended, or the content cannot be sent yet. See
     *   `last_error`.
     * - `received`: Received as an inbound message.
     * 
     *
     * @var string|null
     */
    protected $status;
    /**
     * Derived message classification for filtering and statistics. Send requests use the `text`, `rich_link` and `interactive` keys. `apple_pay` and `authenticate` appear on existing messages. Sends do not accept them. A sign-in message template has the kind `authenticate`, and an Apple Pay message template has the kind `apple_pay`.
     * 
     * - text: Text, optionally with a subject.
     * - attachment: One or more files, images, audio clips, or videos.
     * - rich_link: A link with a preview card.
     * - quick_reply: Two to five reply choices.
     * - list_picker: A grouped menu of choices.
     * - time_picker: Appointment time slots; a reply may contain only a selected label.
     * - form: A multi-page form.
     * - imessage_app: A custom iMessage app interaction on a compatible device.
     * - interactive: An opaque interactive reference whose subtype is unknown.
     * - apple_pay: An Apple Pay request, the customer's response to one, or an Apple Pay message template. Apple Pay requests are in preview.
     * - authenticate: A sign-in request, the customer's response to one, or a sign-in message template.
     *
     * @var string|null
     */
    protected $kind;
    /**
     * Who sent an outbound message:
     * 
     * - `operator`: A person, through a signed-in dashboard session.
     * - `automation`: A workflow or bot acting on the workspace's behalf,
     *   through a signed-in session.
     * - `api`: A direct API call, authenticated with an API key.
     * 
     * A credential can send only the sources it is permitted; naming one
     * outside that set is refused with a `422` `AMBMessageSourceNotPermitted`.
     * 
     * This is not `from`, which a send carries alongside it. That names
     * the brand the message goes out as; this names who composed it.
     * 
     *
     * @var string|null
     */
    protected $source;
    /**
     * The message's text and files. Next to `rich_link`, `interactive` or `interactive_reply`, it is the text that came with them.
     *
     * @var AMBMessageText|null
     */
    protected $text;
    /**
     * The link preview an outbound message carried.
     *
     * @var AMBMessageRichLink|null
     */
    protected $richLink;
    /**
     * What an outbound message offered the customer to tap.
     *
     * @var AMBMessageInteractive|null
     */
    protected $interactive;
    /**
     * What the customer answered, on an inbound message replying to an interactive message.
     *
     * @var AMBMessageInteractiveReply|null
     */
    protected $interactiveReply;
    /**
     * The parts an outbound message was sent as, in the order Bird sent them, so one message can arrive as several. Each link in the text goes as its own preview. A `rich_link` takes the place of the first copy of its URL in the text, which splits the text around it, and goes last when the text does not contain it. An `interactive` goes after the text. A card part also says what it showed, when Bird still has that when the send finishes. A message can also go out as one `rich_link` or `interactive` part that has its text. Set when the send finishes as `sent` or `send_failed`. Absent on inbound messages, when the text could not be split so nothing was sent, such as a text with more than 20 links, and on older messages, so treat a missing `parts` as unknown.
     *
     * @var list<AMBMessagePart>|null
     */
    protected $parts;
    /**
     * @var string|null
     */
    protected $inReplyToMessageId;
    /**
     * @var string|null
     */
    protected $replyMessageId;
    /**
     * When Apple delivered the reply in `reply_message_id` to Bird. This can be slightly earlier than that reply's `created_at`, which records when Bird processed it. Omitted until a reply is matched, and in webhook payloads.
     *
     * @var \DateTime|null
     */
    protected $repliedAt;
    /**
     * Locale for this message, preserved in Apple’s format, for example en_US. Outbound messages use the request override, then the conversation locale, then the business default. Inbound messages preserve the locale in Apple’s callback. Null when unknown.
     *
     * @var string|null
     */
    protected $locale;
    /**
     * The category this message was sent with, for reporting only. It does not affect sending or suppression policy, or select an Apple department or purpose. Defaults to an empty string when a send names no category. Absent on an inbound message, which has no category to report.
     *
     * @var string|null
     */
    protected $category;
    /**
     * Arbitrary JSON object for per-message context. Maximum 2 KB serialized. Top-level keys beginning with `__bird` are reserved. Returned in the send response, message reads and customer message webhooks.
     *
     * @var array<string, mixed>|null
     */
    protected $metadata;
    /**
     * Structured `{name, value}` filter labels applied to this message. Absent on an inbound message.
     *
     * @var list<Tag>|null
     */
    protected $tags;
    /**
     * The `reference` from the send request. Absent when the send set none, and on inbound messages.
     *
     * @var string|null
     */
    protected $reference;
    /**
     * Recorded charge breakdown for a message, split into its priced components. `null` when no recorded cost breakdown is available, such as before pricing completes, when nothing was billed, or when price detail is unavailable (including when a base charge currency is unavailable even if a third-party surcharge was charged separately). A `null` cost does not prove there was no wallet debit, and an amount may not appear later; organization billing users can check posted wallet debits in **Billing and payments** > **Spend** (though that view does not recover a missing per-message price).
     * 
     *
     * @var MessageCost|null
     */
    protected $cost;
    /**
     * Failure detail for a message or invitation that could not be sent or was rejected.
     *
     * @var AMBError|null
     */
    protected $lastError;
    /**
     * The moment this message was accepted (outbound), or recorded by Bird after Apple delivered it (inbound). This is the timestamp the outbound statistics families bucket and attribute on; there is no separate `accepted_at` field.
     *
     * @var \DateTime|null
     */
    protected $createdAt;
    /**
     * When the selected sending outcome occurred. Null unless the current status is `sent` and the message is outbound. For older messages without a retained sending event, the stored record time is used.
     *
     * @var \DateTime|null
     */
    protected $sentAt;
    /**
     * Apple department identifier carried by this message. Omitted when absent from the message or unavailable on a historical record.
     *
     * @var string|null
     */
    protected $group;
    /**
     * Apple purpose identifier carried by this message. Omitted when absent from the message or unavailable on a historical record.
     *
     * @var string|null
     */
    protected $intent;
    /**
     * The template language requested by the send, in canonical form. Null when the send named no language or used no template.
     * 
     *
     * @var string|null
     */
    protected $requestedLanguage;
    /**
     * The template language whose text was rendered, in canonical form. Null when the send used no template. This can differ from `requested_language` when the template's fallback policy selects another language.
     * 
     *
     * @var string|null
     */
    protected $resolvedLanguage;
    /**
     * The template rendered for this message, or null for a message sent with native content.
     *
     * @var string|null
     */
    protected $templateId;
    /**
     * The workspace published version or synthetic built-in version rendered at acceptance, or null for a message sent with native content. For a built-in template, `template_content_hash` identifies the exact catalogue source.
     * 
     *
     * @var string|null
     */
    protected $templateVersionId;
    /**
     * The rendered language's source fingerprint, or null for a message sent with native content.
     *
     * @var string|null
     */
    protected $templateContentHash;
    /**
     * @return string|null
     */
    public function getId(): ?string
    {
        return $this->id;
    }
    /**
     * @param string|null $id
     *
     * @return self
     */
    public function setId(?string $id): self
    {
        $this->initialized['id'] = true;
        $this->id = $id;
        return $this;
    }
    /**
     * @return string|null
     */
    public function getConversationId(): ?string
    {
        return $this->conversationId;
    }
    /**
     * @param string|null $conversationId
     *
     * @return self
     */
    public function setConversationId(?string $conversationId): self
    {
        $this->initialized['conversationId'] = true;
        $this->conversationId = $conversationId;
        return $this;
    }
    /**
     * @return string|null
     */
    public function getBusinessAccountId(): ?string
    {
        return $this->businessAccountId;
    }
    /**
     * @param string|null $businessAccountId
     *
     * @return self
     */
    public function setBusinessAccountId(?string $businessAccountId): self
    {
        $this->initialized['businessAccountId'] = true;
        $this->businessAccountId = $businessAccountId;
        return $this;
    }
    /**
     * Apple business identifier on outbound messages, or the customer's opaque Apple identifier on inbound messages. Omitted when that address is unavailable on a historical record.
     *
     * @return string|null
     */
    public function getFrom(): ?string
    {
        return $this->from;
    }
    /**
     * Apple business identifier on outbound messages, or the customer's opaque Apple identifier on inbound messages. Omitted when that address is unavailable on a historical record.
     *
     * @param string|null $from
     *
     * @return self
     */
    public function setFrom(?string $from): self
    {
        $this->initialized['from'] = true;
        $this->from = $from;
        return $this;
    }
    /**
     * Customer's opaque Apple identifier on outbound messages, or the Apple business identifier on inbound messages. Omitted when that address is unavailable on a historical record.
     *
     * @return string|null
     */
    public function getTo(): ?string
    {
        return $this->to;
    }
    /**
     * Customer's opaque Apple identifier on outbound messages, or the Apple business identifier on inbound messages. Omitted when that address is unavailable on a historical record.
     *
     * @param string|null $to
     *
     * @return self
     */
    public function setTo(?string $to): self
    {
        $this->initialized['to'] = true;
        $this->to = $to;
        return $this;
    }
    /**
     * Whether a message was sent by the business or received from the customer:
     * 
     * - `outbound`: A reply the business sent into the conversation.
     * - `inbound`: A message the customer sent.
     * 
     *
     * @return string|null
     */
    public function getDirection(): ?string
    {
        return $this->direction;
    }
    /**
    * Whether a message was sent by the business or received from the customer:
    
    - `outbound`: A reply the business sent into the conversation.
    - `inbound`: A message the customer sent.
    
    *
    * @param string|null $direction
    *
    * @return self
    */
    public function setDirection(?string $direction): self
    {
        $this->initialized['direction'] = true;
        $this->direction = $direction;
        return $this;
    }
    /**
     * Send status:
     * 
     * - `accepted`: Accepted and queued for delivery to Apple.
     * - `sent`: Handed to Apple. There is no delivery or read receipt on this
     *   channel, so `sent` is the furthest an outbound message's status
     *   advances.
     * - `send_failed`: Sending stopped because of a business or conversation
     *   restriction, a recipient opt-out, an Apple refusal, a workspace
     *   suspension, or exhausted attempts. A message stopped after it was charged
     *   keeps its charge. An earlier attempt may have reached Apple if its
     *   response or the local record of success was lost. See `last_error` for
     *   why sending stopped.
     * - `rejected`: Refused by Bird before any send attempt and never charged:
     *   the destination has no price, the wallet could not fund the send, the
     *   workspace is suspended, or the content cannot be sent yet. See
     *   `last_error`.
     * - `received`: Received as an inbound message.
     * 
     *
     * @return string|null
     */
    public function getStatus(): ?string
    {
        return $this->status;
    }
    /**
    * Send status:
    
    - `accepted`: Accepted and queued for delivery to Apple.
    - `sent`: Handed to Apple. There is no delivery or read receipt on this
     channel, so `sent` is the furthest an outbound message's status
     advances.
    - `send_failed`: Sending stopped because of a business or conversation
     restriction, a recipient opt-out, an Apple refusal, a workspace
     suspension, or exhausted attempts. A message stopped after it was charged
     keeps its charge. An earlier attempt may have reached Apple if its
     response or the local record of success was lost. See `last_error` for
     why sending stopped.
    - `rejected`: Refused by Bird before any send attempt and never charged:
     the destination has no price, the wallet could not fund the send, the
     workspace is suspended, or the content cannot be sent yet. See
     `last_error`.
    - `received`: Received as an inbound message.
    
    *
    * @param string|null $status
    *
    * @return self
    */
    public function setStatus(?string $status): self
    {
        $this->initialized['status'] = true;
        $this->status = $status;
        return $this;
    }
    /**
     * Derived message classification for filtering and statistics. Send requests use the `text`, `rich_link` and `interactive` keys. `apple_pay` and `authenticate` appear on existing messages. Sends do not accept them. A sign-in message template has the kind `authenticate`, and an Apple Pay message template has the kind `apple_pay`.
     * 
     * - text: Text, optionally with a subject.
     * - attachment: One or more files, images, audio clips, or videos.
     * - rich_link: A link with a preview card.
     * - quick_reply: Two to five reply choices.
     * - list_picker: A grouped menu of choices.
     * - time_picker: Appointment time slots; a reply may contain only a selected label.
     * - form: A multi-page form.
     * - imessage_app: A custom iMessage app interaction on a compatible device.
     * - interactive: An opaque interactive reference whose subtype is unknown.
     * - apple_pay: An Apple Pay request, the customer's response to one, or an Apple Pay message template. Apple Pay requests are in preview.
     * - authenticate: A sign-in request, the customer's response to one, or a sign-in message template.
     *
     * @return string|null
     */
    public function getKind(): ?string
    {
        return $this->kind;
    }
    /**
    * Derived message classification for filtering and statistics. Send requests use the `text`, `rich_link` and `interactive` keys. `apple_pay` and `authenticate` appear on existing messages. Sends do not accept them. A sign-in message template has the kind `authenticate`, and an Apple Pay message template has the kind `apple_pay`.
    
    - text: Text, optionally with a subject.
    - attachment: One or more files, images, audio clips, or videos.
    - rich_link: A link with a preview card.
    - quick_reply: Two to five reply choices.
    - list_picker: A grouped menu of choices.
    - time_picker: Appointment time slots; a reply may contain only a selected label.
    - form: A multi-page form.
    - imessage_app: A custom iMessage app interaction on a compatible device.
    - interactive: An opaque interactive reference whose subtype is unknown.
    - apple_pay: An Apple Pay request, the customer's response to one, or an Apple Pay message template. Apple Pay requests are in preview.
    - authenticate: A sign-in request, the customer's response to one, or a sign-in message template.
    *
    * @param string|null $kind
    *
    * @return self
    */
    public function setKind(?string $kind): self
    {
        $this->initialized['kind'] = true;
        $this->kind = $kind;
        return $this;
    }
    /**
     * Who sent an outbound message:
     * 
     * - `operator`: A person, through a signed-in dashboard session.
     * - `automation`: A workflow or bot acting on the workspace's behalf,
     *   through a signed-in session.
     * - `api`: A direct API call, authenticated with an API key.
     * 
     * A credential can send only the sources it is permitted; naming one
     * outside that set is refused with a `422` `AMBMessageSourceNotPermitted`.
     * 
     * This is not `from`, which a send carries alongside it. That names
     * the brand the message goes out as; this names who composed it.
     * 
     *
     * @return string|null
     */
    public function getSource(): ?string
    {
        return $this->source;
    }
    /**
    * Who sent an outbound message:
    
    - `operator`: A person, through a signed-in dashboard session.
    - `automation`: A workflow or bot acting on the workspace's behalf,
     through a signed-in session.
    - `api`: A direct API call, authenticated with an API key.
    
    A credential can send only the sources it is permitted; naming one
    outside that set is refused with a `422` `AMBMessageSourceNotPermitted`.
    
    This is not `from`, which a send carries alongside it. That names
    the brand the message goes out as; this names who composed it.
    
    *
    * @param string|null $source
    *
    * @return self
    */
    public function setSource(?string $source): self
    {
        $this->initialized['source'] = true;
        $this->source = $source;
        return $this;
    }
    /**
     * The message's text and files. Next to `rich_link`, `interactive` or `interactive_reply`, it is the text that came with them.
     *
     * @return AMBMessageText|null
     */
    public function getText(): ?AMBMessageText
    {
        return $this->text;
    }
    /**
     * The message's text and files. Next to `rich_link`, `interactive` or `interactive_reply`, it is the text that came with them.
     *
     * @param AMBMessageText|AMBText|array|null $text
     *
     * @return self
     */
    public function setText($text): self
    {
        $this->initialized['text'] = true;
        $this->text = \MessageBird\Core\ModelWrapper::normalize($text, AMBMessageText::class);
        return $this;
    }
    /**
     * The link preview an outbound message carried.
     *
     * @return AMBMessageRichLink|null
     */
    public function getRichLink(): ?AMBMessageRichLink
    {
        return $this->richLink;
    }
    /**
     * The link preview an outbound message carried.
     *
     * @param AMBMessageRichLink|AMBRichLink|array|null $richLink
     *
     * @return self
     */
    public function setRichLink($richLink): self
    {
        $this->initialized['richLink'] = true;
        $this->richLink = \MessageBird\Core\ModelWrapper::normalize($richLink, AMBMessageRichLink::class);
        return $this;
    }
    /**
     * What an outbound message offered the customer to tap.
     *
     * @return AMBMessageInteractive|null
     */
    public function getInteractive(): ?AMBMessageInteractive
    {
        return $this->interactive;
    }
    /**
     * What an outbound message offered the customer to tap.
     *
     * @param AMBMessageInteractive|AMBInteractive|array|null $interactive
     *
     * @return self
     */
    public function setInteractive($interactive): self
    {
        $this->initialized['interactive'] = true;
        $this->interactive = \MessageBird\Core\ModelWrapper::normalize($interactive, AMBMessageInteractive::class);
        return $this;
    }
    /**
     * What the customer answered, on an inbound message replying to an interactive message.
     *
     * @return AMBMessageInteractiveReply|null
     */
    public function getInteractiveReply(): ?AMBMessageInteractiveReply
    {
        return $this->interactiveReply;
    }
    /**
     * What the customer answered, on an inbound message replying to an interactive message.
     *
     * @param AMBMessageInteractiveReply|AMBInteractiveReply|array|null $interactiveReply
     *
     * @return self
     */
    public function setInteractiveReply($interactiveReply): self
    {
        $this->initialized['interactiveReply'] = true;
        $this->interactiveReply = \MessageBird\Core\ModelWrapper::normalize($interactiveReply, AMBMessageInteractiveReply::class);
        return $this;
    }
    /**
     * The parts an outbound message was sent as, in the order Bird sent them, so one message can arrive as several. Each link in the text goes as its own preview. A `rich_link` takes the place of the first copy of its URL in the text, which splits the text around it, and goes last when the text does not contain it. An `interactive` goes after the text. A card part also says what it showed, when Bird still has that when the send finishes. A message can also go out as one `rich_link` or `interactive` part that has its text. Set when the send finishes as `sent` or `send_failed`. Absent on inbound messages, when the text could not be split so nothing was sent, such as a text with more than 20 links, and on older messages, so treat a missing `parts` as unknown.
     *
     * @return list<AMBMessagePart>|null
     */
    public function getParts(): ?array
    {
        return $this->parts;
    }
    /**
     * The parts an outbound message was sent as, in the order Bird sent them, so one message can arrive as several. Each link in the text goes as its own preview. A `rich_link` takes the place of the first copy of its URL in the text, which splits the text around it, and goes last when the text does not contain it. An `interactive` goes after the text. A card part also says what it showed, when Bird still has that when the send finishes. A message can also go out as one `rich_link` or `interactive` part that has its text. Set when the send finishes as `sent` or `send_failed`. Absent on inbound messages, when the text could not be split so nothing was sent, such as a text with more than 20 links, and on older messages, so treat a missing `parts` as unknown.
     *
     * @param list<AMBMessagePart>|null $parts
     *
     * @return self
     */
    public function setParts(?array $parts): self
    {
        $this->initialized['parts'] = true;
        $this->parts = $parts;
        return $this;
    }
    /**
     * @return string|null
     */
    public function getInReplyToMessageId(): ?string
    {
        return $this->inReplyToMessageId;
    }
    /**
     * @param string|null $inReplyToMessageId
     *
     * @return self
     */
    public function setInReplyToMessageId(?string $inReplyToMessageId): self
    {
        $this->initialized['inReplyToMessageId'] = true;
        $this->inReplyToMessageId = $inReplyToMessageId;
        return $this;
    }
    /**
     * @return string|null
     */
    public function getReplyMessageId(): ?string
    {
        return $this->replyMessageId;
    }
    /**
     * @param string|null $replyMessageId
     *
     * @return self
     */
    public function setReplyMessageId(?string $replyMessageId): self
    {
        $this->initialized['replyMessageId'] = true;
        $this->replyMessageId = $replyMessageId;
        return $this;
    }
    /**
     * When Apple delivered the reply in `reply_message_id` to Bird. This can be slightly earlier than that reply's `created_at`, which records when Bird processed it. Omitted until a reply is matched, and in webhook payloads.
     *
     * @return \DateTime|null
     */
    public function getRepliedAt(): ?\DateTime
    {
        return $this->repliedAt;
    }
    /**
     * When Apple delivered the reply in `reply_message_id` to Bird. This can be slightly earlier than that reply's `created_at`, which records when Bird processed it. Omitted until a reply is matched, and in webhook payloads.
     *
     * @param \DateTime|null $repliedAt
     *
     * @return self
     */
    public function setRepliedAt(?\DateTime $repliedAt): self
    {
        $this->initialized['repliedAt'] = true;
        $this->repliedAt = $repliedAt;
        return $this;
    }
    /**
     * Locale for this message, preserved in Apple’s format, for example en_US. Outbound messages use the request override, then the conversation locale, then the business default. Inbound messages preserve the locale in Apple’s callback. Null when unknown.
     *
     * @return string|null
     */
    public function getLocale(): ?string
    {
        return $this->locale;
    }
    /**
     * Locale for this message, preserved in Apple’s format, for example en_US. Outbound messages use the request override, then the conversation locale, then the business default. Inbound messages preserve the locale in Apple’s callback. Null when unknown.
     *
     * @param string|null $locale
     *
     * @return self
     */
    public function setLocale(?string $locale): self
    {
        $this->initialized['locale'] = true;
        $this->locale = $locale;
        return $this;
    }
    /**
     * The category this message was sent with, for reporting only. It does not affect sending or suppression policy, or select an Apple department or purpose. Defaults to an empty string when a send names no category. Absent on an inbound message, which has no category to report.
     *
     * @return string|null
     */
    public function getCategory(): ?string
    {
        return $this->category;
    }
    /**
     * The category this message was sent with, for reporting only. It does not affect sending or suppression policy, or select an Apple department or purpose. Defaults to an empty string when a send names no category. Absent on an inbound message, which has no category to report.
     *
     * @param string|null $category
     *
     * @return self
     */
    public function setCategory(?string $category): self
    {
        $this->initialized['category'] = true;
        $this->category = $category;
        return $this;
    }
    /**
     * Arbitrary JSON object for per-message context. Maximum 2 KB serialized. Top-level keys beginning with `__bird` are reserved. Returned in the send response, message reads and customer message webhooks.
     *
     * @return array<string, mixed>|null
     */
    public function getMetadata(): ?iterable
    {
        return $this->metadata;
    }
    /**
     * Arbitrary JSON object for per-message context. Maximum 2 KB serialized. Top-level keys beginning with `__bird` are reserved. Returned in the send response, message reads and customer message webhooks.
     *
     * @param array<string, mixed>|null $metadata
     *
     * @return self
     */
    public function setMetadata(?iterable $metadata): self
    {
        $this->initialized['metadata'] = true;
        $this->metadata = $metadata;
        return $this;
    }
    /**
     * Structured `{name, value}` filter labels applied to this message. Absent on an inbound message.
     *
     * @return list<Tag>|null
     */
    public function getTags(): ?array
    {
        return $this->tags;
    }
    /**
     * Structured `{name, value}` filter labels applied to this message. Absent on an inbound message.
     *
     * @param list<Tag>|null $tags
     *
     * @return self
     */
    public function setTags(?array $tags): self
    {
        $this->initialized['tags'] = true;
        $this->tags = $tags;
        return $this;
    }
    /**
     * The `reference` from the send request. Absent when the send set none, and on inbound messages.
     *
     * @return string|null
     */
    public function getReference(): ?string
    {
        return $this->reference;
    }
    /**
     * The `reference` from the send request. Absent when the send set none, and on inbound messages.
     *
     * @param string|null $reference
     *
     * @return self
     */
    public function setReference(?string $reference): self
    {
        $this->initialized['reference'] = true;
        $this->reference = $reference;
        return $this;
    }
    /**
     * Recorded charge breakdown for a message, split into its priced components. `null` when no recorded cost breakdown is available, such as before pricing completes, when nothing was billed, or when price detail is unavailable (including when a base charge currency is unavailable even if a third-party surcharge was charged separately). A `null` cost does not prove there was no wallet debit, and an amount may not appear later; organization billing users can check posted wallet debits in **Billing and payments** > **Spend** (though that view does not recover a missing per-message price).
     * 
     *
     * @return MessageCost|null
     */
    public function getCost(): ?MessageCost
    {
        return $this->cost;
    }
    /**
     * Recorded charge breakdown for a message, split into its priced components. `null` when no recorded cost breakdown is available, such as before pricing completes, when nothing was billed, or when price detail is unavailable (including when a base charge currency is unavailable even if a third-party surcharge was charged separately). A `null` cost does not prove there was no wallet debit, and an amount may not appear later; organization billing users can check posted wallet debits in **Billing and payments** > **Spend** (though that view does not recover a missing per-message price).
     *
     * @param MessageCost|null $cost
     *
     * @return self
     */
    public function setCost(?MessageCost $cost): self
    {
        $this->initialized['cost'] = true;
        $this->cost = $cost;
        return $this;
    }
    /**
     * Failure detail for a message or invitation that could not be sent or was rejected.
     *
     * @return AMBError|null
     */
    public function getLastError(): ?AMBError
    {
        return $this->lastError;
    }
    /**
     * Failure detail for a message or invitation that could not be sent or was rejected.
     *
     * @param AMBError|null $lastError
     *
     * @return self
     */
    public function setLastError(?AMBError $lastError): self
    {
        $this->initialized['lastError'] = true;
        $this->lastError = $lastError;
        return $this;
    }
    /**
     * The moment this message was accepted (outbound), or recorded by Bird after Apple delivered it (inbound). This is the timestamp the outbound statistics families bucket and attribute on; there is no separate `accepted_at` field.
     *
     * @return \DateTime|null
     */
    public function getCreatedAt(): ?\DateTime
    {
        return $this->createdAt;
    }
    /**
     * The moment this message was accepted (outbound), or recorded by Bird after Apple delivered it (inbound). This is the timestamp the outbound statistics families bucket and attribute on; there is no separate `accepted_at` field.
     *
     * @param \DateTime|null $createdAt
     *
     * @return self
     */
    public function setCreatedAt(?\DateTime $createdAt): self
    {
        $this->initialized['createdAt'] = true;
        $this->createdAt = $createdAt;
        return $this;
    }
    /**
     * When the selected sending outcome occurred. Null unless the current status is `sent` and the message is outbound. For older messages without a retained sending event, the stored record time is used.
     *
     * @return \DateTime|null
     */
    public function getSentAt(): ?\DateTime
    {
        return $this->sentAt;
    }
    /**
     * When the selected sending outcome occurred. Null unless the current status is `sent` and the message is outbound. For older messages without a retained sending event, the stored record time is used.
     *
     * @param \DateTime|null $sentAt
     *
     * @return self
     */
    public function setSentAt(?\DateTime $sentAt): self
    {
        $this->initialized['sentAt'] = true;
        $this->sentAt = $sentAt;
        return $this;
    }
    /**
     * Apple department identifier carried by this message. Omitted when absent from the message or unavailable on a historical record.
     *
     * @return string|null
     */
    public function getGroup(): ?string
    {
        return $this->group;
    }
    /**
     * Apple department identifier carried by this message. Omitted when absent from the message or unavailable on a historical record.
     *
     * @param string|null $group
     *
     * @return self
     */
    public function setGroup(?string $group): self
    {
        $this->initialized['group'] = true;
        $this->group = $group;
        return $this;
    }
    /**
     * Apple purpose identifier carried by this message. Omitted when absent from the message or unavailable on a historical record.
     *
     * @return string|null
     */
    public function getIntent(): ?string
    {
        return $this->intent;
    }
    /**
     * Apple purpose identifier carried by this message. Omitted when absent from the message or unavailable on a historical record.
     *
     * @param string|null $intent
     *
     * @return self
     */
    public function setIntent(?string $intent): self
    {
        $this->initialized['intent'] = true;
        $this->intent = $intent;
        return $this;
    }
    /**
     * The template language requested by the send, in canonical form. Null when the send named no language or used no template.
     * 
     *
     * @return string|null
     */
    public function getRequestedLanguage(): ?string
    {
        return $this->requestedLanguage;
    }
    /**
     * The template language requested by the send, in canonical form. Null when the send named no language or used no template.
     *
     * @param string|null $requestedLanguage
     *
     * @return self
     */
    public function setRequestedLanguage(?string $requestedLanguage): self
    {
        $this->initialized['requestedLanguage'] = true;
        $this->requestedLanguage = $requestedLanguage;
        return $this;
    }
    /**
     * The template language whose text was rendered, in canonical form. Null when the send used no template. This can differ from `requested_language` when the template's fallback policy selects another language.
     * 
     *
     * @return string|null
     */
    public function getResolvedLanguage(): ?string
    {
        return $this->resolvedLanguage;
    }
    /**
     * The template language whose text was rendered, in canonical form. Null when the send used no template. This can differ from `requested_language` when the template's fallback policy selects another language.
     *
     * @param string|null $resolvedLanguage
     *
     * @return self
     */
    public function setResolvedLanguage(?string $resolvedLanguage): self
    {
        $this->initialized['resolvedLanguage'] = true;
        $this->resolvedLanguage = $resolvedLanguage;
        return $this;
    }
    /**
     * The template rendered for this message, or null for a message sent with native content.
     *
     * @return string|null
     */
    public function getTemplateId(): ?string
    {
        return $this->templateId;
    }
    /**
     * The template rendered for this message, or null for a message sent with native content.
     *
     * @param string|null $templateId
     *
     * @return self
     */
    public function setTemplateId(?string $templateId): self
    {
        $this->initialized['templateId'] = true;
        $this->templateId = $templateId;
        return $this;
    }
    /**
     * The workspace published version or synthetic built-in version rendered at acceptance, or null for a message sent with native content. For a built-in template, `template_content_hash` identifies the exact catalogue source.
     * 
     *
     * @return string|null
     */
    public function getTemplateVersionId(): ?string
    {
        return $this->templateVersionId;
    }
    /**
     * The workspace published version or synthetic built-in version rendered at acceptance, or null for a message sent with native content. For a built-in template, `template_content_hash` identifies the exact catalogue source.
     *
     * @param string|null $templateVersionId
     *
     * @return self
     */
    public function setTemplateVersionId(?string $templateVersionId): self
    {
        $this->initialized['templateVersionId'] = true;
        $this->templateVersionId = $templateVersionId;
        return $this;
    }
    /**
     * The rendered language's source fingerprint, or null for a message sent with native content.
     *
     * @return string|null
     */
    public function getTemplateContentHash(): ?string
    {
        return $this->templateContentHash;
    }
    /**
     * The rendered language's source fingerprint, or null for a message sent with native content.
     *
     * @param string|null $templateContentHash
     *
     * @return self
     */
    public function setTemplateContentHash(?string $templateContentHash): self
    {
        $this->initialized['templateContentHash'] = true;
        $this->templateContentHash = $templateContentHash;
        return $this;
    }
}
