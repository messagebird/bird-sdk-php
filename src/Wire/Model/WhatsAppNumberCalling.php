<?php

namespace MessageBird\Wire\Model;

/**
 * Whether people can call this WhatsApp number, and how WhatsApp offers the call. Every number has these settings; a number that has never had calling turned on reads `enabled: false`.
 */
class WhatsAppNumberCalling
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
     * Whether calling is on. While it is off, contacts cannot call the number and calls cannot be placed from it.
     *
     * @var bool|null
     */
    protected $enabled;
    /**
     * The call button WhatsApp shows in the chat with this number and on its business profile.
     *
     * @var WhatsAppNumberCallButton|null
     */
    protected $callButton;
    /**
     * Whether WhatsApp asks a contact who called you to let you call them back.
     *
     * @var bool|null
     */
    protected $callbackPermissionPrompt;
    /**
     * When contacts can call. Outside these hours WhatsApp shows the contact your next open time and does not place the call. `null` means calls are taken at any time.
     *
     * @var WhatsAppNumberCallingCallHours|null
     */
    protected $callHours;
    /**
     * The voice number that answers and places this number's calls. Set the first time calling is turned on, and kept when it is turned off. Change where incoming calls go on that voice number in the dashboard; the voice number endpoints do not return it. `null` until Bird has set it up, which can be while `enabled` is `true`: after a `503` to a request that turned calling on, WhatsApp can have calling on with no voice number to take the calls. Send that same request again to finish the setup.
     *
     * @var string|null
     */
    protected $voiceNumberId;
    /**
     * Limits WhatsApp currently places on calling from or to this number. Empty when calls work in both directions.
     *
     * @var list<WhatsAppNumberCallingRestriction>|null
     */
    protected $restrictions;
    /**
     * Which contacts the number can call, as WhatsApp's own token, lower-cased. `allow_approved_permission_only` calls only contacts who gave permission. `allow_unless_permission_revoked` also calls contacts who have not been asked, unless they declined or later revoked permission. WhatsApp limits how many of those calls the number can place each day (`call_limit`), and offers `allow_unless_permission_revoked` only on some numbers.
     *
     * @var string|null
     */
    protected $permissionMode;
    /**
     * WhatsApp's rating of the calls this number places, from how contacts respond to them over the last 7 days. This is separate from the number's messaging `quality_rating`. `null` until we receive a rating from WhatsApp, which rates a number only once it has placed enough calls. Accept unrecognized values.
     *
     * @var string|null
     */
    protected $callQualityRating;
    /**
     * How many calls the number can place in a rolling 24 hours to contacts who have not given permission, as WhatsApp's tier token, lower-cased. Every attempt counts, including repeat calls to one contact. `tier_no_access` means none. Applies only while `permission_mode` is `allow_unless_permission_revoked`. WhatsApp starts a number at `tier_1k` and raises it over time. `null` until we receive one from WhatsApp. Accept unrecognized values.
     *
     * @var string|null
     */
    protected $callLimit;
    /**
     * Whether calling is on. While it is off, contacts cannot call the number and calls cannot be placed from it.
     *
     * @return bool|null
     */
    public function getEnabled(): ?bool
    {
        return $this->enabled;
    }
    /**
     * Whether calling is on. While it is off, contacts cannot call the number and calls cannot be placed from it.
     *
     * @param bool|null $enabled
     *
     * @return self
     */
    public function setEnabled(?bool $enabled): self
    {
        $this->initialized['enabled'] = true;
        $this->enabled = $enabled;
        return $this;
    }
    /**
     * The call button WhatsApp shows in the chat with this number and on its business profile.
     *
     * @return WhatsAppNumberCallButton|null
     */
    public function getCallButton(): ?WhatsAppNumberCallButton
    {
        return $this->callButton;
    }
    /**
     * The call button WhatsApp shows in the chat with this number and on its business profile.
     *
     * @param WhatsAppNumberCallButton|null $callButton
     *
     * @return self
     */
    public function setCallButton(?WhatsAppNumberCallButton $callButton): self
    {
        $this->initialized['callButton'] = true;
        $this->callButton = $callButton;
        return $this;
    }
    /**
     * Whether WhatsApp asks a contact who called you to let you call them back.
     *
     * @return bool|null
     */
    public function getCallbackPermissionPrompt(): ?bool
    {
        return $this->callbackPermissionPrompt;
    }
    /**
     * Whether WhatsApp asks a contact who called you to let you call them back.
     *
     * @param bool|null $callbackPermissionPrompt
     *
     * @return self
     */
    public function setCallbackPermissionPrompt(?bool $callbackPermissionPrompt): self
    {
        $this->initialized['callbackPermissionPrompt'] = true;
        $this->callbackPermissionPrompt = $callbackPermissionPrompt;
        return $this;
    }
    /**
     * When contacts can call. Outside these hours WhatsApp shows the contact your next open time and does not place the call. `null` means calls are taken at any time.
     *
     * @return WhatsAppNumberCallingCallHours|null
     */
    public function getCallHours(): ?WhatsAppNumberCallingCallHours
    {
        return $this->callHours;
    }
    /**
     * When contacts can call. Outside these hours WhatsApp shows the contact your next open time and does not place the call. `null` means calls are taken at any time.
     *
     * @param WhatsAppNumberCallingCallHours|null $callHours
     *
     * @return self
     */
    public function setCallHours(?WhatsAppNumberCallingCallHours $callHours): self
    {
        $this->initialized['callHours'] = true;
        $this->callHours = $callHours;
        return $this;
    }
    /**
     * The voice number that answers and places this number's calls. Set the first time calling is turned on, and kept when it is turned off. Change where incoming calls go on that voice number in the dashboard; the voice number endpoints do not return it. `null` until Bird has set it up, which can be while `enabled` is `true`: after a `503` to a request that turned calling on, WhatsApp can have calling on with no voice number to take the calls. Send that same request again to finish the setup.
     *
     * @return string|null
     */
    public function getVoiceNumberId(): ?string
    {
        return $this->voiceNumberId;
    }
    /**
     * The voice number that answers and places this number's calls. Set the first time calling is turned on, and kept when it is turned off. Change where incoming calls go on that voice number in the dashboard; the voice number endpoints do not return it. `null` until Bird has set it up, which can be while `enabled` is `true`: after a `503` to a request that turned calling on, WhatsApp can have calling on with no voice number to take the calls. Send that same request again to finish the setup.
     *
     * @param string|null $voiceNumberId
     *
     * @return self
     */
    public function setVoiceNumberId(?string $voiceNumberId): self
    {
        $this->initialized['voiceNumberId'] = true;
        $this->voiceNumberId = $voiceNumberId;
        return $this;
    }
    /**
     * Limits WhatsApp currently places on calling from or to this number. Empty when calls work in both directions.
     *
     * @return list<WhatsAppNumberCallingRestriction>|null
     */
    public function getRestrictions(): ?array
    {
        return $this->restrictions;
    }
    /**
     * Limits WhatsApp currently places on calling from or to this number. Empty when calls work in both directions.
     *
     * @param list<WhatsAppNumberCallingRestriction>|null $restrictions
     *
     * @return self
     */
    public function setRestrictions(?array $restrictions): self
    {
        $this->initialized['restrictions'] = true;
        $this->restrictions = $restrictions;
        return $this;
    }
    /**
     * Which contacts the number can call, as WhatsApp's own token, lower-cased. `allow_approved_permission_only` calls only contacts who gave permission. `allow_unless_permission_revoked` also calls contacts who have not been asked, unless they declined or later revoked permission. WhatsApp limits how many of those calls the number can place each day (`call_limit`), and offers `allow_unless_permission_revoked` only on some numbers.
     *
     * @return string|null
     */
    public function getPermissionMode(): ?string
    {
        return $this->permissionMode;
    }
    /**
     * Which contacts the number can call, as WhatsApp's own token, lower-cased. `allow_approved_permission_only` calls only contacts who gave permission. `allow_unless_permission_revoked` also calls contacts who have not been asked, unless they declined or later revoked permission. WhatsApp limits how many of those calls the number can place each day (`call_limit`), and offers `allow_unless_permission_revoked` only on some numbers.
     *
     * @param string|null $permissionMode
     *
     * @return self
     */
    public function setPermissionMode(?string $permissionMode): self
    {
        $this->initialized['permissionMode'] = true;
        $this->permissionMode = $permissionMode;
        return $this;
    }
    /**
     * WhatsApp's rating of the calls this number places, from how contacts respond to them over the last 7 days. This is separate from the number's messaging `quality_rating`. `null` until we receive a rating from WhatsApp, which rates a number only once it has placed enough calls. Accept unrecognized values.
     *
     * @return string|null
     */
    public function getCallQualityRating(): ?string
    {
        return $this->callQualityRating;
    }
    /**
     * WhatsApp's rating of the calls this number places, from how contacts respond to them over the last 7 days. This is separate from the number's messaging `quality_rating`. `null` until we receive a rating from WhatsApp, which rates a number only once it has placed enough calls. Accept unrecognized values.
     *
     * @param string|null $callQualityRating
     *
     * @return self
     */
    public function setCallQualityRating(?string $callQualityRating): self
    {
        $this->initialized['callQualityRating'] = true;
        $this->callQualityRating = $callQualityRating;
        return $this;
    }
    /**
     * How many calls the number can place in a rolling 24 hours to contacts who have not given permission, as WhatsApp's tier token, lower-cased. Every attempt counts, including repeat calls to one contact. `tier_no_access` means none. Applies only while `permission_mode` is `allow_unless_permission_revoked`. WhatsApp starts a number at `tier_1k` and raises it over time. `null` until we receive one from WhatsApp. Accept unrecognized values.
     *
     * @return string|null
     */
    public function getCallLimit(): ?string
    {
        return $this->callLimit;
    }
    /**
     * How many calls the number can place in a rolling 24 hours to contacts who have not given permission, as WhatsApp's tier token, lower-cased. Every attempt counts, including repeat calls to one contact. `tier_no_access` means none. Applies only while `permission_mode` is `allow_unless_permission_revoked`. WhatsApp starts a number at `tier_1k` and raises it over time. `null` until we receive one from WhatsApp. Accept unrecognized values.
     *
     * @param string|null $callLimit
     *
     * @return self
     */
    public function setCallLimit(?string $callLimit): self
    {
        $this->initialized['callLimit'] = true;
        $this->callLimit = $callLimit;
        return $this;
    }
}
