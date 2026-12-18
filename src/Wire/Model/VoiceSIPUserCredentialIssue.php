<?php

namespace MessageBird\Wire\Model;

/**
 * The credential type, and the trunk it registers on. Name exactly one of `trunk_id` or `signing_key_id`.
 */
class VoiceSIPUserCredentialIssue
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
     * `static` is for a phone: the username is the user's `external_id` and the
     * password lasts until you revoke the user's credentials. `token` is for an
     * app: a signed username that expires after `lifetime`.
     * 
     *
     * @var string|null
     */
    protected $type;
    /**
     * @var string|null
     */
    protected $trunkId;
    /**
     * @var string|null
     */
    protected $signingKeyId;
    /**
     * Required for a `token` credential and refused for a `static` one: how long
     * it can register and call, as a duration string from `5m` to `168h`. A
     * credential from a rotating key expires with the key at the latest.
     * 
     *
     * @var string|null
     */
    protected $lifetime;
    /**
     * `static` is for a phone: the username is the user's `external_id` and the
     * password lasts until you revoke the user's credentials. `token` is for an
     * app: a signed username that expires after `lifetime`.
     * 
     *
     * @return string|null
     */
    public function getType(): ?string
    {
        return $this->type;
    }
    /**
    * `static` is for a phone: the username is the user's `external_id` and the
    password lasts until you revoke the user's credentials. `token` is for an
    app: a signed username that expires after `lifetime`.
    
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
     * @return string|null
     */
    public function getTrunkId(): ?string
    {
        return $this->trunkId;
    }
    /**
     * @param string|null $trunkId
     *
     * @return self
     */
    public function setTrunkId(?string $trunkId): self
    {
        $this->initialized['trunkId'] = true;
        $this->trunkId = $trunkId;
        return $this;
    }
    /**
     * @return string|null
     */
    public function getSigningKeyId(): ?string
    {
        return $this->signingKeyId;
    }
    /**
     * @param string|null $signingKeyId
     *
     * @return self
     */
    public function setSigningKeyId(?string $signingKeyId): self
    {
        $this->initialized['signingKeyId'] = true;
        $this->signingKeyId = $signingKeyId;
        return $this;
    }
    /**
     * Required for a `token` credential and refused for a `static` one: how long
     * it can register and call, as a duration string from `5m` to `168h`. A
     * credential from a rotating key expires with the key at the latest.
     * 
     *
     * @return string|null
     */
    public function getLifetime(): ?string
    {
        return $this->lifetime;
    }
    /**
    * Required for a `token` credential and refused for a `static` one: how long
    it can register and call, as a duration string from `5m` to `168h`. A
    credential from a rotating key expires with the key at the latest.
    
    *
    * @param string|null $lifetime
    *
    * @return self
    */
    public function setLifetime(?string $lifetime): self
    {
        $this->initialized['lifetime'] = true;
        $this->lifetime = $lifetime;
        return $this;
    }
}
