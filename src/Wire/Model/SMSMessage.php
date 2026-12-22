<?php

namespace MessageBird\Wire\Model;

class SMSMessage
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
     * Message content type. A nonempty subject or media list selects MMS.
     *
     * @var string|null
     */
    protected $contentType;
    /**
     * @var string|null
     */
    protected $id;
    /**
     * Whether the message was sent from a Bird sender (`outbound`) or received from a subscriber (`inbound`).
     *
     * @var string|null
     */
    protected $direction;
    /**
     * @var string|null
     */
    protected $status;
    /**
     * Where the message went. On an outbound message this is the recipient's phone number in E.164 format; on an inbound one it is your own number that received it.
     * 
     *
     * @var string|null
     */
    protected $to;
    /**
     * Where the message came from. On an outbound message this is the sender you sent it from: an E.164 number, an alphanumeric sender ID, or a short code. On an inbound message, this is the phone number that sent it to you.
     * 
     *
     * @var string|null
     */
    protected $from;
    /**
     * The message body. Absent on media-only or subject-only MMS and on a binary message, which returns `binary` instead. For a template send, this is the rendered text after parameter substitution. System template messages preserve the surrounding text and mask sensitive codes with one asterisk per digit. Authentication messages without declared sensitive variables return `**REDACTED**`. The recipient receives the real code; message history retains only its masked representation.
     * 
     *
     * @var string|null
     */
    protected $text;
    /**
     * The payload of a binary send, in place of `text`. Absent on every other message.
     *
     * @var SMSMessageBinary|null
     */
    protected $binary;
    /**
     * Content classification supplied for free text or derived from the template. Null for inbound messages.
     *
     * @var string|null
     */
    protected $category;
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
     * The template rendered for this message, or null for a free-text message.
     *
     * @var string|null
     */
    protected $templateId;
    /**
     * The workspace published version or synthetic built-in version rendered at acceptance, or null for a free-text message. For a built-in template, `template_content_hash` identifies the exact catalogue source.
     * 
     *
     * @var string|null
     */
    protected $templateVersionId;
    /**
     * The rendered language's source fingerprint, or null for a free-text message.
     *
     * @var string|null
     */
    protected $templateContentHash;
    /**
     * @var string|null
     */
    protected $messagingProfileId;
    /**
     * Billable SMS segments, or one unit for MMS.
     *
     * @var SMSSegments|null
     */
    protected $segments;
    /**
     * Recorded charge breakdown for a message, split into its priced components. `null` when no recorded cost breakdown is available, such as before pricing completes, when nothing was billed, or when price detail is unavailable (including when a base charge currency is unavailable even if a third-party surcharge was charged separately). A `null` cost does not prove there was no wallet debit, and an amount may not appear later; organization billing users can check posted wallet debits in **Billing and payments** > **Spend** (though that view does not recover a missing per-message price).
     * 
     *
     * @var MessageCost|null
     */
    protected $cost;
    /**
     * Structured `{name, value}` filter labels applied to this message.
     *
     * @var list<Tag>|null
     */
    protected $tags;
    /**
     * Arbitrary JSON metadata stored on the message and echoed in webhook payloads.
     *
     * @var array<string, mixed>|null
     */
    protected $metadata;
    /**
     * The settings applied to this message, with any option you omitted filled in with the default in force when you sent it. Absent on received messages, and on any outbound message for which no settings were recorded.
     * 
     *
     * @var SMSMessageOptions|null
     */
    protected $options;
    /**
     * The `validity_period` applied to the message, in seconds: the send's own, or else its messaging profile's. Absent when neither set one.
     *
     * @var int|null
     */
    protected $validityPeriod;
    /**
     * The `reference` from the send request. Absent when the send set none, and on inbound messages.
     *
     * @var string|null
     */
    protected $reference;
    /**
     * The `cost_center` applied to the message: the send's own, or else its messaging profile's. Absent when neither set one, and on inbound messages.
     *
     * @var string|null
     */
    protected $costCenter;
    /**
     * Carrier that handled the message. Absent until a delivery receipt identifies it, and on a received message the carrier reports it only where a carrier fee applies.
     *
     * @var string|null
     */
    protected $carrier;
    /**
     * Mobile country code and mobile network code of the carrier. Absent until the carrier is identified.
     *
     * @var string|null
     */
    protected $mccMnc;
    /**
     * Failure detail for a message that could not be delivered or was rejected.
     *
     * @var SMSError|null
     */
    protected $lastError;
    /**
     * Fraud risk assessment for an outbound message, frozen when Bird processes the send. Authentication messages are assessed during processing. Synchronous `202 Accepted` responses and non-authentication messages return `category: unknown`, `score: -1`, and `reason: null`. Check `status` and `last_error.code` for delivery and enforcement outcomes. A cached idempotency replay predating fraud scoring can omit `fraud`. Absent on inbound messages.
     * 
     *
     * @var SMSMessageFraud|null
     */
    protected $fraud;
    /**
     * On an outbound message, the country of the recipient's number. On a received message, the country of the sender's number, or of your number that received it when the sender is not a phone number, such as a short code or an alphanumeric sender. The same value as the message's `sms.*` events' `country_code`. Absent when not known.
     * 
     *
     * @var string|null
     */
    protected $countryCode;
    /**
     * On a received message, the latest eligible outbound message it was paired with through the reply's messaging profile's outbound matching (off by default). Eligible when the reply is attributed to a profile with `inbound.outbound_matching.enabled` set to `true` (a reply whose opening word matches another profile's `inbound.keyword` routes to that other profile ahead of the receiving number's binding), the outbound message was sent with `messaging_profile_id` naming that same profile from one of its reply numbers while matching was already on, the send was already recorded when the reply was processed, and the reply arrives within the matching window captured at acceptance and counted from `sent_at`. Absent on outbound messages and on unpaired received messages.
     * 
     *
     * @var SMSMessageInReplyToMessage|null
     */
    protected $inReplyToMessage;
    /**
     * MMS subject. Absent on any message that carries none.
     *
     * @var string|null
     */
    protected $subject;
    /**
     * MMS attachments. Omitted when absent or redacted for an authentication send. Outbound entries retain submitted URLs; inbound entries describe stored attachments.
     * 
     *
     * @var list<SMSMedia>|null
     */
    protected $media;
    /**
     * When the message was accepted (outbound) or received (inbound).
     *
     * @var \DateTime|null
     */
    protected $createdAt;
    /**
     * When the message was handed to the carrier. Null until then.
     *
     * @var \DateTime|null
     */
    protected $sentAt;
    /**
     * When delivery was confirmed. Null until then.
     *
     * @var \DateTime|null
     */
    protected $deliveredAt;
    /**
     * Message content type. A nonempty subject or media list selects MMS.
     *
     * @return string|null
     */
    public function getContentType(): ?string
    {
        return $this->contentType;
    }
    /**
     * Message content type. A nonempty subject or media list selects MMS.
     *
     * @param string|null $contentType
     *
     * @return self
     */
    public function setContentType(?string $contentType): self
    {
        $this->initialized['contentType'] = true;
        $this->contentType = $contentType;
        return $this;
    }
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
     * Whether the message was sent from a Bird sender (`outbound`) or received from a subscriber (`inbound`).
     *
     * @return string|null
     */
    public function getDirection(): ?string
    {
        return $this->direction;
    }
    /**
     * Whether the message was sent from a Bird sender (`outbound`) or received from a subscriber (`inbound`).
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
     * @return string|null
     */
    public function getStatus(): ?string
    {
        return $this->status;
    }
    /**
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
     * Where the message went. On an outbound message this is the recipient's phone number in E.164 format; on an inbound one it is your own number that received it.
     * 
     *
     * @return string|null
     */
    public function getTo(): ?string
    {
        return $this->to;
    }
    /**
     * Where the message went. On an outbound message this is the recipient's phone number in E.164 format; on an inbound one it is your own number that received it.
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
     * Where the message came from. On an outbound message this is the sender you sent it from: an E.164 number, an alphanumeric sender ID, or a short code. On an inbound message, this is the phone number that sent it to you.
     * 
     *
     * @return string|null
     */
    public function getFrom(): ?string
    {
        return $this->from;
    }
    /**
     * Where the message came from. On an outbound message this is the sender you sent it from: an E.164 number, an alphanumeric sender ID, or a short code. On an inbound message, this is the phone number that sent it to you.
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
     * The message body. Absent on media-only or subject-only MMS and on a binary message, which returns `binary` instead. For a template send, this is the rendered text after parameter substitution. System template messages preserve the surrounding text and mask sensitive codes with one asterisk per digit. Authentication messages without declared sensitive variables return `**REDACTED**`. The recipient receives the real code; message history retains only its masked representation.
     * 
     *
     * @return string|null
     */
    public function getText(): ?string
    {
        return $this->text;
    }
    /**
     * The message body. Absent on media-only or subject-only MMS and on a binary message, which returns `binary` instead. For a template send, this is the rendered text after parameter substitution. System template messages preserve the surrounding text and mask sensitive codes with one asterisk per digit. Authentication messages without declared sensitive variables return `**REDACTED**`. The recipient receives the real code; message history retains only its masked representation.
     *
     * @param string|null $text
     *
     * @return self
     */
    public function setText(?string $text): self
    {
        $this->initialized['text'] = true;
        $this->text = $text;
        return $this;
    }
    /**
     * The payload of a binary send, in place of `text`. Absent on every other message.
     *
     * @return SMSMessageBinary|null
     */
    public function getBinary(): ?SMSMessageBinary
    {
        return $this->binary;
    }
    /**
     * The payload of a binary send, in place of `text`. Absent on every other message.
     *
     * @param SMSMessageBinary|SMSBinary|array|null $binary
     *
     * @return self
     */
    public function setBinary($binary): self
    {
        $this->initialized['binary'] = true;
        $this->binary = \MessageBird\Core\ModelWrapper::normalize($binary, SMSMessageBinary::class);
        return $this;
    }
    /**
     * Content classification supplied for free text or derived from the template. Null for inbound messages.
     *
     * @return string|null
     */
    public function getCategory(): ?string
    {
        return $this->category;
    }
    /**
     * Content classification supplied for free text or derived from the template. Null for inbound messages.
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
     * The template rendered for this message, or null for a free-text message.
     *
     * @return string|null
     */
    public function getTemplateId(): ?string
    {
        return $this->templateId;
    }
    /**
     * The template rendered for this message, or null for a free-text message.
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
     * The workspace published version or synthetic built-in version rendered at acceptance, or null for a free-text message. For a built-in template, `template_content_hash` identifies the exact catalogue source.
     * 
     *
     * @return string|null
     */
    public function getTemplateVersionId(): ?string
    {
        return $this->templateVersionId;
    }
    /**
     * The workspace published version or synthetic built-in version rendered at acceptance, or null for a free-text message. For a built-in template, `template_content_hash` identifies the exact catalogue source.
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
     * The rendered language's source fingerprint, or null for a free-text message.
     *
     * @return string|null
     */
    public function getTemplateContentHash(): ?string
    {
        return $this->templateContentHash;
    }
    /**
     * The rendered language's source fingerprint, or null for a free-text message.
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
    /**
     * @return string|null
     */
    public function getMessagingProfileId(): ?string
    {
        return $this->messagingProfileId;
    }
    /**
     * @param string|null $messagingProfileId
     *
     * @return self
     */
    public function setMessagingProfileId(?string $messagingProfileId): self
    {
        $this->initialized['messagingProfileId'] = true;
        $this->messagingProfileId = $messagingProfileId;
        return $this;
    }
    /**
     * Billable SMS segments, or one unit for MMS.
     *
     * @return SMSSegments|null
     */
    public function getSegments(): ?SMSSegments
    {
        return $this->segments;
    }
    /**
     * Billable SMS segments, or one unit for MMS.
     *
     * @param SMSSegments|null $segments
     *
     * @return self
     */
    public function setSegments(?SMSSegments $segments): self
    {
        $this->initialized['segments'] = true;
        $this->segments = $segments;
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
     * Structured `{name, value}` filter labels applied to this message.
     *
     * @return list<Tag>|null
     */
    public function getTags(): ?array
    {
        return $this->tags;
    }
    /**
     * Structured `{name, value}` filter labels applied to this message.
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
     * Arbitrary JSON metadata stored on the message and echoed in webhook payloads.
     *
     * @return array<string, mixed>|null
     */
    public function getMetadata(): ?iterable
    {
        return $this->metadata;
    }
    /**
     * Arbitrary JSON metadata stored on the message and echoed in webhook payloads.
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
     * The settings applied to this message, with any option you omitted filled in with the default in force when you sent it. Absent on received messages, and on any outbound message for which no settings were recorded.
     * 
     *
     * @return SMSMessageOptions|null
     */
    public function getOptions(): ?SMSMessageOptions
    {
        return $this->options;
    }
    /**
     * The settings applied to this message, with any option you omitted filled in with the default in force when you sent it. Absent on received messages, and on any outbound message for which no settings were recorded.
     *
     * @param SMSMessageOptions|SMSMessageEffectiveOptions|array|null $options
     *
     * @return self
     */
    public function setOptions($options): self
    {
        $this->initialized['options'] = true;
        $this->options = \MessageBird\Core\ModelWrapper::normalize($options, SMSMessageOptions::class);
        return $this;
    }
    /**
     * The `validity_period` applied to the message, in seconds: the send's own, or else its messaging profile's. Absent when neither set one.
     *
     * @return int|null
     */
    public function getValidityPeriod(): ?int
    {
        return $this->validityPeriod;
    }
    /**
     * The `validity_period` applied to the message, in seconds: the send's own, or else its messaging profile's. Absent when neither set one.
     *
     * @param int|null $validityPeriod
     *
     * @return self
     */
    public function setValidityPeriod(?int $validityPeriod): self
    {
        $this->initialized['validityPeriod'] = true;
        $this->validityPeriod = $validityPeriod;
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
     * The `cost_center` applied to the message: the send's own, or else its messaging profile's. Absent when neither set one, and on inbound messages.
     *
     * @return string|null
     */
    public function getCostCenter(): ?string
    {
        return $this->costCenter;
    }
    /**
     * The `cost_center` applied to the message: the send's own, or else its messaging profile's. Absent when neither set one, and on inbound messages.
     *
     * @param string|null $costCenter
     *
     * @return self
     */
    public function setCostCenter(?string $costCenter): self
    {
        $this->initialized['costCenter'] = true;
        $this->costCenter = $costCenter;
        return $this;
    }
    /**
     * Carrier that handled the message. Absent until a delivery receipt identifies it, and on a received message the carrier reports it only where a carrier fee applies.
     *
     * @return string|null
     */
    public function getCarrier(): ?string
    {
        return $this->carrier;
    }
    /**
     * Carrier that handled the message. Absent until a delivery receipt identifies it, and on a received message the carrier reports it only where a carrier fee applies.
     *
     * @param string|null $carrier
     *
     * @return self
     */
    public function setCarrier(?string $carrier): self
    {
        $this->initialized['carrier'] = true;
        $this->carrier = $carrier;
        return $this;
    }
    /**
     * Mobile country code and mobile network code of the carrier. Absent until the carrier is identified.
     *
     * @return string|null
     */
    public function getMccMnc(): ?string
    {
        return $this->mccMnc;
    }
    /**
     * Mobile country code and mobile network code of the carrier. Absent until the carrier is identified.
     *
     * @param string|null $mccMnc
     *
     * @return self
     */
    public function setMccMnc(?string $mccMnc): self
    {
        $this->initialized['mccMnc'] = true;
        $this->mccMnc = $mccMnc;
        return $this;
    }
    /**
     * Failure detail for a message that could not be delivered or was rejected.
     *
     * @return SMSError|null
     */
    public function getLastError(): ?SMSError
    {
        return $this->lastError;
    }
    /**
     * Failure detail for a message that could not be delivered or was rejected.
     *
     * @param SMSError|null $lastError
     *
     * @return self
     */
    public function setLastError(?SMSError $lastError): self
    {
        $this->initialized['lastError'] = true;
        $this->lastError = $lastError;
        return $this;
    }
    /**
     * Fraud risk assessment for an outbound message, frozen when Bird processes the send. Authentication messages are assessed during processing. Synchronous `202 Accepted` responses and non-authentication messages return `category: unknown`, `score: -1`, and `reason: null`. Check `status` and `last_error.code` for delivery and enforcement outcomes. A cached idempotency replay predating fraud scoring can omit `fraud`. Absent on inbound messages.
     * 
     *
     * @return SMSMessageFraud|null
     */
    public function getFraud(): ?SMSMessageFraud
    {
        return $this->fraud;
    }
    /**
     * Fraud risk assessment for an outbound message, frozen when Bird processes the send. Authentication messages are assessed during processing. Synchronous `202 Accepted` responses and non-authentication messages return `category: unknown`, `score: -1`, and `reason: null`. Check `status` and `last_error.code` for delivery and enforcement outcomes. A cached idempotency replay predating fraud scoring can omit `fraud`. Absent on inbound messages.
     *
     * @param SMSMessageFraud|SMSFraud|array|null $fraud
     *
     * @return self
     */
    public function setFraud($fraud): self
    {
        $this->initialized['fraud'] = true;
        $this->fraud = \MessageBird\Core\ModelWrapper::normalize($fraud, SMSMessageFraud::class);
        return $this;
    }
    /**
     * On an outbound message, the country of the recipient's number. On a received message, the country of the sender's number, or of your number that received it when the sender is not a phone number, such as a short code or an alphanumeric sender. The same value as the message's `sms.*` events' `country_code`. Absent when not known.
     * 
     *
     * @return string|null
     */
    public function getCountryCode(): ?string
    {
        return $this->countryCode;
    }
    /**
     * On an outbound message, the country of the recipient's number. On a received message, the country of the sender's number, or of your number that received it when the sender is not a phone number, such as a short code or an alphanumeric sender. The same value as the message's `sms.*` events' `country_code`. Absent when not known.
     *
     * @param string|null $countryCode
     *
     * @return self
     */
    public function setCountryCode(?string $countryCode): self
    {
        $this->initialized['countryCode'] = true;
        $this->countryCode = $countryCode;
        return $this;
    }
    /**
     * On a received message, the latest eligible outbound message it was paired with through the reply's messaging profile's outbound matching (off by default). Eligible when the reply is attributed to a profile with `inbound.outbound_matching.enabled` set to `true` (a reply whose opening word matches another profile's `inbound.keyword` routes to that other profile ahead of the receiving number's binding), the outbound message was sent with `messaging_profile_id` naming that same profile from one of its reply numbers while matching was already on, the send was already recorded when the reply was processed, and the reply arrives within the matching window captured at acceptance and counted from `sent_at`. Absent on outbound messages and on unpaired received messages.
     * 
     *
     * @return SMSMessageInReplyToMessage|null
     */
    public function getInReplyToMessage(): ?SMSMessageInReplyToMessage
    {
        return $this->inReplyToMessage;
    }
    /**
     * On a received message, the latest eligible outbound message it was paired with through the reply's messaging profile's outbound matching (off by default). Eligible when the reply is attributed to a profile with `inbound.outbound_matching.enabled` set to `true` (a reply whose opening word matches another profile's `inbound.keyword` routes to that other profile ahead of the receiving number's binding), the outbound message was sent with `messaging_profile_id` naming that same profile from one of its reply numbers while matching was already on, the send was already recorded when the reply was processed, and the reply arrives within the matching window captured at acceptance and counted from `sent_at`. Absent on outbound messages and on unpaired received messages.
     *
     * @param SMSMessageInReplyToMessage|SMSInReplyToMessage|array|null $inReplyToMessage
     *
     * @return self
     */
    public function setInReplyToMessage($inReplyToMessage): self
    {
        $this->initialized['inReplyToMessage'] = true;
        $this->inReplyToMessage = \MessageBird\Core\ModelWrapper::normalize($inReplyToMessage, SMSMessageInReplyToMessage::class);
        return $this;
    }
    /**
     * MMS subject. Absent on any message that carries none.
     *
     * @return string|null
     */
    public function getSubject(): ?string
    {
        return $this->subject;
    }
    /**
     * MMS subject. Absent on any message that carries none.
     *
     * @param string|null $subject
     *
     * @return self
     */
    public function setSubject(?string $subject): self
    {
        $this->initialized['subject'] = true;
        $this->subject = $subject;
        return $this;
    }
    /**
     * MMS attachments. Omitted when absent or redacted for an authentication send. Outbound entries retain submitted URLs; inbound entries describe stored attachments.
     * 
     *
     * @return list<SMSMedia>|null
     */
    public function getMedia(): ?array
    {
        return $this->media;
    }
    /**
     * MMS attachments. Omitted when absent or redacted for an authentication send. Outbound entries retain submitted URLs; inbound entries describe stored attachments.
     *
     * @param list<SMSMedia>|null $media
     *
     * @return self
     */
    public function setMedia(?array $media): self
    {
        $this->initialized['media'] = true;
        $this->media = $media;
        return $this;
    }
    /**
     * When the message was accepted (outbound) or received (inbound).
     *
     * @return \DateTime|null
     */
    public function getCreatedAt(): ?\DateTime
    {
        return $this->createdAt;
    }
    /**
     * When the message was accepted (outbound) or received (inbound).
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
     * When the message was handed to the carrier. Null until then.
     *
     * @return \DateTime|null
     */
    public function getSentAt(): ?\DateTime
    {
        return $this->sentAt;
    }
    /**
     * When the message was handed to the carrier. Null until then.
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
     * When delivery was confirmed. Null until then.
     *
     * @return \DateTime|null
     */
    public function getDeliveredAt(): ?\DateTime
    {
        return $this->deliveredAt;
    }
    /**
     * When delivery was confirmed. Null until then.
     *
     * @param \DateTime|null $deliveredAt
     *
     * @return self
     */
    public function setDeliveredAt(?\DateTime $deliveredAt): self
    {
        $this->initialized['deliveredAt'] = true;
        $this->deliveredAt = $deliveredAt;
        return $this;
    }
}
