<?php

namespace MessageBird\Wire\Model;

class WhatsAppMessage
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
     * Whether the message was sent by the business (`outbound`) or received from the contact (`inbound`).
     *
     * @var string|null
     */
    protected $direction;
    /**
     * Sender of the message. On outbound messages, the business number it was sent from; on inbound, the WhatsApp contact.
     *
     * @var WhatsAppMessageFrom|null
     */
    protected $from;
    /**
     * Recipient of the message. On outbound messages, the WhatsApp contact; on inbound, the business number.
     *
     * @var WhatsAppMessageTo|null
     */
    protected $to;
    /**
     * The template the message was sent from. For authentication templates the filled-in values are not returned.
     *
     * @var WhatsAppMessageTemplateWrapper|null
     */
    protected $template;
    /**
     * Text the message carried.
     *
     * @var WhatsAppMessageText|null
     */
    protected $text;
    /**
     * Image the message carried.
     *
     * @var WhatsAppMessageImage|null
     */
    protected $image;
    /**
     * Video the message carried.
     *
     * @var WhatsAppMessageVideo|null
     */
    protected $video;
    /**
     * Audio the message carried.
     *
     * @var WhatsAppMessageAudio|null
     */
    protected $audio;
    /**
     * Sticker the message carried.
     *
     * @var WhatsAppMessageSticker|null
     */
    protected $sticker;
    /**
     * Document the message carried.
     *
     * @var WhatsAppMessageDocument|null
     */
    protected $document;
    /**
     * Location the message carried.
     *
     * @var WhatsAppMessageLocation|null
     */
    protected $location;
    /**
     * Contact cards on this message: cards the contact shared, either by tapping a button that asked for their number or by sending one from their address book, or the cards this workspace sent.
     * 
     *
     * @var list<WhatsAppContactCard>|null
     */
    protected $contactCards;
    /**
     * Interactive content the message carried. Outbound only: a contact cannot send one. A tap on a reply button or a list row, or an answer to a call permission request, reads back as `interactive_reply` on the contact's inbound message; a `cta_url` link sends nothing back, and the location and contact requests are answered by an inbound `location` or `contact_cards` message. To check whether a call permission is still active, use [List WhatsApp calling permissions](/docs/api/reference/list-whatsapp-calling-permissions).
     * 
     *
     * @var WhatsAppMessageInteractive|null
     */
    protected $interactive;
    /**
     * The message this one answers. On an inbound message it is what WhatsApp reports as the reply's target: a tap on a button or a list row, and equally a text or media message the contact sent as a quoted reply. An outbound message echoes the `in_reply_to_message_id` it was sent with. Absent when the message answers nothing, and absent on an inbound message whose target we cannot match to a message we hold, which is the case for one sent before this workspace started recording them or one already past the 15-day window we keep provider ids for.
     * 
     *
     * @var string|null
     */
    protected $inReplyToMessageId;
    /**
     * The Click-to-WhatsApp ad or post the contact tapped before sending this message. Present only on the inbound message sent from it. Later messages in the conversation have none, and another tap sends a new one.
     * 
     *
     * @var WhatsAppMessageReferral|null
     */
    protected $referral;
    /**
     * What the contact answered, on a message responding to an interactive message, a template's quick-reply button or a request for permission to call. Inbound only.
     * 
     *
     * @var WhatsAppMessageInteractiveReply|null
     */
    protected $interactiveReply;
    /**
     * Set when a message that did not come from a Bird send carries content we do not model, naming the WhatsApp content type so the message is not silently empty. Never on a message sent through Bird.
     * 
     *
     * @var WhatsAppMessageUnsupported|null
     */
    protected $unsupported;
    /**
     * Emoji reactions standing on this message right now, one per sender. Absent when the message has none. A reaction that was replaced by a different emoji, or taken back, is not listed; the message's reaction log keeps that history. WhatsApp accepts a reaction on a message up to 30 days old, and we keep provider ids for 15, so a reaction placed on a message older than that cannot be matched to it and does not appear here.
     * 
     *
     * @var list<WhatsAppReaction>|null
     */
    protected $reactions;
    /**
     * @var string|null
     */
    protected $status;
    /**
     * Where the message came from when it did not come through Bird live. Absent when your workspace sent the message through Bird, or the contact sent it to Bird.
     * 
     *
     * @var string|null
     */
    protected $origin;
    /**
     * How many recipients a group send was addressed to, taken when the send
     * was accepted. It is the group's membership at that moment, not its
     * membership now: someone joining through the invite link while the message
     * is in flight does not receive it and does not change this count.
     * 
     * Absent on a one-to-one message, along with `delivered_count` and
     * `read_count`. A message with one recipient has no fan-out to report, and
     * its delivery is what `status`, `delivered_at` and `read_at` already say.
     * Absent for the same reason on a group message sent before Bird recorded
     * the count, and on a send to a group nobody had joined yet: there is no
     * denominator to report, and none can be recovered after the fact, since
     * membership has moved on. `to.group_id` is what tells a group message from
     * a one-to-one one in every case, including those two. With no denominator
     * to resolve against, `status` is read as stored, the way a one-to-one
     * message's is: it reaches `sent` when the message is handed to WhatsApp and
     * stops there, because delivery is confirmed per participant and a send with
     * no participants collects no confirmations.
     * 
     * It is also the denominator `status` is resolved against: on a group
     * message `status` reports the furthest point *every* recipient has
     * reached, so it turns `delivered` only once `delivered_count` equals this
     * number, and stays `sent` while some have confirmed and others have not.
     * `failed` and `rejected` are never per recipient: there is one hand-off to
     * the WhatsApp network and one way for that to be refused. `delivered_at`
     * and `read_at` are the first recipient's, not the last.
     * 
     *
     * @var int|null
     */
    protected $recipientCount;
    /**
     * How many of the `recipient_count` recipients WhatsApp has confirmed the
     * message reached. A recipient who reported only a read counts here too:
     * WhatsApp skips the delivery receipt when someone is already looking at
     * the chat, so waiting for one would leave that person uncounted for ever.
     * 
     * Absent on a one-to-one message, which has no fan-out to count, and on a
     * group message with no `recipient_count` to count against.
     * 
     *
     * @var int|null
     */
    protected $deliveredCount;
    /**
     * How many of the `recipient_count` recipients have opened the message.
     * Read receipts do not move `status`, which has no `read` value; they
     * surface here and in `read_at`.
     * 
     * Absent on a one-to-one message, which has no fan-out to count, and on a
     * group message with no `recipient_count` to count against.
     * 
     *
     * @var int|null
     */
    protected $readCount;
    /**
     * Failure detail for a message that could not be delivered or was rejected.
     *
     * @var WhatsAppError|null
     */
    protected $lastError;
    /**
     * When the message was accepted for delivery.
     *
     * @var \DateTime|null
     */
    protected $createdAt;
    /**
     * When the message was handed to the WhatsApp network. Null until then.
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
     * When the message was read. On an outbound message this is the recipient opening it. On an inbound one it is when Bird acknowledged the message to WhatsApp for the business, which a read receipt sets. Null until then.
     * 
     *
     * @var \DateTime|null
     */
    protected $readAt;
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
     * Arbitrary JSON metadata stored on the message.
     *
     * @var array<string, mixed>|null
     */
    protected $metadata;
    /**
     * The `reference` from the send request. Absent when the send set none, and on inbound messages.
     *
     * @var string|null
     */
    protected $reference;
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
     * Whether the message was sent by the business (`outbound`) or received from the contact (`inbound`).
     *
     * @return string|null
     */
    public function getDirection(): ?string
    {
        return $this->direction;
    }
    /**
     * Whether the message was sent by the business (`outbound`) or received from the contact (`inbound`).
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
     * Sender of the message. On outbound messages, the business number it was sent from; on inbound, the WhatsApp contact.
     *
     * @return WhatsAppMessageFrom|null
     */
    public function getFrom(): ?WhatsAppMessageFrom
    {
        return $this->from;
    }
    /**
     * Sender of the message. On outbound messages, the business number it was sent from; on inbound, the WhatsApp contact.
     *
     * @param WhatsAppMessageFrom|WhatsAppAddress|array|null $from
     *
     * @return self
     */
    public function setFrom($from): self
    {
        $this->initialized['from'] = true;
        $this->from = \MessageBird\Core\ModelWrapper::normalize($from, WhatsAppMessageFrom::class);
        return $this;
    }
    /**
     * Recipient of the message. On outbound messages, the WhatsApp contact; on inbound, the business number.
     *
     * @return WhatsAppMessageTo|null
     */
    public function getTo(): ?WhatsAppMessageTo
    {
        return $this->to;
    }
    /**
     * Recipient of the message. On outbound messages, the WhatsApp contact; on inbound, the business number.
     *
     * @param WhatsAppMessageTo|WhatsAppAddress|array|null $to
     *
     * @return self
     */
    public function setTo($to): self
    {
        $this->initialized['to'] = true;
        $this->to = \MessageBird\Core\ModelWrapper::normalize($to, WhatsAppMessageTo::class);
        return $this;
    }
    /**
     * The template the message was sent from. For authentication templates the filled-in values are not returned.
     *
     * @return WhatsAppMessageTemplateWrapper|null
     */
    public function getTemplate(): ?WhatsAppMessageTemplateWrapper
    {
        return $this->template;
    }
    /**
     * The template the message was sent from. For authentication templates the filled-in values are not returned.
     *
     * @param WhatsAppMessageTemplateWrapper|WhatsAppMessageTemplate|array|null $template
     *
     * @return self
     */
    public function setTemplate($template): self
    {
        $this->initialized['template'] = true;
        $this->template = \MessageBird\Core\ModelWrapper::normalize($template, WhatsAppMessageTemplateWrapper::class);
        return $this;
    }
    /**
     * Text the message carried.
     *
     * @return WhatsAppMessageText|null
     */
    public function getText(): ?WhatsAppMessageText
    {
        return $this->text;
    }
    /**
     * Text the message carried.
     *
     * @param WhatsAppMessageText|WhatsAppText|array|null $text
     *
     * @return self
     */
    public function setText($text): self
    {
        $this->initialized['text'] = true;
        $this->text = \MessageBird\Core\ModelWrapper::normalize($text, WhatsAppMessageText::class);
        return $this;
    }
    /**
     * Image the message carried.
     *
     * @return WhatsAppMessageImage|null
     */
    public function getImage(): ?WhatsAppMessageImage
    {
        return $this->image;
    }
    /**
     * Image the message carried.
     *
     * @param WhatsAppMessageImage|WhatsAppImage|array|null $image
     *
     * @return self
     */
    public function setImage($image): self
    {
        $this->initialized['image'] = true;
        $this->image = \MessageBird\Core\ModelWrapper::normalize($image, WhatsAppMessageImage::class);
        return $this;
    }
    /**
     * Video the message carried.
     *
     * @return WhatsAppMessageVideo|null
     */
    public function getVideo(): ?WhatsAppMessageVideo
    {
        return $this->video;
    }
    /**
     * Video the message carried.
     *
     * @param WhatsAppMessageVideo|WhatsAppVideo|array|null $video
     *
     * @return self
     */
    public function setVideo($video): self
    {
        $this->initialized['video'] = true;
        $this->video = \MessageBird\Core\ModelWrapper::normalize($video, WhatsAppMessageVideo::class);
        return $this;
    }
    /**
     * Audio the message carried.
     *
     * @return WhatsAppMessageAudio|null
     */
    public function getAudio(): ?WhatsAppMessageAudio
    {
        return $this->audio;
    }
    /**
     * Audio the message carried.
     *
     * @param WhatsAppMessageAudio|WhatsAppAudio|array|null $audio
     *
     * @return self
     */
    public function setAudio($audio): self
    {
        $this->initialized['audio'] = true;
        $this->audio = \MessageBird\Core\ModelWrapper::normalize($audio, WhatsAppMessageAudio::class);
        return $this;
    }
    /**
     * Sticker the message carried.
     *
     * @return WhatsAppMessageSticker|null
     */
    public function getSticker(): ?WhatsAppMessageSticker
    {
        return $this->sticker;
    }
    /**
     * Sticker the message carried.
     *
     * @param WhatsAppMessageSticker|WhatsAppSticker|array|null $sticker
     *
     * @return self
     */
    public function setSticker($sticker): self
    {
        $this->initialized['sticker'] = true;
        $this->sticker = \MessageBird\Core\ModelWrapper::normalize($sticker, WhatsAppMessageSticker::class);
        return $this;
    }
    /**
     * Document the message carried.
     *
     * @return WhatsAppMessageDocument|null
     */
    public function getDocument(): ?WhatsAppMessageDocument
    {
        return $this->document;
    }
    /**
     * Document the message carried.
     *
     * @param WhatsAppMessageDocument|WhatsAppDocument|array|null $document
     *
     * @return self
     */
    public function setDocument($document): self
    {
        $this->initialized['document'] = true;
        $this->document = \MessageBird\Core\ModelWrapper::normalize($document, WhatsAppMessageDocument::class);
        return $this;
    }
    /**
     * Location the message carried.
     *
     * @return WhatsAppMessageLocation|null
     */
    public function getLocation(): ?WhatsAppMessageLocation
    {
        return $this->location;
    }
    /**
     * Location the message carried.
     *
     * @param WhatsAppMessageLocation|WhatsAppLocation|array|null $location
     *
     * @return self
     */
    public function setLocation($location): self
    {
        $this->initialized['location'] = true;
        $this->location = \MessageBird\Core\ModelWrapper::normalize($location, WhatsAppMessageLocation::class);
        return $this;
    }
    /**
     * Contact cards on this message: cards the contact shared, either by tapping a button that asked for their number or by sending one from their address book, or the cards this workspace sent.
     * 
     *
     * @return list<WhatsAppContactCard>|null
     */
    public function getContactCards(): ?array
    {
        return $this->contactCards;
    }
    /**
     * Contact cards on this message: cards the contact shared, either by tapping a button that asked for their number or by sending one from their address book, or the cards this workspace sent.
     *
     * @param list<WhatsAppContactCard>|null $contactCards
     *
     * @return self
     */
    public function setContactCards(?array $contactCards): self
    {
        $this->initialized['contactCards'] = true;
        $this->contactCards = $contactCards;
        return $this;
    }
    /**
     * Interactive content the message carried. Outbound only: a contact cannot send one. A tap on a reply button or a list row, or an answer to a call permission request, reads back as `interactive_reply` on the contact's inbound message; a `cta_url` link sends nothing back, and the location and contact requests are answered by an inbound `location` or `contact_cards` message. To check whether a call permission is still active, use [List WhatsApp calling permissions](/docs/api/reference/list-whatsapp-calling-permissions).
     * 
     *
     * @return WhatsAppMessageInteractive|null
     */
    public function getInteractive(): ?WhatsAppMessageInteractive
    {
        return $this->interactive;
    }
    /**
     * Interactive content the message carried. Outbound only: a contact cannot send one. A tap on a reply button or a list row, or an answer to a call permission request, reads back as `interactive_reply` on the contact's inbound message; a `cta_url` link sends nothing back, and the location and contact requests are answered by an inbound `location` or `contact_cards` message. To check whether a call permission is still active, use [List WhatsApp calling permissions](/docs/api/reference/list-whatsapp-calling-permissions).
     *
     * @param WhatsAppMessageInteractive|WhatsAppInteractive|array|null $interactive
     *
     * @return self
     */
    public function setInteractive($interactive): self
    {
        $this->initialized['interactive'] = true;
        $this->interactive = \MessageBird\Core\ModelWrapper::normalize($interactive, WhatsAppMessageInteractive::class);
        return $this;
    }
    /**
     * The message this one answers. On an inbound message it is what WhatsApp reports as the reply's target: a tap on a button or a list row, and equally a text or media message the contact sent as a quoted reply. An outbound message echoes the `in_reply_to_message_id` it was sent with. Absent when the message answers nothing, and absent on an inbound message whose target we cannot match to a message we hold, which is the case for one sent before this workspace started recording them or one already past the 15-day window we keep provider ids for.
     * 
     *
     * @return string|null
     */
    public function getInReplyToMessageId(): ?string
    {
        return $this->inReplyToMessageId;
    }
    /**
     * The message this one answers. On an inbound message it is what WhatsApp reports as the reply's target: a tap on a button or a list row, and equally a text or media message the contact sent as a quoted reply. An outbound message echoes the `in_reply_to_message_id` it was sent with. Absent when the message answers nothing, and absent on an inbound message whose target we cannot match to a message we hold, which is the case for one sent before this workspace started recording them or one already past the 15-day window we keep provider ids for.
     *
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
     * The Click-to-WhatsApp ad or post the contact tapped before sending this message. Present only on the inbound message sent from it. Later messages in the conversation have none, and another tap sends a new one.
     * 
     *
     * @return WhatsAppMessageReferral|null
     */
    public function getReferral(): ?WhatsAppMessageReferral
    {
        return $this->referral;
    }
    /**
     * The Click-to-WhatsApp ad or post the contact tapped before sending this message. Present only on the inbound message sent from it. Later messages in the conversation have none, and another tap sends a new one.
     *
     * @param WhatsAppMessageReferral|WhatsAppReferral|array|null $referral
     *
     * @return self
     */
    public function setReferral($referral): self
    {
        $this->initialized['referral'] = true;
        $this->referral = \MessageBird\Core\ModelWrapper::normalize($referral, WhatsAppMessageReferral::class);
        return $this;
    }
    /**
     * What the contact answered, on a message responding to an interactive message, a template's quick-reply button or a request for permission to call. Inbound only.
     * 
     *
     * @return WhatsAppMessageInteractiveReply|null
     */
    public function getInteractiveReply(): ?WhatsAppMessageInteractiveReply
    {
        return $this->interactiveReply;
    }
    /**
     * What the contact answered, on a message responding to an interactive message, a template's quick-reply button or a request for permission to call. Inbound only.
     *
     * @param WhatsAppMessageInteractiveReply|WhatsAppInteractiveReply|array|null $interactiveReply
     *
     * @return self
     */
    public function setInteractiveReply($interactiveReply): self
    {
        $this->initialized['interactiveReply'] = true;
        $this->interactiveReply = \MessageBird\Core\ModelWrapper::normalize($interactiveReply, WhatsAppMessageInteractiveReply::class);
        return $this;
    }
    /**
     * Set when a message that did not come from a Bird send carries content we do not model, naming the WhatsApp content type so the message is not silently empty. Never on a message sent through Bird.
     * 
     *
     * @return WhatsAppMessageUnsupported|null
     */
    public function getUnsupported(): ?WhatsAppMessageUnsupported
    {
        return $this->unsupported;
    }
    /**
     * Set when a message that did not come from a Bird send carries content we do not model, naming the WhatsApp content type so the message is not silently empty. Never on a message sent through Bird.
     *
     * @param WhatsAppMessageUnsupported|WhatsAppUnsupported|array|null $unsupported
     *
     * @return self
     */
    public function setUnsupported($unsupported): self
    {
        $this->initialized['unsupported'] = true;
        $this->unsupported = \MessageBird\Core\ModelWrapper::normalize($unsupported, WhatsAppMessageUnsupported::class);
        return $this;
    }
    /**
     * Emoji reactions standing on this message right now, one per sender. Absent when the message has none. A reaction that was replaced by a different emoji, or taken back, is not listed; the message's reaction log keeps that history. WhatsApp accepts a reaction on a message up to 30 days old, and we keep provider ids for 15, so a reaction placed on a message older than that cannot be matched to it and does not appear here.
     * 
     *
     * @return list<WhatsAppReaction>|null
     */
    public function getReactions(): ?array
    {
        return $this->reactions;
    }
    /**
     * Emoji reactions standing on this message right now, one per sender. Absent when the message has none. A reaction that was replaced by a different emoji, or taken back, is not listed; the message's reaction log keeps that history. WhatsApp accepts a reaction on a message up to 30 days old, and we keep provider ids for 15, so a reaction placed on a message older than that cannot be matched to it and does not appear here.
     *
     * @param list<WhatsAppReaction>|null $reactions
     *
     * @return self
     */
    public function setReactions(?array $reactions): self
    {
        $this->initialized['reactions'] = true;
        $this->reactions = $reactions;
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
     * Where the message came from when it did not come through Bird live. Absent when your workspace sent the message through Bird, or the contact sent it to Bird.
     * 
     *
     * @return string|null
     */
    public function getOrigin(): ?string
    {
        return $this->origin;
    }
    /**
     * Where the message came from when it did not come through Bird live. Absent when your workspace sent the message through Bird, or the contact sent it to Bird.
     *
     * @param string|null $origin
     *
     * @return self
     */
    public function setOrigin(?string $origin): self
    {
        $this->initialized['origin'] = true;
        $this->origin = $origin;
        return $this;
    }
    /**
     * How many recipients a group send was addressed to, taken when the send
     * was accepted. It is the group's membership at that moment, not its
     * membership now: someone joining through the invite link while the message
     * is in flight does not receive it and does not change this count.
     * 
     * Absent on a one-to-one message, along with `delivered_count` and
     * `read_count`. A message with one recipient has no fan-out to report, and
     * its delivery is what `status`, `delivered_at` and `read_at` already say.
     * Absent for the same reason on a group message sent before Bird recorded
     * the count, and on a send to a group nobody had joined yet: there is no
     * denominator to report, and none can be recovered after the fact, since
     * membership has moved on. `to.group_id` is what tells a group message from
     * a one-to-one one in every case, including those two. With no denominator
     * to resolve against, `status` is read as stored, the way a one-to-one
     * message's is: it reaches `sent` when the message is handed to WhatsApp and
     * stops there, because delivery is confirmed per participant and a send with
     * no participants collects no confirmations.
     * 
     * It is also the denominator `status` is resolved against: on a group
     * message `status` reports the furthest point *every* recipient has
     * reached, so it turns `delivered` only once `delivered_count` equals this
     * number, and stays `sent` while some have confirmed and others have not.
     * `failed` and `rejected` are never per recipient: there is one hand-off to
     * the WhatsApp network and one way for that to be refused. `delivered_at`
     * and `read_at` are the first recipient's, not the last.
     * 
     *
     * @return int|null
     */
    public function getRecipientCount(): ?int
    {
        return $this->recipientCount;
    }
    /**
    * How many recipients a group send was addressed to, taken when the send
    was accepted. It is the group's membership at that moment, not its
    membership now: someone joining through the invite link while the message
    is in flight does not receive it and does not change this count.
    
    Absent on a one-to-one message, along with `delivered_count` and
    `read_count`. A message with one recipient has no fan-out to report, and
    its delivery is what `status`, `delivered_at` and `read_at` already say.
    Absent for the same reason on a group message sent before Bird recorded
    the count, and on a send to a group nobody had joined yet: there is no
    denominator to report, and none can be recovered after the fact, since
    membership has moved on. `to.group_id` is what tells a group message from
    a one-to-one one in every case, including those two. With no denominator
    to resolve against, `status` is read as stored, the way a one-to-one
    message's is: it reaches `sent` when the message is handed to WhatsApp and
    stops there, because delivery is confirmed per participant and a send with
    no participants collects no confirmations.
    
    It is also the denominator `status` is resolved against: on a group
    message `status` reports the furthest point *every* recipient has
    reached, so it turns `delivered` only once `delivered_count` equals this
    number, and stays `sent` while some have confirmed and others have not.
    `failed` and `rejected` are never per recipient: there is one hand-off to
    the WhatsApp network and one way for that to be refused. `delivered_at`
    and `read_at` are the first recipient's, not the last.
    
    *
    * @param int|null $recipientCount
    *
    * @return self
    */
    public function setRecipientCount(?int $recipientCount): self
    {
        $this->initialized['recipientCount'] = true;
        $this->recipientCount = $recipientCount;
        return $this;
    }
    /**
     * How many of the `recipient_count` recipients WhatsApp has confirmed the
     * message reached. A recipient who reported only a read counts here too:
     * WhatsApp skips the delivery receipt when someone is already looking at
     * the chat, so waiting for one would leave that person uncounted for ever.
     * 
     * Absent on a one-to-one message, which has no fan-out to count, and on a
     * group message with no `recipient_count` to count against.
     * 
     *
     * @return int|null
     */
    public function getDeliveredCount(): ?int
    {
        return $this->deliveredCount;
    }
    /**
    * How many of the `recipient_count` recipients WhatsApp has confirmed the
    message reached. A recipient who reported only a read counts here too:
    WhatsApp skips the delivery receipt when someone is already looking at
    the chat, so waiting for one would leave that person uncounted for ever.
    
    Absent on a one-to-one message, which has no fan-out to count, and on a
    group message with no `recipient_count` to count against.
    
    *
    * @param int|null $deliveredCount
    *
    * @return self
    */
    public function setDeliveredCount(?int $deliveredCount): self
    {
        $this->initialized['deliveredCount'] = true;
        $this->deliveredCount = $deliveredCount;
        return $this;
    }
    /**
     * How many of the `recipient_count` recipients have opened the message.
     * Read receipts do not move `status`, which has no `read` value; they
     * surface here and in `read_at`.
     * 
     * Absent on a one-to-one message, which has no fan-out to count, and on a
     * group message with no `recipient_count` to count against.
     * 
     *
     * @return int|null
     */
    public function getReadCount(): ?int
    {
        return $this->readCount;
    }
    /**
    * How many of the `recipient_count` recipients have opened the message.
    Read receipts do not move `status`, which has no `read` value; they
    surface here and in `read_at`.
    
    Absent on a one-to-one message, which has no fan-out to count, and on a
    group message with no `recipient_count` to count against.
    
    *
    * @param int|null $readCount
    *
    * @return self
    */
    public function setReadCount(?int $readCount): self
    {
        $this->initialized['readCount'] = true;
        $this->readCount = $readCount;
        return $this;
    }
    /**
     * Failure detail for a message that could not be delivered or was rejected.
     *
     * @return WhatsAppError|null
     */
    public function getLastError(): ?WhatsAppError
    {
        return $this->lastError;
    }
    /**
     * Failure detail for a message that could not be delivered or was rejected.
     *
     * @param WhatsAppError|null $lastError
     *
     * @return self
     */
    public function setLastError(?WhatsAppError $lastError): self
    {
        $this->initialized['lastError'] = true;
        $this->lastError = $lastError;
        return $this;
    }
    /**
     * When the message was accepted for delivery.
     *
     * @return \DateTime|null
     */
    public function getCreatedAt(): ?\DateTime
    {
        return $this->createdAt;
    }
    /**
     * When the message was accepted for delivery.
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
     * When the message was handed to the WhatsApp network. Null until then.
     *
     * @return \DateTime|null
     */
    public function getSentAt(): ?\DateTime
    {
        return $this->sentAt;
    }
    /**
     * When the message was handed to the WhatsApp network. Null until then.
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
    /**
     * When the message was read. On an outbound message this is the recipient opening it. On an inbound one it is when Bird acknowledged the message to WhatsApp for the business, which a read receipt sets. Null until then.
     * 
     *
     * @return \DateTime|null
     */
    public function getReadAt(): ?\DateTime
    {
        return $this->readAt;
    }
    /**
     * When the message was read. On an outbound message this is the recipient opening it. On an inbound one it is when Bird acknowledged the message to WhatsApp for the business, which a read receipt sets. Null until then.
     *
     * @param \DateTime|null $readAt
     *
     * @return self
     */
    public function setReadAt(?\DateTime $readAt): self
    {
        $this->initialized['readAt'] = true;
        $this->readAt = $readAt;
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
     * Arbitrary JSON metadata stored on the message.
     *
     * @return array<string, mixed>|null
     */
    public function getMetadata(): ?iterable
    {
        return $this->metadata;
    }
    /**
     * Arbitrary JSON metadata stored on the message.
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
}
