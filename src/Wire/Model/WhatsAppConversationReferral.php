<?php

namespace MessageBird\Wire\Model;

/**
 * The newest Click-to-WhatsApp referral in the conversation, with the message it arrived on. The referral stays on the conversation after that message passes its 30-day retention, and reading the message then returns 404.
 */
class WhatsAppConversationReferral extends \ArrayObject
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
     * What the contact tapped before writing, as Meta reports it.
     * 
     * - `ad`: a Click-to-WhatsApp ad. `source_id` is the ad's ID, and `ctwa_clid` is present unless the ad ran in WhatsApp Status.
     * - `post`: a post rather than an ad. `source_id` is the post's ID, and there is no `ctwa_clid`.
     * 
     *
     * @var string|null
     */
    protected $sourceType;
    /**
     * Meta ID of the ad or post the contact tapped.
     *
     * @var string|null
     */
    protected $sourceId;
    /**
     * Link to the ad or post.
     *
     * @var string|null
     */
    protected $sourceUrl;
    /**
     * Click ID Meta issued for this tap. Each tap gets a new one. Absent for a post, and for an ad shown in WhatsApp Status.
     * 
     *
     * @var string|null
     */
    protected $ctwaClid;
    /**
     * The headline the ad or post showed.
     *
     * @var string|null
     */
    protected $headline;
    /**
     * The primary text the ad or post showed.
     *
     * @var string|null
     */
    protected $body;
    /**
     * The image or video the ad or post showed. The links are WhatsApp's own and expire, so copy the media if you need to keep it.
     * 
     *
     * @var WhatsAppReferralMedia|null
     */
    protected $media;
    /**
     * The greeting Meta showed before the contact wrote.
     *
     * @var string|null
     */
    protected $welcomeMessage;
    /**
     * A reference value Meta sends on some referrals, passed through as received. Meta has not documented its meaning.
     *
     * @var string|null
     */
    protected $ref;
    /**
     * The inbound message the referral arrived on.
     *
     * @var string|null
     */
    protected $messageId;
    /**
     * When the contact sent that message.
     *
     * @var \DateTime|null
     */
    protected $receivedAt;
    /**
     * What the contact tapped before writing, as Meta reports it.
     * 
     * - `ad`: a Click-to-WhatsApp ad. `source_id` is the ad's ID, and `ctwa_clid` is present unless the ad ran in WhatsApp Status.
     * - `post`: a post rather than an ad. `source_id` is the post's ID, and there is no `ctwa_clid`.
     * 
     *
     * @return string|null
     */
    public function getSourceType(): ?string
    {
        return $this->sourceType;
    }
    /**
    * What the contact tapped before writing, as Meta reports it.
    
    - `ad`: a Click-to-WhatsApp ad. `source_id` is the ad's ID, and `ctwa_clid` is present unless the ad ran in WhatsApp Status.
    - `post`: a post rather than an ad. `source_id` is the post's ID, and there is no `ctwa_clid`.
    
    *
    * @param string|null $sourceType
    *
    * @return self
    */
    public function setSourceType(?string $sourceType): self
    {
        $this->initialized['sourceType'] = true;
        $this->sourceType = $sourceType;
        return $this;
    }
    /**
     * Meta ID of the ad or post the contact tapped.
     *
     * @return string|null
     */
    public function getSourceId(): ?string
    {
        return $this->sourceId;
    }
    /**
     * Meta ID of the ad or post the contact tapped.
     *
     * @param string|null $sourceId
     *
     * @return self
     */
    public function setSourceId(?string $sourceId): self
    {
        $this->initialized['sourceId'] = true;
        $this->sourceId = $sourceId;
        return $this;
    }
    /**
     * Link to the ad or post.
     *
     * @return string|null
     */
    public function getSourceUrl(): ?string
    {
        return $this->sourceUrl;
    }
    /**
     * Link to the ad or post.
     *
     * @param string|null $sourceUrl
     *
     * @return self
     */
    public function setSourceUrl(?string $sourceUrl): self
    {
        $this->initialized['sourceUrl'] = true;
        $this->sourceUrl = $sourceUrl;
        return $this;
    }
    /**
     * Click ID Meta issued for this tap. Each tap gets a new one. Absent for a post, and for an ad shown in WhatsApp Status.
     * 
     *
     * @return string|null
     */
    public function getCtwaClid(): ?string
    {
        return $this->ctwaClid;
    }
    /**
     * Click ID Meta issued for this tap. Each tap gets a new one. Absent for a post, and for an ad shown in WhatsApp Status.
     *
     * @param string|null $ctwaClid
     *
     * @return self
     */
    public function setCtwaClid(?string $ctwaClid): self
    {
        $this->initialized['ctwaClid'] = true;
        $this->ctwaClid = $ctwaClid;
        return $this;
    }
    /**
     * The headline the ad or post showed.
     *
     * @return string|null
     */
    public function getHeadline(): ?string
    {
        return $this->headline;
    }
    /**
     * The headline the ad or post showed.
     *
     * @param string|null $headline
     *
     * @return self
     */
    public function setHeadline(?string $headline): self
    {
        $this->initialized['headline'] = true;
        $this->headline = $headline;
        return $this;
    }
    /**
     * The primary text the ad or post showed.
     *
     * @return string|null
     */
    public function getBody(): ?string
    {
        return $this->body;
    }
    /**
     * The primary text the ad or post showed.
     *
     * @param string|null $body
     *
     * @return self
     */
    public function setBody(?string $body): self
    {
        $this->initialized['body'] = true;
        $this->body = $body;
        return $this;
    }
    /**
     * The image or video the ad or post showed. The links are WhatsApp's own and expire, so copy the media if you need to keep it.
     * 
     *
     * @return WhatsAppReferralMedia|null
     */
    public function getMedia(): ?WhatsAppReferralMedia
    {
        return $this->media;
    }
    /**
     * The image or video the ad or post showed. The links are WhatsApp's own and expire, so copy the media if you need to keep it.
     *
     * @param WhatsAppReferralMedia|null $media
     *
     * @return self
     */
    public function setMedia(?WhatsAppReferralMedia $media): self
    {
        $this->initialized['media'] = true;
        $this->media = $media;
        return $this;
    }
    /**
     * The greeting Meta showed before the contact wrote.
     *
     * @return string|null
     */
    public function getWelcomeMessage(): ?string
    {
        return $this->welcomeMessage;
    }
    /**
     * The greeting Meta showed before the contact wrote.
     *
     * @param string|null $welcomeMessage
     *
     * @return self
     */
    public function setWelcomeMessage(?string $welcomeMessage): self
    {
        $this->initialized['welcomeMessage'] = true;
        $this->welcomeMessage = $welcomeMessage;
        return $this;
    }
    /**
     * A reference value Meta sends on some referrals, passed through as received. Meta has not documented its meaning.
     *
     * @return string|null
     */
    public function getRef(): ?string
    {
        return $this->ref;
    }
    /**
     * A reference value Meta sends on some referrals, passed through as received. Meta has not documented its meaning.
     *
     * @param string|null $ref
     *
     * @return self
     */
    public function setRef(?string $ref): self
    {
        $this->initialized['ref'] = true;
        $this->ref = $ref;
        return $this;
    }
    /**
     * The inbound message the referral arrived on.
     *
     * @return string|null
     */
    public function getMessageId(): ?string
    {
        return $this->messageId;
    }
    /**
     * The inbound message the referral arrived on.
     *
     * @param string|null $messageId
     *
     * @return self
     */
    public function setMessageId(?string $messageId): self
    {
        $this->initialized['messageId'] = true;
        $this->messageId = $messageId;
        return $this;
    }
    /**
     * When the contact sent that message.
     *
     * @return \DateTime|null
     */
    public function getReceivedAt(): ?\DateTime
    {
        return $this->receivedAt;
    }
    /**
     * When the contact sent that message.
     *
     * @param \DateTime|null $receivedAt
     *
     * @return self
     */
    public function setReceivedAt(?\DateTime $receivedAt): self
    {
        $this->initialized['receivedAt'] = true;
        $this->receivedAt = $receivedAt;
        return $this;
    }
}
