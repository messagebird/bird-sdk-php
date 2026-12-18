<?php

namespace MessageBird\Wire\Model;

/**
 * A customer-managed calling identity. Devices register and place calls with a Digest credential. To place calls, turn on SIP users in the trunk's settings in the dashboard; the trunk's routing rules, also set in the dashboard, decide where those calls go. A SIP user is not a workspace member and has no access to the dashboard.
 */
class VoiceSIPUser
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
     * Your own reference for this user, unique in the workspace. It is the user part of its SIP address and the subject your signed credentials name, and it cannot be changed. The address host and Digest realm are the chosen workspace SIP trunk's domain. Register on that domain; no separate outbound proxy is needed. A trunk's `sip_trunking_enabled`, `did_delivery_enabled` and `ip_acls` do not restrict registration.
     * 
     *
     * @var string|null
     */
    protected $externalId;
    /**
     * The name shown for this user, or null when it has none. A device's REGISTER that adds or refreshes its registration with a non-empty `From` display name replaces this value; phones with different names can alternate it on refresh.
     * 
     *
     * @var string|null
     */
    protected $displayName;
    /**
     * Values your trunk's routing rules read as `caller.data.<key>` for calls this SIP user makes.
     * 
     * Up to 20 keys of 1 to 32 lowercase letters, digits and underscores, starting
     * with a letter. Each value is a string, a number or a boolean. A string is 1 to
     * 64 SIP user characters: letters, digits and `-_.!~*'()&=+$,;?/%#`. A number
     * lies between -(2^53-1) and 2^53-1.
     * 
     *
     * @var array<string, mixed>|null
     */
    protected $routingData;
    /**
     * Whether the user is enabled. Disabled users cannot register.
     * 
     *
     * @var bool|null
     */
    protected $enabled;
    /**
     * Cutoff for `token` credentials, set when you revoke the user's credentials or recreate a deleted external ID. Null until then. Wait at least six seconds after `not_before` before signing a replacement token; Bird refuses a token issued too soon after the cutoff.
     * 
     *
     * @var \DateTime|null
     */
    protected $notBefore;
    /**
     * The version `static` passwords are derived from. Revoking the user's credentials increments it, which ends every static password at once. Recreating a deleted `external_id` starts it at a higher value, so the deleted user's passwords stay refused.
     * 
     *
     * @var int|null
     */
    protected $credentialVersion;
    /**
     * When the SIP user was created.
     *
     * @var \DateTime|null
     */
    protected $createdAt;
    /**
     * When the SIP user last changed.
     *
     * @var \DateTime|null
     */
    protected $updatedAt;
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
     * Your own reference for this user, unique in the workspace. It is the user part of its SIP address and the subject your signed credentials name, and it cannot be changed. The address host and Digest realm are the chosen workspace SIP trunk's domain. Register on that domain; no separate outbound proxy is needed. A trunk's `sip_trunking_enabled`, `did_delivery_enabled` and `ip_acls` do not restrict registration.
     * 
     *
     * @return string|null
     */
    public function getExternalId(): ?string
    {
        return $this->externalId;
    }
    /**
     * Your own reference for this user, unique in the workspace. It is the user part of its SIP address and the subject your signed credentials name, and it cannot be changed. The address host and Digest realm are the chosen workspace SIP trunk's domain. Register on that domain; no separate outbound proxy is needed. A trunk's `sip_trunking_enabled`, `did_delivery_enabled` and `ip_acls` do not restrict registration.
     *
     * @param string|null $externalId
     *
     * @return self
     */
    public function setExternalId(?string $externalId): self
    {
        $this->initialized['externalId'] = true;
        $this->externalId = $externalId;
        return $this;
    }
    /**
     * The name shown for this user, or null when it has none. A device's REGISTER that adds or refreshes its registration with a non-empty `From` display name replaces this value; phones with different names can alternate it on refresh.
     * 
     *
     * @return string|null
     */
    public function getDisplayName(): ?string
    {
        return $this->displayName;
    }
    /**
     * The name shown for this user, or null when it has none. A device's REGISTER that adds or refreshes its registration with a non-empty `From` display name replaces this value; phones with different names can alternate it on refresh.
     *
     * @param string|null $displayName
     *
     * @return self
     */
    public function setDisplayName(?string $displayName): self
    {
        $this->initialized['displayName'] = true;
        $this->displayName = $displayName;
        return $this;
    }
    /**
     * Values your trunk's routing rules read as `caller.data.<key>` for calls this SIP user makes.
     * 
     * Up to 20 keys of 1 to 32 lowercase letters, digits and underscores, starting
     * with a letter. Each value is a string, a number or a boolean. A string is 1 to
     * 64 SIP user characters: letters, digits and `-_.!~*'()&=+$,;?/%#`. A number
     * lies between -(2^53-1) and 2^53-1.
     * 
     *
     * @return array<string, mixed>|null
     */
    public function getRoutingData(): ?iterable
    {
        return $this->routingData;
    }
    /**
    * Values your trunk's routing rules read as `caller.data.<key>` for calls this SIP user makes.
    
    Up to 20 keys of 1 to 32 lowercase letters, digits and underscores, starting
    with a letter. Each value is a string, a number or a boolean. A string is 1 to
    64 SIP user characters: letters, digits and `-_.!~*'()&=+$,;?/%#`. A number
    lies between -(2^53-1) and 2^53-1.
    
    *
    * @param array<string, mixed>|null $routingData
    *
    * @return self
    */
    public function setRoutingData(?iterable $routingData): self
    {
        $this->initialized['routingData'] = true;
        $this->routingData = $routingData;
        return $this;
    }
    /**
     * Whether the user is enabled. Disabled users cannot register.
     * 
     *
     * @return bool|null
     */
    public function getEnabled(): ?bool
    {
        return $this->enabled;
    }
    /**
     * Whether the user is enabled. Disabled users cannot register.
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
     * Cutoff for `token` credentials, set when you revoke the user's credentials or recreate a deleted external ID. Null until then. Wait at least six seconds after `not_before` before signing a replacement token; Bird refuses a token issued too soon after the cutoff.
     * 
     *
     * @return \DateTime|null
     */
    public function getNotBefore(): ?\DateTime
    {
        return $this->notBefore;
    }
    /**
     * Cutoff for `token` credentials, set when you revoke the user's credentials or recreate a deleted external ID. Null until then. Wait at least six seconds after `not_before` before signing a replacement token; Bird refuses a token issued too soon after the cutoff.
     *
     * @param \DateTime|null $notBefore
     *
     * @return self
     */
    public function setNotBefore(?\DateTime $notBefore): self
    {
        $this->initialized['notBefore'] = true;
        $this->notBefore = $notBefore;
        return $this;
    }
    /**
     * The version `static` passwords are derived from. Revoking the user's credentials increments it, which ends every static password at once. Recreating a deleted `external_id` starts it at a higher value, so the deleted user's passwords stay refused.
     * 
     *
     * @return int|null
     */
    public function getCredentialVersion(): ?int
    {
        return $this->credentialVersion;
    }
    /**
     * The version `static` passwords are derived from. Revoking the user's credentials increments it, which ends every static password at once. Recreating a deleted `external_id` starts it at a higher value, so the deleted user's passwords stay refused.
     *
     * @param int|null $credentialVersion
     *
     * @return self
     */
    public function setCredentialVersion(?int $credentialVersion): self
    {
        $this->initialized['credentialVersion'] = true;
        $this->credentialVersion = $credentialVersion;
        return $this;
    }
    /**
     * When the SIP user was created.
     *
     * @return \DateTime|null
     */
    public function getCreatedAt(): ?\DateTime
    {
        return $this->createdAt;
    }
    /**
     * When the SIP user was created.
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
     * When the SIP user last changed.
     *
     * @return \DateTime|null
     */
    public function getUpdatedAt(): ?\DateTime
    {
        return $this->updatedAt;
    }
    /**
     * When the SIP user last changed.
     *
     * @param \DateTime|null $updatedAt
     *
     * @return self
     */
    public function setUpdatedAt(?\DateTime $updatedAt): self
    {
        $this->initialized['updatedAt'] = true;
        $this->updatedAt = $updatedAt;
        return $this;
    }
}
