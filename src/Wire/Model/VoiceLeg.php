<?php

namespace MessageBird\Wire\Model;

class VoiceLeg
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
     * Call identifier shared across all legs of a multi-party or transferred call. Use this to correlate related leg records. `null` when call correlation is not available for the leg.
     *
     * @var string|null
     */
    protected $callId;
    /**
     * @var string|null
     */
    protected $workspaceId;
    /**
     * @var string|null
     */
    protected $direction;
    /**
     * The calling party: an E.164 number, a SIP extension on a trunk call, or the `usr_` ID of a browser caller to a workspace user or ring group. A withheld caller may be `anonymous`.
     *
     * @var string|null
     */
    protected $from;
    /**
     * The dialled destination: an E.164 number, a SIP extension such as `1001` on a trunk call, or the `usr_`, `vrg_` or `vsq_` ID of the workspace user, ring group or sequence a browser called.
     *
     * @var string|null
     */
    protected $to;
    /**
     * Digits appended to this leg's destination number, preserving leading zeroes. Absent for a call without overdial.
     *
     * @var string|null
     */
    protected $overdialSuffix;
    /**
     * Who placed the leg: the API key whose credentials it used, the integration acting for the workspace, the user who placed it from a browser or the CLI, or the SIP user whose device placed it. Absent when the leg was admitted only by its source IP address, or when no actor was recorded.
     *
     * @var VoiceLegActor|null
     */
    protected $actor;
    /**
     * Identifier of the SIP trunk that originated this leg. `null` when no trunk is associated.
     *
     * @var string|null
     */
    protected $sipTrunkId;
    /**
     * The SIP `Call-ID` of this leg's signalling. We relay it unchanged, so it matches what the carrier and your own equipment logged for the same leg: the carrier's value on an incoming leg, and your system's value on a leg you place through a SIP trunk. Use it to match this leg against a carrier's records or your PBX logs. Legs recorded before this field existed carry it only if they were answered.
     *
     * @var string|null
     */
    protected $sipCallId;
    /**
     * @var string|null
     */
    protected $status;
    /**
     * Final SIP response code for the leg. `null` when no SIP response was received, for example on timeout or DNS failure.
     *
     * @var int|null
     */
    protected $sipResponseCode;
    /**
     * Why we rejected the leg. Sequence-state reasons require
     * `voice_management:read`; the field is absent without that permission.
     * Also absent on connected legs and legs rejected
     * by the carrier or recipient. For carrier or recipient rejections, see
     * `sip_response_code`; a `6xx` decline gives the leg a `rejected` status.
     * An absent reason alone does not prove the call reached the carrier,
     * because we do not publish a reason for every refusal.
     * 
     * Read alongside `route` when present. A number's own configured rejection
     * has no rejection reason; the route records that configuration. An
     * unavailable sequence has a reason identifying its state when you have
     * that permission.
     * 
     *
     * @var string|null
     */
    protected $rejectionReason;
    /**
     * @var string|null
     */
    protected $noRouteCause;
    /**
     * Which answer your number gave an incoming leg. Its `type` selects the shape, and each answer carries its own fields; the variants below are the full set you can receive. Recorded when the leg was handled, so changing the number's setup afterwards does not change what its past legs say. Absent on outbound legs, and on legs recorded before this field existed.
     *
     * @var mixed|null
     */
    protected $route;
    /**
     * Your own `{name, value}` labels for this leg, taken from the `X-Bird-Call-Tag` headers on the INVITE that placed it. Set them to organise legs by a dimension of your own (campaign, queue, agent, cost centre), then filter this list by them with `tag`. Read-only here: a leg is labelled when it is placed, and never afterwards. What is here may be less than what was sent, and the leg still goes through either way: a tag whose name or value breaks the rules below is dropped, anything past the first five is ignored, and a name sent more than once keeps its first value. Absent when the leg carried none, and on legs recorded before this field existed.
     *
     * @var list<Tag>|null
     */
    protected $tags;
    /**
     * When the leg was initiated.
     *
     * @var \DateTime|null
     */
    protected $startedAt;
    /**
     * When the leg was answered (`200` OK received). `null` for unanswered legs.
     *
     * @var \DateTime|null
     */
    protected $answeredAt;
    /**
     * Who answered when Bird rang your workspace users for this leg, through a ring group or a browser call to a user or a ring group. When a sequence rings more than once, it names who answered the latest ring. `null` when no workspace user answered, on legs recorded before this field existed, or when the API does not support the stored answerer kind. New kinds may be added; handle unknown `type` values as future answerer kinds.
     *
     * @var mixed|null
     */
    protected $answeredBy;
    /**
     * When the leg ended (BYE or final non-2xx response). `null` for legs that ended abnormally without a recorded end event.
     *
     * @var \DateTime|null
     */
    protected $endedAt;
    /**
     * Total leg duration in milliseconds, measured from the first INVITE to the BYE or final response. `null` while the leg is still in progress and has no final duration yet.
     *
     * @var int|null
     */
    protected $durationMs;
    /**
     * Post-dial delay in milliseconds: how long the caller heard nothing between dialing and the phone starting to ring at the other end. High values are what callers experience as the leg `not going through`. Absent when the leg never rang, either because it failed first or because the carrier answered it immediately.
     * 
     *
     * @var int|null
     */
    protected $pddMs;
    /**
     * Billable duration in milliseconds, measured from answer to leg end. Zero for unanswered legs, and `null` while the leg is still in progress.
     *
     * @var int|null
     */
    protected $billableMs;
    /**
     * @var VoiceMediaQuality|null
     */
    protected $mediaQuality;
    /**
     * How the leg's audio travelled between us and your side. Absent when we recorded nothing about it, including on legs recorded before this field existed.
     *
     * @var VoiceLegMedia|null
     */
    protected $media;
    /**
     * The Voice charges for a rated leg, split by component. For Flash Call, this cost covers connected usage and excludes the verification attempt fee. If the call rang without an answer, the total is zero and `outbound_amount` is null. In the Dashboard, open the verification in Verify to see the combined charge under **Recorded cost** when available. Organization billing users can check posted wallet debits in **Billing and payments** > **Spend**.
     * 
     *
     * @var VoiceLegCost|null
     */
    protected $cost;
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
     * Call identifier shared across all legs of a multi-party or transferred call. Use this to correlate related leg records. `null` when call correlation is not available for the leg.
     *
     * @return string|null
     */
    public function getCallId(): ?string
    {
        return $this->callId;
    }
    /**
     * Call identifier shared across all legs of a multi-party or transferred call. Use this to correlate related leg records. `null` when call correlation is not available for the leg.
     *
     * @param string|null $callId
     *
     * @return self
     */
    public function setCallId(?string $callId): self
    {
        $this->initialized['callId'] = true;
        $this->callId = $callId;
        return $this;
    }
    /**
     * @return string|null
     */
    public function getWorkspaceId(): ?string
    {
        return $this->workspaceId;
    }
    /**
     * @param string|null $workspaceId
     *
     * @return self
     */
    public function setWorkspaceId(?string $workspaceId): self
    {
        $this->initialized['workspaceId'] = true;
        $this->workspaceId = $workspaceId;
        return $this;
    }
    /**
     * @return string|null
     */
    public function getDirection(): ?string
    {
        return $this->direction;
    }
    /**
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
     * The calling party: an E.164 number, a SIP extension on a trunk call, or the `usr_` ID of a browser caller to a workspace user or ring group. A withheld caller may be `anonymous`.
     *
     * @return string|null
     */
    public function getFrom(): ?string
    {
        return $this->from;
    }
    /**
     * The calling party: an E.164 number, a SIP extension on a trunk call, or the `usr_` ID of a browser caller to a workspace user or ring group. A withheld caller may be `anonymous`.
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
     * The dialled destination: an E.164 number, a SIP extension such as `1001` on a trunk call, or the `usr_`, `vrg_` or `vsq_` ID of the workspace user, ring group or sequence a browser called.
     *
     * @return string|null
     */
    public function getTo(): ?string
    {
        return $this->to;
    }
    /**
     * The dialled destination: an E.164 number, a SIP extension such as `1001` on a trunk call, or the `usr_`, `vrg_` or `vsq_` ID of the workspace user, ring group or sequence a browser called.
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
     * Digits appended to this leg's destination number, preserving leading zeroes. Absent for a call without overdial.
     *
     * @return string|null
     */
    public function getOverdialSuffix(): ?string
    {
        return $this->overdialSuffix;
    }
    /**
     * Digits appended to this leg's destination number, preserving leading zeroes. Absent for a call without overdial.
     *
     * @param string|null $overdialSuffix
     *
     * @return self
     */
    public function setOverdialSuffix(?string $overdialSuffix): self
    {
        $this->initialized['overdialSuffix'] = true;
        $this->overdialSuffix = $overdialSuffix;
        return $this;
    }
    /**
     * Who placed the leg: the API key whose credentials it used, the integration acting for the workspace, the user who placed it from a browser or the CLI, or the SIP user whose device placed it. Absent when the leg was admitted only by its source IP address, or when no actor was recorded.
     *
     * @return VoiceLegActor|null
     */
    public function getActor(): ?VoiceLegActor
    {
        return $this->actor;
    }
    /**
     * Who placed the leg: the API key whose credentials it used, the integration acting for the workspace, the user who placed it from a browser or the CLI, or the SIP user whose device placed it. Absent when the leg was admitted only by its source IP address, or when no actor was recorded.
     *
     * @param VoiceLegActor|VoiceActor|array|null $actor
     *
     * @return self
     */
    public function setActor($actor): self
    {
        $this->initialized['actor'] = true;
        $this->actor = \MessageBird\Core\ModelWrapper::normalize($actor, VoiceLegActor::class);
        return $this;
    }
    /**
     * Identifier of the SIP trunk that originated this leg. `null` when no trunk is associated.
     *
     * @return string|null
     */
    public function getSipTrunkId(): ?string
    {
        return $this->sipTrunkId;
    }
    /**
     * Identifier of the SIP trunk that originated this leg. `null` when no trunk is associated.
     *
     * @param string|null $sipTrunkId
     *
     * @return self
     */
    public function setSipTrunkId(?string $sipTrunkId): self
    {
        $this->initialized['sipTrunkId'] = true;
        $this->sipTrunkId = $sipTrunkId;
        return $this;
    }
    /**
     * The SIP `Call-ID` of this leg's signalling. We relay it unchanged, so it matches what the carrier and your own equipment logged for the same leg: the carrier's value on an incoming leg, and your system's value on a leg you place through a SIP trunk. Use it to match this leg against a carrier's records or your PBX logs. Legs recorded before this field existed carry it only if they were answered.
     *
     * @return string|null
     */
    public function getSipCallId(): ?string
    {
        return $this->sipCallId;
    }
    /**
     * The SIP `Call-ID` of this leg's signalling. We relay it unchanged, so it matches what the carrier and your own equipment logged for the same leg: the carrier's value on an incoming leg, and your system's value on a leg you place through a SIP trunk. Use it to match this leg against a carrier's records or your PBX logs. Legs recorded before this field existed carry it only if they were answered.
     *
     * @param string|null $sipCallId
     *
     * @return self
     */
    public function setSipCallId(?string $sipCallId): self
    {
        $this->initialized['sipCallId'] = true;
        $this->sipCallId = $sipCallId;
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
     * Final SIP response code for the leg. `null` when no SIP response was received, for example on timeout or DNS failure.
     *
     * @return int|null
     */
    public function getSipResponseCode(): ?int
    {
        return $this->sipResponseCode;
    }
    /**
     * Final SIP response code for the leg. `null` when no SIP response was received, for example on timeout or DNS failure.
     *
     * @param int|null $sipResponseCode
     *
     * @return self
     */
    public function setSipResponseCode(?int $sipResponseCode): self
    {
        $this->initialized['sipResponseCode'] = true;
        $this->sipResponseCode = $sipResponseCode;
        return $this;
    }
    /**
     * Why we rejected the leg. Sequence-state reasons require
     * `voice_management:read`; the field is absent without that permission.
     * Also absent on connected legs and legs rejected
     * by the carrier or recipient. For carrier or recipient rejections, see
     * `sip_response_code`; a `6xx` decline gives the leg a `rejected` status.
     * An absent reason alone does not prove the call reached the carrier,
     * because we do not publish a reason for every refusal.
     * 
     * Read alongside `route` when present. A number's own configured rejection
     * has no rejection reason; the route records that configuration. An
     * unavailable sequence has a reason identifying its state when you have
     * that permission.
     * 
     *
     * @return string|null
     */
    public function getRejectionReason(): ?string
    {
        return $this->rejectionReason;
    }
    /**
    * Why we rejected the leg. Sequence-state reasons require
    `voice_management:read`; the field is absent without that permission.
    Also absent on connected legs and legs rejected
    by the carrier or recipient. For carrier or recipient rejections, see
    `sip_response_code`; a `6xx` decline gives the leg a `rejected` status.
    An absent reason alone does not prove the call reached the carrier,
    because we do not publish a reason for every refusal.
    
    Read alongside `route` when present. A number's own configured rejection
    has no rejection reason; the route records that configuration. An
    unavailable sequence has a reason identifying its state when you have
    that permission.
    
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
     * @return string|null
     */
    public function getNoRouteCause(): ?string
    {
        return $this->noRouteCause;
    }
    /**
     * @param string|null $noRouteCause
     *
     * @return self
     */
    public function setNoRouteCause(?string $noRouteCause): self
    {
        $this->initialized['noRouteCause'] = true;
        $this->noRouteCause = $noRouteCause;
        return $this;
    }
    /**
     * Which answer your number gave an incoming leg. Its `type` selects the shape, and each answer carries its own fields; the variants below are the full set you can receive. Recorded when the leg was handled, so changing the number's setup afterwards does not change what its past legs say. Absent on outbound legs, and on legs recorded before this field existed.
     *
     * @return mixed
     */
    public function getRoute()
    {
        return $this->route;
    }
    /**
     * Which answer your number gave an incoming leg. Its `type` selects the shape, and each answer carries its own fields; the variants below are the full set you can receive. Recorded when the leg was handled, so changing the number's setup afterwards does not change what its past legs say. Absent on outbound legs, and on legs recorded before this field existed.
     *
     * @param mixed $route
     *
     * @return self
     */
    public function setRoute($route): self
    {
        $this->initialized['route'] = true;
        $this->route = $route;
        return $this;
    }
    /**
     * Your own `{name, value}` labels for this leg, taken from the `X-Bird-Call-Tag` headers on the INVITE that placed it. Set them to organise legs by a dimension of your own (campaign, queue, agent, cost centre), then filter this list by them with `tag`. Read-only here: a leg is labelled when it is placed, and never afterwards. What is here may be less than what was sent, and the leg still goes through either way: a tag whose name or value breaks the rules below is dropped, anything past the first five is ignored, and a name sent more than once keeps its first value. Absent when the leg carried none, and on legs recorded before this field existed.
     *
     * @return list<Tag>|null
     */
    public function getTags(): ?array
    {
        return $this->tags;
    }
    /**
     * Your own `{name, value}` labels for this leg, taken from the `X-Bird-Call-Tag` headers on the INVITE that placed it. Set them to organise legs by a dimension of your own (campaign, queue, agent, cost centre), then filter this list by them with `tag`. Read-only here: a leg is labelled when it is placed, and never afterwards. What is here may be less than what was sent, and the leg still goes through either way: a tag whose name or value breaks the rules below is dropped, anything past the first five is ignored, and a name sent more than once keeps its first value. Absent when the leg carried none, and on legs recorded before this field existed.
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
     * When the leg was initiated.
     *
     * @return \DateTime|null
     */
    public function getStartedAt(): ?\DateTime
    {
        return $this->startedAt;
    }
    /**
     * When the leg was initiated.
     *
     * @param \DateTime|null $startedAt
     *
     * @return self
     */
    public function setStartedAt(?\DateTime $startedAt): self
    {
        $this->initialized['startedAt'] = true;
        $this->startedAt = $startedAt;
        return $this;
    }
    /**
     * When the leg was answered (`200` OK received). `null` for unanswered legs.
     *
     * @return \DateTime|null
     */
    public function getAnsweredAt(): ?\DateTime
    {
        return $this->answeredAt;
    }
    /**
     * When the leg was answered (`200` OK received). `null` for unanswered legs.
     *
     * @param \DateTime|null $answeredAt
     *
     * @return self
     */
    public function setAnsweredAt(?\DateTime $answeredAt): self
    {
        $this->initialized['answeredAt'] = true;
        $this->answeredAt = $answeredAt;
        return $this;
    }
    /**
     * Who answered when Bird rang your workspace users for this leg, through a ring group or a browser call to a user or a ring group. When a sequence rings more than once, it names who answered the latest ring. `null` when no workspace user answered, on legs recorded before this field existed, or when the API does not support the stored answerer kind. New kinds may be added; handle unknown `type` values as future answerer kinds.
     *
     * @return mixed
     */
    public function getAnsweredBy()
    {
        return $this->answeredBy;
    }
    /**
     * Who answered when Bird rang your workspace users for this leg, through a ring group or a browser call to a user or a ring group. When a sequence rings more than once, it names who answered the latest ring. `null` when no workspace user answered, on legs recorded before this field existed, or when the API does not support the stored answerer kind. New kinds may be added; handle unknown `type` values as future answerer kinds.
     *
     * @param mixed $answeredBy
     *
     * @return self
     */
    public function setAnsweredBy($answeredBy): self
    {
        $this->initialized['answeredBy'] = true;
        $this->answeredBy = $answeredBy;
        return $this;
    }
    /**
     * When the leg ended (BYE or final non-2xx response). `null` for legs that ended abnormally without a recorded end event.
     *
     * @return \DateTime|null
     */
    public function getEndedAt(): ?\DateTime
    {
        return $this->endedAt;
    }
    /**
     * When the leg ended (BYE or final non-2xx response). `null` for legs that ended abnormally without a recorded end event.
     *
     * @param \DateTime|null $endedAt
     *
     * @return self
     */
    public function setEndedAt(?\DateTime $endedAt): self
    {
        $this->initialized['endedAt'] = true;
        $this->endedAt = $endedAt;
        return $this;
    }
    /**
     * Total leg duration in milliseconds, measured from the first INVITE to the BYE or final response. `null` while the leg is still in progress and has no final duration yet.
     *
     * @return int|null
     */
    public function getDurationMs(): ?int
    {
        return $this->durationMs;
    }
    /**
     * Total leg duration in milliseconds, measured from the first INVITE to the BYE or final response. `null` while the leg is still in progress and has no final duration yet.
     *
     * @param int|null $durationMs
     *
     * @return self
     */
    public function setDurationMs(?int $durationMs): self
    {
        $this->initialized['durationMs'] = true;
        $this->durationMs = $durationMs;
        return $this;
    }
    /**
     * Post-dial delay in milliseconds: how long the caller heard nothing between dialing and the phone starting to ring at the other end. High values are what callers experience as the leg `not going through`. Absent when the leg never rang, either because it failed first or because the carrier answered it immediately.
     * 
     *
     * @return int|null
     */
    public function getPddMs(): ?int
    {
        return $this->pddMs;
    }
    /**
     * Post-dial delay in milliseconds: how long the caller heard nothing between dialing and the phone starting to ring at the other end. High values are what callers experience as the leg `not going through`. Absent when the leg never rang, either because it failed first or because the carrier answered it immediately.
     *
     * @param int|null $pddMs
     *
     * @return self
     */
    public function setPddMs(?int $pddMs): self
    {
        $this->initialized['pddMs'] = true;
        $this->pddMs = $pddMs;
        return $this;
    }
    /**
     * Billable duration in milliseconds, measured from answer to leg end. Zero for unanswered legs, and `null` while the leg is still in progress.
     *
     * @return int|null
     */
    public function getBillableMs(): ?int
    {
        return $this->billableMs;
    }
    /**
     * Billable duration in milliseconds, measured from answer to leg end. Zero for unanswered legs, and `null` while the leg is still in progress.
     *
     * @param int|null $billableMs
     *
     * @return self
     */
    public function setBillableMs(?int $billableMs): self
    {
        $this->initialized['billableMs'] = true;
        $this->billableMs = $billableMs;
        return $this;
    }
    /**
     * @return VoiceMediaQuality|null
     */
    public function getMediaQuality(): ?VoiceMediaQuality
    {
        return $this->mediaQuality;
    }
    /**
     * @param VoiceMediaQuality|null $mediaQuality
     *
     * @return self
     */
    public function setMediaQuality(?VoiceMediaQuality $mediaQuality): self
    {
        $this->initialized['mediaQuality'] = true;
        $this->mediaQuality = $mediaQuality;
        return $this;
    }
    /**
     * How the leg's audio travelled between us and your side. Absent when we recorded nothing about it, including on legs recorded before this field existed.
     *
     * @return VoiceLegMedia|null
     */
    public function getMedia(): ?VoiceLegMedia
    {
        return $this->media;
    }
    /**
     * How the leg's audio travelled between us and your side. Absent when we recorded nothing about it, including on legs recorded before this field existed.
     *
     * @param VoiceLegMedia|VoiceLegMediaPath|array|null $media
     *
     * @return self
     */
    public function setMedia($media): self
    {
        $this->initialized['media'] = true;
        $this->media = \MessageBird\Core\ModelWrapper::normalize($media, VoiceLegMedia::class);
        return $this;
    }
    /**
     * The Voice charges for a rated leg, split by component. For Flash Call, this cost covers connected usage and excludes the verification attempt fee. If the call rang without an answer, the total is zero and `outbound_amount` is null. In the Dashboard, open the verification in Verify to see the combined charge under **Recorded cost** when available. Organization billing users can check posted wallet debits in **Billing and payments** > **Spend**.
     * 
     *
     * @return VoiceLegCost|null
     */
    public function getCost(): ?VoiceLegCost
    {
        return $this->cost;
    }
    /**
     * The Voice charges for a rated leg, split by component. For Flash Call, this cost covers connected usage and excludes the verification attempt fee. If the call rang without an answer, the total is zero and `outbound_amount` is null. In the Dashboard, open the verification in Verify to see the combined charge under **Recorded cost** when available. Organization billing users can check posted wallet debits in **Billing and payments** > **Spend**.
     *
     * @param VoiceLegCost|null $cost
     *
     * @return self
     */
    public function setCost(?VoiceLegCost $cost): self
    {
        $this->initialized['cost'] = true;
        $this->cost = $cost;
        return $this;
    }
}
