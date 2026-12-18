<?php

namespace MessageBird\Wire\Model;

/**
 * A registration that receives calls, with the stored facts that decide whether a call rings it. `type` names what holds it: `user` for a user's browser phone, `sip_user` for a SIP user's device.
 */
class VoiceRegistration extends \ArrayObject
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
     * Whether the registration is live. False once `expires_at` passes without the device refreshing it; calls do not ring it then.
     *
     * @var bool|null
     */
    protected $connected;
    /**
     * The ring groups the registration's user or SIP user is a member of, in the ring group list's order: the default group first while a user's registration is connected, then the others, oldest first. The default group never rings SIP users.
     *
     * @var list<VoiceRingGroupSummary>|null
     */
    protected $ringGroups;
    /**
     * When the registration was created.
     *
     * @var \DateTime|null
     */
    protected $createdAt;
    /**
     * When the registration lapses unless the device refreshes it.
     *
     * @var \DateTime|null
     */
    protected $expiresAt;
    /**
     * @var string|null
     */
    protected $type;
    /**
     * @var string|null
     */
    protected $userId;
    /**
     * The device that holds the registration. Calls ring only that device.
     *
     * @var VoiceRegistrationDevice|null
     */
    protected $device;
    /**
     * Whether the user accepts calls. False when `not_accepting_reason` is set: `busy` or `not_responding`. Calls do not ring them until they set it back to true or go offline and online again. A call already on its way when they set `busy` can still ring.
     *
     * @var bool|null
     */
    protected $acceptingCalls;
    /**
     * Why the user is not accepting calls, or null when they are accepting calls. Busy takes precedence when both reasons apply.
     *
     * @var string|null
     */
    protected $notAcceptingReason;
    /**
     * How many calls in a row the user missed or declined. Answering any call sets it back to 0. Setting `accepting_calls` to true resets it only after three consecutive misses or declines.
     *
     * @var int|null
     */
    protected $missedCalls;
    /**
     * A call the user is on. Calls do not ring them while it is set. Null when they are on no call.
     *
     * @var string|null
     */
    protected $activeCallId;
    /**
     * @var string|null
     */
    protected $sipUserId;
    /**
     * @var string|null
     */
    protected $trunkId;
    /**
     * Transport used by the device. `ws` is a WebSocket to the WebRTC edge.
     *
     * @var string|null
     */
    protected $transport;
    /**
     * When the credential used for this registration expires. For a static credential, which has no expiry, this is the registration's own `expires_at` as of its last refresh.
     *
     * @var \DateTime|null
     */
    protected $credentialExpiresAt;
    /**
     * Latest time the registration and its credentials allow calls to this device. Bird omits this field when the registration or its credentials no longer allow calls. A disconnect can make the device unreachable before this time.
     *
     * @var \DateTime|null
     */
    protected $deliverableUntil;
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
     * Whether the registration is live. False once `expires_at` passes without the device refreshing it; calls do not ring it then.
     *
     * @return bool|null
     */
    public function getConnected(): ?bool
    {
        return $this->connected;
    }
    /**
     * Whether the registration is live. False once `expires_at` passes without the device refreshing it; calls do not ring it then.
     *
     * @param bool|null $connected
     *
     * @return self
     */
    public function setConnected(?bool $connected): self
    {
        $this->initialized['connected'] = true;
        $this->connected = $connected;
        return $this;
    }
    /**
     * The ring groups the registration's user or SIP user is a member of, in the ring group list's order: the default group first while a user's registration is connected, then the others, oldest first. The default group never rings SIP users.
     *
     * @return list<VoiceRingGroupSummary>|null
     */
    public function getRingGroups(): ?array
    {
        return $this->ringGroups;
    }
    /**
     * The ring groups the registration's user or SIP user is a member of, in the ring group list's order: the default group first while a user's registration is connected, then the others, oldest first. The default group never rings SIP users.
     *
     * @param list<VoiceRingGroupSummary>|null $ringGroups
     *
     * @return self
     */
    public function setRingGroups(?array $ringGroups): self
    {
        $this->initialized['ringGroups'] = true;
        $this->ringGroups = $ringGroups;
        return $this;
    }
    /**
     * When the registration was created.
     *
     * @return \DateTime|null
     */
    public function getCreatedAt(): ?\DateTime
    {
        return $this->createdAt;
    }
    /**
     * When the registration was created.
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
     * When the registration lapses unless the device refreshes it.
     *
     * @return \DateTime|null
     */
    public function getExpiresAt(): ?\DateTime
    {
        return $this->expiresAt;
    }
    /**
     * When the registration lapses unless the device refreshes it.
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
    /**
     * @return string|null
     */
    public function getType(): ?string
    {
        return $this->type;
    }
    /**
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
    public function getUserId(): ?string
    {
        return $this->userId;
    }
    /**
     * @param string|null $userId
     *
     * @return self
     */
    public function setUserId(?string $userId): self
    {
        $this->initialized['userId'] = true;
        $this->userId = $userId;
        return $this;
    }
    /**
     * The device that holds the registration. Calls ring only that device.
     *
     * @return VoiceRegistrationDevice|null
     */
    public function getDevice(): ?VoiceRegistrationDevice
    {
        return $this->device;
    }
    /**
     * The device that holds the registration. Calls ring only that device.
     *
     * @param VoiceRegistrationDevice|null $device
     *
     * @return self
     */
    public function setDevice(?VoiceRegistrationDevice $device): self
    {
        $this->initialized['device'] = true;
        $this->device = $device;
        return $this;
    }
    /**
     * Whether the user accepts calls. False when `not_accepting_reason` is set: `busy` or `not_responding`. Calls do not ring them until they set it back to true or go offline and online again. A call already on its way when they set `busy` can still ring.
     *
     * @return bool|null
     */
    public function getAcceptingCalls(): ?bool
    {
        return $this->acceptingCalls;
    }
    /**
     * Whether the user accepts calls. False when `not_accepting_reason` is set: `busy` or `not_responding`. Calls do not ring them until they set it back to true or go offline and online again. A call already on its way when they set `busy` can still ring.
     *
     * @param bool|null $acceptingCalls
     *
     * @return self
     */
    public function setAcceptingCalls(?bool $acceptingCalls): self
    {
        $this->initialized['acceptingCalls'] = true;
        $this->acceptingCalls = $acceptingCalls;
        return $this;
    }
    /**
     * Why the user is not accepting calls, or null when they are accepting calls. Busy takes precedence when both reasons apply.
     *
     * @return string|null
     */
    public function getNotAcceptingReason(): ?string
    {
        return $this->notAcceptingReason;
    }
    /**
     * Why the user is not accepting calls, or null when they are accepting calls. Busy takes precedence when both reasons apply.
     *
     * @param string|null $notAcceptingReason
     *
     * @return self
     */
    public function setNotAcceptingReason(?string $notAcceptingReason): self
    {
        $this->initialized['notAcceptingReason'] = true;
        $this->notAcceptingReason = $notAcceptingReason;
        return $this;
    }
    /**
     * How many calls in a row the user missed or declined. Answering any call sets it back to 0. Setting `accepting_calls` to true resets it only after three consecutive misses or declines.
     *
     * @return int|null
     */
    public function getMissedCalls(): ?int
    {
        return $this->missedCalls;
    }
    /**
     * How many calls in a row the user missed or declined. Answering any call sets it back to 0. Setting `accepting_calls` to true resets it only after three consecutive misses or declines.
     *
     * @param int|null $missedCalls
     *
     * @return self
     */
    public function setMissedCalls(?int $missedCalls): self
    {
        $this->initialized['missedCalls'] = true;
        $this->missedCalls = $missedCalls;
        return $this;
    }
    /**
     * A call the user is on. Calls do not ring them while it is set. Null when they are on no call.
     *
     * @return string|null
     */
    public function getActiveCallId(): ?string
    {
        return $this->activeCallId;
    }
    /**
     * A call the user is on. Calls do not ring them while it is set. Null when they are on no call.
     *
     * @param string|null $activeCallId
     *
     * @return self
     */
    public function setActiveCallId(?string $activeCallId): self
    {
        $this->initialized['activeCallId'] = true;
        $this->activeCallId = $activeCallId;
        return $this;
    }
    /**
     * @return string|null
     */
    public function getSipUserId(): ?string
    {
        return $this->sipUserId;
    }
    /**
     * @param string|null $sipUserId
     *
     * @return self
     */
    public function setSipUserId(?string $sipUserId): self
    {
        $this->initialized['sipUserId'] = true;
        $this->sipUserId = $sipUserId;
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
     * Transport used by the device. `ws` is a WebSocket to the WebRTC edge.
     *
     * @return string|null
     */
    public function getTransport(): ?string
    {
        return $this->transport;
    }
    /**
     * Transport used by the device. `ws` is a WebSocket to the WebRTC edge.
     *
     * @param string|null $transport
     *
     * @return self
     */
    public function setTransport(?string $transport): self
    {
        $this->initialized['transport'] = true;
        $this->transport = $transport;
        return $this;
    }
    /**
     * When the credential used for this registration expires. For a static credential, which has no expiry, this is the registration's own `expires_at` as of its last refresh.
     *
     * @return \DateTime|null
     */
    public function getCredentialExpiresAt(): ?\DateTime
    {
        return $this->credentialExpiresAt;
    }
    /**
     * When the credential used for this registration expires. For a static credential, which has no expiry, this is the registration's own `expires_at` as of its last refresh.
     *
     * @param \DateTime|null $credentialExpiresAt
     *
     * @return self
     */
    public function setCredentialExpiresAt(?\DateTime $credentialExpiresAt): self
    {
        $this->initialized['credentialExpiresAt'] = true;
        $this->credentialExpiresAt = $credentialExpiresAt;
        return $this;
    }
    /**
     * Latest time the registration and its credentials allow calls to this device. Bird omits this field when the registration or its credentials no longer allow calls. A disconnect can make the device unreachable before this time.
     *
     * @return \DateTime|null
     */
    public function getDeliverableUntil(): ?\DateTime
    {
        return $this->deliverableUntil;
    }
    /**
     * Latest time the registration and its credentials allow calls to this device. Bird omits this field when the registration or its credentials no longer allow calls. A disconnect can make the device unreachable before this time.
     *
     * @param \DateTime|null $deliverableUntil
     *
     * @return self
     */
    public function setDeliverableUntil(?\DateTime $deliverableUntil): self
    {
        $this->initialized['deliverableUntil'] = true;
        $this->deliverableUntil = $deliverableUntil;
        return $this;
    }
}
