<?php

namespace MessageBird\Wire\Model;

/**
 * A Digest credential for a SIP user's phone or app, with fields named as phones label them.
 */
class VoiceSIPUserCredential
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
     * The SIP username, the SIP user's `external_id`. For a `static` credential it is also the Digest username, so leave the phone's Auth ID (Authentication username, Authorization user) blank.
     *
     * @var string|null
     */
    protected $username;
    /**
     * A `token` credential's Digest username, which the client sends as its Auth ID. Null for a `static` credential.
     *
     * @var string|null
     */
    protected $authUsername;
    /**
     * The Digest password. Returned only here; Bird does not store it. Issuing a `static` credential again on the same trunk returns the same password while the user's credentials are unchanged.
     *
     * @var string|null
     */
    protected $password;
    /**
     * Token a `token` credential's app presents to open a WebSocket to the WebRTC edge, at `wss://<edge host>/t/<handshake_token>`. The edge host is `webrtc.<datacenter>.sip.bird.com` in the trunk's region, not `domain`. It expires with the credential and authorizes the connection only; registering and each call still authenticate with `password`. Absent for a `static` credential, and where the region's WebRTC edge does not admit SIP users.
     * 
     *
     * @var string|null
     */
    protected $handshakeToken;
    /**
     * The SIP domain, which is also the registrar, the outbound proxy and the Digest realm.
     *
     * @var string|null
     */
    protected $domain;
    /**
     * @var string|null
     */
    protected $trunkId;
    /**
     * The signing key a `token` credential was derived from. Null for a `static` credential, which Bird derives from a key only Bird holds.
     *
     * @var string|null
     */
    protected $signingKeyId;
    /**
     * When the credential was issued.
     *
     * @var \DateTime|null
     */
    protected $issuedAt;
    /**
     * When a `token` credential stops registering and calling; revoking the user's credentials, disabling or deleting the user, or revoking its signing key in the dashboard ends it earlier; disabling the user suspends it until the user is enabled again, so revoke the user's credentials when a token may be compromised. Null for a `static` credential, which has no scheduled expiry; revoking the user's credentials or deleting the user ends it, and disabling the user suspends it.
     *
     * @var \DateTime|null
     */
    protected $expiresAt;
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
     * The SIP username, the SIP user's `external_id`. For a `static` credential it is also the Digest username, so leave the phone's Auth ID (Authentication username, Authorization user) blank.
     *
     * @return string|null
     */
    public function getUsername(): ?string
    {
        return $this->username;
    }
    /**
     * The SIP username, the SIP user's `external_id`. For a `static` credential it is also the Digest username, so leave the phone's Auth ID (Authentication username, Authorization user) blank.
     *
     * @param string|null $username
     *
     * @return self
     */
    public function setUsername(?string $username): self
    {
        $this->initialized['username'] = true;
        $this->username = $username;
        return $this;
    }
    /**
     * A `token` credential's Digest username, which the client sends as its Auth ID. Null for a `static` credential.
     *
     * @return string|null
     */
    public function getAuthUsername(): ?string
    {
        return $this->authUsername;
    }
    /**
     * A `token` credential's Digest username, which the client sends as its Auth ID. Null for a `static` credential.
     *
     * @param string|null $authUsername
     *
     * @return self
     */
    public function setAuthUsername(?string $authUsername): self
    {
        $this->initialized['authUsername'] = true;
        $this->authUsername = $authUsername;
        return $this;
    }
    /**
     * The Digest password. Returned only here; Bird does not store it. Issuing a `static` credential again on the same trunk returns the same password while the user's credentials are unchanged.
     *
     * @return string|null
     */
    public function getPassword(): ?string
    {
        return $this->password;
    }
    /**
     * The Digest password. Returned only here; Bird does not store it. Issuing a `static` credential again on the same trunk returns the same password while the user's credentials are unchanged.
     *
     * @param string|null $password
     *
     * @return self
     */
    public function setPassword(?string $password): self
    {
        $this->initialized['password'] = true;
        $this->password = $password;
        return $this;
    }
    /**
     * Token a `token` credential's app presents to open a WebSocket to the WebRTC edge, at `wss://<edge host>/t/<handshake_token>`. The edge host is `webrtc.<datacenter>.sip.bird.com` in the trunk's region, not `domain`. It expires with the credential and authorizes the connection only; registering and each call still authenticate with `password`. Absent for a `static` credential, and where the region's WebRTC edge does not admit SIP users.
     * 
     *
     * @return string|null
     */
    public function getHandshakeToken(): ?string
    {
        return $this->handshakeToken;
    }
    /**
     * Token a `token` credential's app presents to open a WebSocket to the WebRTC edge, at `wss://<edge host>/t/<handshake_token>`. The edge host is `webrtc.<datacenter>.sip.bird.com` in the trunk's region, not `domain`. It expires with the credential and authorizes the connection only; registering and each call still authenticate with `password`. Absent for a `static` credential, and where the region's WebRTC edge does not admit SIP users.
     *
     * @param string|null $handshakeToken
     *
     * @return self
     */
    public function setHandshakeToken(?string $handshakeToken): self
    {
        $this->initialized['handshakeToken'] = true;
        $this->handshakeToken = $handshakeToken;
        return $this;
    }
    /**
     * The SIP domain, which is also the registrar, the outbound proxy and the Digest realm.
     *
     * @return string|null
     */
    public function getDomain(): ?string
    {
        return $this->domain;
    }
    /**
     * The SIP domain, which is also the registrar, the outbound proxy and the Digest realm.
     *
     * @param string|null $domain
     *
     * @return self
     */
    public function setDomain(?string $domain): self
    {
        $this->initialized['domain'] = true;
        $this->domain = $domain;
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
     * The signing key a `token` credential was derived from. Null for a `static` credential, which Bird derives from a key only Bird holds.
     *
     * @return string|null
     */
    public function getSigningKeyId(): ?string
    {
        return $this->signingKeyId;
    }
    /**
     * The signing key a `token` credential was derived from. Null for a `static` credential, which Bird derives from a key only Bird holds.
     *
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
     * When the credential was issued.
     *
     * @return \DateTime|null
     */
    public function getIssuedAt(): ?\DateTime
    {
        return $this->issuedAt;
    }
    /**
     * When the credential was issued.
     *
     * @param \DateTime|null $issuedAt
     *
     * @return self
     */
    public function setIssuedAt(?\DateTime $issuedAt): self
    {
        $this->initialized['issuedAt'] = true;
        $this->issuedAt = $issuedAt;
        return $this;
    }
    /**
     * When a `token` credential stops registering and calling; revoking the user's credentials, disabling or deleting the user, or revoking its signing key in the dashboard ends it earlier; disabling the user suspends it until the user is enabled again, so revoke the user's credentials when a token may be compromised. Null for a `static` credential, which has no scheduled expiry; revoking the user's credentials or deleting the user ends it, and disabling the user suspends it.
     *
     * @return \DateTime|null
     */
    public function getExpiresAt(): ?\DateTime
    {
        return $this->expiresAt;
    }
    /**
     * When a `token` credential stops registering and calling; revoking the user's credentials, disabling or deleting the user, or revoking its signing key in the dashboard ends it earlier; disabling the user suspends it until the user is enabled again, so revoke the user's credentials when a token may be compromised. Null for a `static` credential, which has no scheduled expiry; revoking the user's credentials or deleting the user ends it, and disabling the user suspends it.
     *
     * @param \DateTime|null $expiresAt
     *
     * @return self
     */
    public function setExpiresAt(?\DateTime $expiresAt): self
    {
        $this->initialized['expiresAt'] = true;
        $this->expiresAt = $expiresAt;
        return $this;
    }
}
