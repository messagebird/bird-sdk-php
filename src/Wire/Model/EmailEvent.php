<?php

namespace MessageBird\Wire\Model;

class EmailEvent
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
     * Event ID.
     *
     * @var string|null
     */
    protected $id;
    /**
     * Type of an event in a message's per-recipient delivery timeline.
     * 
     * - `email.scheduled`: We accepted a send scheduled for a future time. Fires once for each message regardless of its recipient count.
     * - `email.accepted`: We accepted the send and are getting ready to deliver it. Fires once per requested recipient.
     * - `email.processed`: We queued the message for delivery to the recipient's mail server.
     * - `email.deferred`: The recipient's mail server temporarily refused the message. Delivery remains pending and is retried. Can fire more than once per recipient.
     * - `email.delivered`: The recipient's mail server accepted the message.
     * - `email.bounced`: Delivery permanently failed at the recipient's mail server.
     * - `email.out_of_band_bounce`: A bounce notification arrived after the message had already been accepted for delivery.
     * - `email.rejected`: We stopped sending the message, for example because the recipient is suppressed.
     * - `email.canceled`: A scheduled send was canceled before it fired. Fires once for each message regardless of its recipient count.
     * - `email.opened`: The recipient opened the message. Can fire more than once per recipient.
     * - `email.clicked`: The recipient clicked a tracked link in the message. Can fire more than once per recipient.
     * - `email.unsubscribed`: The recipient opted out of all marketing emails through a tracked unsubscribe link in the message.
     * - `email.topic_unsubscribed`: The recipient opted out of a specific email topic through the hosted unsubscribe page or one-click topic unsubscribe.
     * - `email.list_unsubscribed`: The recipient opted out of all marketing emails through the one-click unsubscribe control in their mail client.
     * - `email.complained`: The recipient reported the message as spam through their mailbox provider.
     * 
     * We can add new event types to this list over time, so treat a value you do not recognize as a new type rather than as an error.
     * 
     *
     * @var string|null
     */
    protected $type;
    /**
     * When this event occurred.
     *
     * @var \DateTime|null
     */
    protected $occurredAt;
    /**
     * @var string|null
     */
    protected $recipientId;
    /**
     * The broadcast stored on this event, so you can attribute engagement to the broadcast without an extra lookup. Null when the send was not part of a broadcast or the event carried no broadcast. An opt-out Bird records itself can recover the broadcast from the recipient's stored send even when the unsubscribe link named none, so it can name a broadcast where the webhook event reported null. Current servers always include the field.
     * 
     *
     * @var string|null
     */
    protected $broadcastId;
    /**
     * Bounce classification. Present on `email.bounced`, `email.out_of_band_bounce`, and
     * `email.deferred` events.
     * 
     * - `hard`: a permanent failure (invalid address or non-existent domain).
     * - `soft`: a transient failure (mailbox full or server temporarily unavailable).
     * - `block`: the receiving mail server blocked the sending IP for reputation reasons.
     * - `admin`: an administrative refusal (relaying denied or blocklisted domain).
     * - `undetermined`: the receiving server's response is ambiguous.
     * 
     *
     * @var string|null
     */
    protected $bounceType;
    /**
     * A more detailed numeric bounce code, useful for telling apart failures that share the same `bounce_type`. For example, a DNS failure and a spam block can both come through as `bounce_type: soft` or `bounce_type: block`; this field tells you which one actually happened. Present on `email.bounced`, `email.out_of_band_bounce`, and `email.deferred` events.
     * 
     *
     * @var int|null
     */
    protected $bounceClass;
    /**
     * SMTP status code returned by the receiving mail server. Present on `email.bounced` and `email.deferred` events.
     * 
     *
     * @var string|null
     */
    protected $bounceCode;
    /**
     * The bounce reason, in plain language, as reported by the mail server. Present on `email.bounced` and `email.deferred` events.
     *
     * @var string|null
     */
    protected $bounceDescription;
    /**
     * Specific cause of rejection. Present on `email.rejected` events only.
     * 
     * - `recipient_suppressed`: The recipient is on the workspace suppression list.
     * - `transmission_failed`: Transmission to the email provider failed or was never confirmed.
     * - `generation_failure`: The message could not be built for delivery, because of a template or content issue.
     * - `policy_rejection`: The message was refused by sending policy.
     * - `domain_unverified`: The sending domain was not verified.
     * - `quota_exceeded`: The organization's send quota was reached.
     * - `recipient_not_allowed`: This recipient was not allowed for this send. For a send from the shared onboarding domain, every recipient has to be a verified member of the workspace.
     * - `workspace_suspended`: The workspace is suspended, so sending this mail was stopped and it will not be sent after reactivation. Contact Bird support to reactivate the workspace.
     * - `topic_unsubscribed`: The recipient unsubscribed from this email's topic.
     * - `topic_not_subscribed`: This email's topic defaults to `unsubscribed`. The recipient has not subscribed to it.
     * 
     *
     * @var string|null
     */
    protected $rejectionReason;
    /**
     * The IP address used to send this message. Useful for spotting a deliverability problem that is tied to one specific sending IP rather than affecting all of them. Present on `email.delivered`, `email.bounced`, `email.out_of_band_bounce`, and `email.deferred` events.
     * 
     *
     * @var string|null
     */
    protected $sendingIp;
    /**
     * The recipient mailbox provider, as a lowercased classifier bucket (e.g. `gmail`, `yahoo`, `microsoft`, `apple`). Present on `email.processed`, `email.delivered`, `email.complained`, `email.bounced`, `email.out_of_band_bounce`, `email.deferred`, `email.rejected`, `email.unsubscribed`, `email.list_unsubscribed`, `email.opened`, and `email.clicked` events when the receiving mail system could be classified; null when it could not.
     * 
     *
     * @var string|null
     */
    protected $mailboxProvider;
    /**
     * The provider region, as reported by the receiving mail system (for example `NA`, `EU`, `APAC`). The set is open and provider-specific. Present on `email.processed`, `email.delivered`, `email.complained`, `email.bounced`, `email.out_of_band_bounce`, `email.deferred`, `email.rejected`, `email.unsubscribed`, `email.list_unsubscribed`, `email.opened`, and `email.clicked` events when reported; null otherwise.
     * 
     *
     * @var string|null
     */
    protected $mailboxProviderRegion;
    /**
     * True when an inbox privacy feature such as Apple Mail Privacy Protection fetched the tracking pixel automatically rather than a person opening the message. Gmail usually loads images through its image proxy when the message is opened, and those opens report false. Gmail can also prefetch images before the message is displayed, and those opens report true when identified. Present on `email.opened` events only, and absent when the open was not classified; the `email.opened` webhook sends null for the same open. Skipping opens where this is true excludes known automated fetches only: an open without this field passes that filter, and false does not prove a person opened the message. To match Bird's open rate, drop opens where this is true, then count distinct recipients.
     * 
     *
     * @var bool|null
     */
    protected $isPrefetched;
    /**
     * The clicked URL. Present on `email.clicked` events, and on `email.unsubscribed` events when the recipient unsubscribed through a link in the message.
     *
     * @var string|null
     */
    protected $url;
    /**
     * The clicked link's own name, when the link in the message carried one, so a click can be reported by what the link said rather than where it pointed. Absent when the link had no name. Appears alongside `url` on `email.clicked` events, and on `email.unsubscribed` events when the recipient unsubscribed through a link.
     *
     * @var string|null
     */
    protected $linkName;
    /**
     * ISO 3166-1 alpha-2 country code derived from the client IP. Present on `email.opened` and `email.clicked` events when available.
     *
     * @var string|null
     */
    protected $country;
    /**
     * Client IP address (IPv4 or IPv6). Present on `email.opened` and `email.clicked` events when available.
     *
     * @var string|null
     */
    protected $ipAddress;
    /**
     * Client user-agent string. Present on `email.opened` and `email.clicked` events when available.
     *
     * @var string|null
     */
    protected $userAgent;
    /**
     * The email topic recorded on this event (for example on `email.topic_unsubscribed` or a topic-scoped send event), or `null` when not topic-scoped.
     *
     * @var string|null
     */
    protected $topicId;
    /**
     * Event ID.
     *
     * @return string|null
     */
    public function getId(): ?string
    {
        return $this->id;
    }
    /**
     * Event ID.
     *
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
     * Type of an event in a message's per-recipient delivery timeline.
     * 
     * - `email.scheduled`: We accepted a send scheduled for a future time. Fires once for each message regardless of its recipient count.
     * - `email.accepted`: We accepted the send and are getting ready to deliver it. Fires once per requested recipient.
     * - `email.processed`: We queued the message for delivery to the recipient's mail server.
     * - `email.deferred`: The recipient's mail server temporarily refused the message. Delivery remains pending and is retried. Can fire more than once per recipient.
     * - `email.delivered`: The recipient's mail server accepted the message.
     * - `email.bounced`: Delivery permanently failed at the recipient's mail server.
     * - `email.out_of_band_bounce`: A bounce notification arrived after the message had already been accepted for delivery.
     * - `email.rejected`: We stopped sending the message, for example because the recipient is suppressed.
     * - `email.canceled`: A scheduled send was canceled before it fired. Fires once for each message regardless of its recipient count.
     * - `email.opened`: The recipient opened the message. Can fire more than once per recipient.
     * - `email.clicked`: The recipient clicked a tracked link in the message. Can fire more than once per recipient.
     * - `email.unsubscribed`: The recipient opted out of all marketing emails through a tracked unsubscribe link in the message.
     * - `email.topic_unsubscribed`: The recipient opted out of a specific email topic through the hosted unsubscribe page or one-click topic unsubscribe.
     * - `email.list_unsubscribed`: The recipient opted out of all marketing emails through the one-click unsubscribe control in their mail client.
     * - `email.complained`: The recipient reported the message as spam through their mailbox provider.
     * 
     * We can add new event types to this list over time, so treat a value you do not recognize as a new type rather than as an error.
     * 
     *
     * @return string|null
     */
    public function getType(): ?string
    {
        return $this->type;
    }
    /**
    * Type of an event in a message's per-recipient delivery timeline.
    
    - `email.scheduled`: We accepted a send scheduled for a future time. Fires once for each message regardless of its recipient count.
    - `email.accepted`: We accepted the send and are getting ready to deliver it. Fires once per requested recipient.
    - `email.processed`: We queued the message for delivery to the recipient's mail server.
    - `email.deferred`: The recipient's mail server temporarily refused the message. Delivery remains pending and is retried. Can fire more than once per recipient.
    - `email.delivered`: The recipient's mail server accepted the message.
    - `email.bounced`: Delivery permanently failed at the recipient's mail server.
    - `email.out_of_band_bounce`: A bounce notification arrived after the message had already been accepted for delivery.
    - `email.rejected`: We stopped sending the message, for example because the recipient is suppressed.
    - `email.canceled`: A scheduled send was canceled before it fired. Fires once for each message regardless of its recipient count.
    - `email.opened`: The recipient opened the message. Can fire more than once per recipient.
    - `email.clicked`: The recipient clicked a tracked link in the message. Can fire more than once per recipient.
    - `email.unsubscribed`: The recipient opted out of all marketing emails through a tracked unsubscribe link in the message.
    - `email.topic_unsubscribed`: The recipient opted out of a specific email topic through the hosted unsubscribe page or one-click topic unsubscribe.
    - `email.list_unsubscribed`: The recipient opted out of all marketing emails through the one-click unsubscribe control in their mail client.
    - `email.complained`: The recipient reported the message as spam through their mailbox provider.
    
    We can add new event types to this list over time, so treat a value you do not recognize as a new type rather than as an error.
    
    *
    * @param string|null $type
    *
    * @return self
    */
    public function setType(?string $type): self
    {
        $this->initialized['type'] = true;
        $this->type = $type;
        return $this;
    }
    /**
     * When this event occurred.
     *
     * @return \DateTime|null
     */
    public function getOccurredAt(): ?\DateTime
    {
        return $this->occurredAt;
    }
    /**
     * When this event occurred.
     *
     * @param \DateTime|null $occurredAt
     *
     * @return self
     */
    public function setOccurredAt(?\DateTime $occurredAt): self
    {
        $this->initialized['occurredAt'] = true;
        $this->occurredAt = $occurredAt;
        return $this;
    }
    /**
     * @return string|null
     */
    public function getRecipientId(): ?string
    {
        return $this->recipientId;
    }
    /**
     * @param string|null $recipientId
     *
     * @return self
     */
    public function setRecipientId(?string $recipientId): self
    {
        $this->initialized['recipientId'] = true;
        $this->recipientId = $recipientId;
        return $this;
    }
    /**
     * The broadcast stored on this event, so you can attribute engagement to the broadcast without an extra lookup. Null when the send was not part of a broadcast or the event carried no broadcast. An opt-out Bird records itself can recover the broadcast from the recipient's stored send even when the unsubscribe link named none, so it can name a broadcast where the webhook event reported null. Current servers always include the field.
     * 
     *
     * @return string|null
     */
    public function getBroadcastId(): ?string
    {
        return $this->broadcastId;
    }
    /**
     * The broadcast stored on this event, so you can attribute engagement to the broadcast without an extra lookup. Null when the send was not part of a broadcast or the event carried no broadcast. An opt-out Bird records itself can recover the broadcast from the recipient's stored send even when the unsubscribe link named none, so it can name a broadcast where the webhook event reported null. Current servers always include the field.
     *
     * @param string|null $broadcastId
     *
     * @return self
     */
    public function setBroadcastId(?string $broadcastId): self
    {
        $this->initialized['broadcastId'] = true;
        $this->broadcastId = $broadcastId;
        return $this;
    }
    /**
     * Bounce classification. Present on `email.bounced`, `email.out_of_band_bounce`, and
     * `email.deferred` events.
     * 
     * - `hard`: a permanent failure (invalid address or non-existent domain).
     * - `soft`: a transient failure (mailbox full or server temporarily unavailable).
     * - `block`: the receiving mail server blocked the sending IP for reputation reasons.
     * - `admin`: an administrative refusal (relaying denied or blocklisted domain).
     * - `undetermined`: the receiving server's response is ambiguous.
     * 
     *
     * @return string|null
     */
    public function getBounceType(): ?string
    {
        return $this->bounceType;
    }
    /**
    * Bounce classification. Present on `email.bounced`, `email.out_of_band_bounce`, and
    `email.deferred` events.
    
    - `hard`: a permanent failure (invalid address or non-existent domain).
    - `soft`: a transient failure (mailbox full or server temporarily unavailable).
    - `block`: the receiving mail server blocked the sending IP for reputation reasons.
    - `admin`: an administrative refusal (relaying denied or blocklisted domain).
    - `undetermined`: the receiving server's response is ambiguous.
    
    *
    * @param string|null $bounceType
    *
    * @return self
    */
    public function setBounceType(?string $bounceType): self
    {
        $this->initialized['bounceType'] = true;
        $this->bounceType = $bounceType;
        return $this;
    }
    /**
     * A more detailed numeric bounce code, useful for telling apart failures that share the same `bounce_type`. For example, a DNS failure and a spam block can both come through as `bounce_type: soft` or `bounce_type: block`; this field tells you which one actually happened. Present on `email.bounced`, `email.out_of_band_bounce`, and `email.deferred` events.
     * 
     *
     * @return int|null
     */
    public function getBounceClass(): ?int
    {
        return $this->bounceClass;
    }
    /**
     * A more detailed numeric bounce code, useful for telling apart failures that share the same `bounce_type`. For example, a DNS failure and a spam block can both come through as `bounce_type: soft` or `bounce_type: block`; this field tells you which one actually happened. Present on `email.bounced`, `email.out_of_band_bounce`, and `email.deferred` events.
     *
     * @param int|null $bounceClass
     *
     * @return self
     */
    public function setBounceClass(?int $bounceClass): self
    {
        $this->initialized['bounceClass'] = true;
        $this->bounceClass = $bounceClass;
        return $this;
    }
    /**
     * SMTP status code returned by the receiving mail server. Present on `email.bounced` and `email.deferred` events.
     * 
     *
     * @return string|null
     */
    public function getBounceCode(): ?string
    {
        return $this->bounceCode;
    }
    /**
     * SMTP status code returned by the receiving mail server. Present on `email.bounced` and `email.deferred` events.
     *
     * @param string|null $bounceCode
     *
     * @return self
     */
    public function setBounceCode(?string $bounceCode): self
    {
        $this->initialized['bounceCode'] = true;
        $this->bounceCode = $bounceCode;
        return $this;
    }
    /**
     * The bounce reason, in plain language, as reported by the mail server. Present on `email.bounced` and `email.deferred` events.
     *
     * @return string|null
     */
    public function getBounceDescription(): ?string
    {
        return $this->bounceDescription;
    }
    /**
     * The bounce reason, in plain language, as reported by the mail server. Present on `email.bounced` and `email.deferred` events.
     *
     * @param string|null $bounceDescription
     *
     * @return self
     */
    public function setBounceDescription(?string $bounceDescription): self
    {
        $this->initialized['bounceDescription'] = true;
        $this->bounceDescription = $bounceDescription;
        return $this;
    }
    /**
     * Specific cause of rejection. Present on `email.rejected` events only.
     * 
     * - `recipient_suppressed`: The recipient is on the workspace suppression list.
     * - `transmission_failed`: Transmission to the email provider failed or was never confirmed.
     * - `generation_failure`: The message could not be built for delivery, because of a template or content issue.
     * - `policy_rejection`: The message was refused by sending policy.
     * - `domain_unverified`: The sending domain was not verified.
     * - `quota_exceeded`: The organization's send quota was reached.
     * - `recipient_not_allowed`: This recipient was not allowed for this send. For a send from the shared onboarding domain, every recipient has to be a verified member of the workspace.
     * - `workspace_suspended`: The workspace is suspended, so sending this mail was stopped and it will not be sent after reactivation. Contact Bird support to reactivate the workspace.
     * - `topic_unsubscribed`: The recipient unsubscribed from this email's topic.
     * - `topic_not_subscribed`: This email's topic defaults to `unsubscribed`. The recipient has not subscribed to it.
     * 
     *
     * @return string|null
     */
    public function getRejectionReason(): ?string
    {
        return $this->rejectionReason;
    }
    /**
    * Specific cause of rejection. Present on `email.rejected` events only.
    
    - `recipient_suppressed`: The recipient is on the workspace suppression list.
    - `transmission_failed`: Transmission to the email provider failed or was never confirmed.
    - `generation_failure`: The message could not be built for delivery, because of a template or content issue.
    - `policy_rejection`: The message was refused by sending policy.
    - `domain_unverified`: The sending domain was not verified.
    - `quota_exceeded`: The organization's send quota was reached.
    - `recipient_not_allowed`: This recipient was not allowed for this send. For a send from the shared onboarding domain, every recipient has to be a verified member of the workspace.
    - `workspace_suspended`: The workspace is suspended, so sending this mail was stopped and it will not be sent after reactivation. Contact Bird support to reactivate the workspace.
    - `topic_unsubscribed`: The recipient unsubscribed from this email's topic.
    - `topic_not_subscribed`: This email's topic defaults to `unsubscribed`. The recipient has not subscribed to it.
    
    *
    * @param string|null $rejectionReason
    *
    * @return self
    */
    public function setRejectionReason(?string $rejectionReason): self
    {
        $this->initialized['rejectionReason'] = true;
        $this->rejectionReason = $rejectionReason;
        return $this;
    }
    /**
     * The IP address used to send this message. Useful for spotting a deliverability problem that is tied to one specific sending IP rather than affecting all of them. Present on `email.delivered`, `email.bounced`, `email.out_of_band_bounce`, and `email.deferred` events.
     * 
     *
     * @return string|null
     */
    public function getSendingIp(): ?string
    {
        return $this->sendingIp;
    }
    /**
     * The IP address used to send this message. Useful for spotting a deliverability problem that is tied to one specific sending IP rather than affecting all of them. Present on `email.delivered`, `email.bounced`, `email.out_of_band_bounce`, and `email.deferred` events.
     *
     * @param string|null $sendingIp
     *
     * @return self
     */
    public function setSendingIp(?string $sendingIp): self
    {
        $this->initialized['sendingIp'] = true;
        $this->sendingIp = $sendingIp;
        return $this;
    }
    /**
     * The recipient mailbox provider, as a lowercased classifier bucket (e.g. `gmail`, `yahoo`, `microsoft`, `apple`). Present on `email.processed`, `email.delivered`, `email.complained`, `email.bounced`, `email.out_of_band_bounce`, `email.deferred`, `email.rejected`, `email.unsubscribed`, `email.list_unsubscribed`, `email.opened`, and `email.clicked` events when the receiving mail system could be classified; null when it could not.
     * 
     *
     * @return string|null
     */
    public function getMailboxProvider(): ?string
    {
        return $this->mailboxProvider;
    }
    /**
     * The recipient mailbox provider, as a lowercased classifier bucket (e.g. `gmail`, `yahoo`, `microsoft`, `apple`). Present on `email.processed`, `email.delivered`, `email.complained`, `email.bounced`, `email.out_of_band_bounce`, `email.deferred`, `email.rejected`, `email.unsubscribed`, `email.list_unsubscribed`, `email.opened`, and `email.clicked` events when the receiving mail system could be classified; null when it could not.
     *
     * @param string|null $mailboxProvider
     *
     * @return self
     */
    public function setMailboxProvider(?string $mailboxProvider): self
    {
        $this->initialized['mailboxProvider'] = true;
        $this->mailboxProvider = $mailboxProvider;
        return $this;
    }
    /**
     * The provider region, as reported by the receiving mail system (for example `NA`, `EU`, `APAC`). The set is open and provider-specific. Present on `email.processed`, `email.delivered`, `email.complained`, `email.bounced`, `email.out_of_band_bounce`, `email.deferred`, `email.rejected`, `email.unsubscribed`, `email.list_unsubscribed`, `email.opened`, and `email.clicked` events when reported; null otherwise.
     * 
     *
     * @return string|null
     */
    public function getMailboxProviderRegion(): ?string
    {
        return $this->mailboxProviderRegion;
    }
    /**
     * The provider region, as reported by the receiving mail system (for example `NA`, `EU`, `APAC`). The set is open and provider-specific. Present on `email.processed`, `email.delivered`, `email.complained`, `email.bounced`, `email.out_of_band_bounce`, `email.deferred`, `email.rejected`, `email.unsubscribed`, `email.list_unsubscribed`, `email.opened`, and `email.clicked` events when reported; null otherwise.
     *
     * @param string|null $mailboxProviderRegion
     *
     * @return self
     */
    public function setMailboxProviderRegion(?string $mailboxProviderRegion): self
    {
        $this->initialized['mailboxProviderRegion'] = true;
        $this->mailboxProviderRegion = $mailboxProviderRegion;
        return $this;
    }
    /**
     * True when an inbox privacy feature such as Apple Mail Privacy Protection fetched the tracking pixel automatically rather than a person opening the message. Gmail usually loads images through its image proxy when the message is opened, and those opens report false. Gmail can also prefetch images before the message is displayed, and those opens report true when identified. Present on `email.opened` events only, and absent when the open was not classified; the `email.opened` webhook sends null for the same open. Skipping opens where this is true excludes known automated fetches only: an open without this field passes that filter, and false does not prove a person opened the message. To match Bird's open rate, drop opens where this is true, then count distinct recipients.
     * 
     *
     * @return bool|null
     */
    public function getIsPrefetched(): ?bool
    {
        return $this->isPrefetched;
    }
    /**
     * True when an inbox privacy feature such as Apple Mail Privacy Protection fetched the tracking pixel automatically rather than a person opening the message. Gmail usually loads images through its image proxy when the message is opened, and those opens report false. Gmail can also prefetch images before the message is displayed, and those opens report true when identified. Present on `email.opened` events only, and absent when the open was not classified; the `email.opened` webhook sends null for the same open. Skipping opens where this is true excludes known automated fetches only: an open without this field passes that filter, and false does not prove a person opened the message. To match Bird's open rate, drop opens where this is true, then count distinct recipients.
     *
     * @param bool|null $isPrefetched
     *
     * @return self
     */
    public function setIsPrefetched(?bool $isPrefetched): self
    {
        $this->initialized['isPrefetched'] = true;
        $this->isPrefetched = $isPrefetched;
        return $this;
    }
    /**
     * The clicked URL. Present on `email.clicked` events, and on `email.unsubscribed` events when the recipient unsubscribed through a link in the message.
     *
     * @return string|null
     */
    public function getUrl(): ?string
    {
        return $this->url;
    }
    /**
     * The clicked URL. Present on `email.clicked` events, and on `email.unsubscribed` events when the recipient unsubscribed through a link in the message.
     *
     * @param string|null $url
     *
     * @return self
     */
    public function setUrl(?string $url): self
    {
        $this->initialized['url'] = true;
        $this->url = $url;
        return $this;
    }
    /**
     * The clicked link's own name, when the link in the message carried one, so a click can be reported by what the link said rather than where it pointed. Absent when the link had no name. Appears alongside `url` on `email.clicked` events, and on `email.unsubscribed` events when the recipient unsubscribed through a link.
     *
     * @return string|null
     */
    public function getLinkName(): ?string
    {
        return $this->linkName;
    }
    /**
     * The clicked link's own name, when the link in the message carried one, so a click can be reported by what the link said rather than where it pointed. Absent when the link had no name. Appears alongside `url` on `email.clicked` events, and on `email.unsubscribed` events when the recipient unsubscribed through a link.
     *
     * @param string|null $linkName
     *
     * @return self
     */
    public function setLinkName(?string $linkName): self
    {
        $this->initialized['linkName'] = true;
        $this->linkName = $linkName;
        return $this;
    }
    /**
     * ISO 3166-1 alpha-2 country code derived from the client IP. Present on `email.opened` and `email.clicked` events when available.
     *
     * @return string|null
     */
    public function getCountry(): ?string
    {
        return $this->country;
    }
    /**
     * ISO 3166-1 alpha-2 country code derived from the client IP. Present on `email.opened` and `email.clicked` events when available.
     *
     * @param string|null $country
     *
     * @return self
     */
    public function setCountry(?string $country): self
    {
        $this->initialized['country'] = true;
        $this->country = $country;
        return $this;
    }
    /**
     * Client IP address (IPv4 or IPv6). Present on `email.opened` and `email.clicked` events when available.
     *
     * @return string|null
     */
    public function getIpAddress(): ?string
    {
        return $this->ipAddress;
    }
    /**
     * Client IP address (IPv4 or IPv6). Present on `email.opened` and `email.clicked` events when available.
     *
     * @param string|null $ipAddress
     *
     * @return self
     */
    public function setIpAddress(?string $ipAddress): self
    {
        $this->initialized['ipAddress'] = true;
        $this->ipAddress = $ipAddress;
        return $this;
    }
    /**
     * Client user-agent string. Present on `email.opened` and `email.clicked` events when available.
     *
     * @return string|null
     */
    public function getUserAgent(): ?string
    {
        return $this->userAgent;
    }
    /**
     * Client user-agent string. Present on `email.opened` and `email.clicked` events when available.
     *
     * @param string|null $userAgent
     *
     * @return self
     */
    public function setUserAgent(?string $userAgent): self
    {
        $this->initialized['userAgent'] = true;
        $this->userAgent = $userAgent;
        return $this;
    }
    /**
     * The email topic recorded on this event (for example on `email.topic_unsubscribed` or a topic-scoped send event), or `null` when not topic-scoped.
     *
     * @return string|null
     */
    public function getTopicId(): ?string
    {
        return $this->topicId;
    }
    /**
     * The email topic recorded on this event (for example on `email.topic_unsubscribed` or a topic-scoped send event), or `null` when not topic-scoped.
     *
     * @param string|null $topicId
     *
     * @return self
     */
    public function setTopicId(?string $topicId): self
    {
        $this->initialized['topicId'] = true;
        $this->topicId = $topicId;
        return $this;
    }
}
