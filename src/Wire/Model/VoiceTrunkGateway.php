<?php

namespace MessageBird\Wire\Model;

/**
 * One address an inbound call to this trunk is forwarded to, and how that peer wants the call's two numbers spelled. A trunk can have several, and its **All gateways (automatic)** hunt group tries them in priority order until one answers.
 */
class VoiceTrunkGateway extends \ArrayObject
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
     * @var string|null
     */
    protected $trunkId;
    /**
     * SIP URI an inbound call to this trunk is forwarded to. The host only: which number is dialed at that host comes from `destination_format`, because it changes with every call.
     * 
     *
     * @var string|null
     */
    protected $sipUri;
    /**
     * The gateway's place in the trunk's **All gateways (automatic)** hunt group, which tries the lowest priority first. Gateways sharing a priority take an equal share of calls, and any of them may be tried first on a given call. Hunt groups you build in the trunk's inbound routing in the dashboard set their own order.
     * 
     *
     * @var int|null
     */
    protected $priority;
    /**
     * The format of the calling number sent to this gateway. On an ordinary
     * call, the result is the user part of `From`. A withheld caller has an
     * anonymous `From`. Use `{number}` for the digits without the leading
     * `+`, or omit the placeholder for a fixed value.
     * The default is E.164 (`+{number}`).
     * 
     * When a number (DID) routes a call directly to this trunk, Bird sends
     * the selected identity header (P-Asserted-Identity by default) when the value matches the
     * carrier-delivered caller, including its configured number format, or is an
     * E.164 number the workspace may present. Otherwise Bird omits the header.
     * A Voice Sequence dialing this trunk can supply its own caller.
     * If your PBX screens callers, verify that it accepts an ordinary call
     * with the identity header absent before switching traffic.
     * 
     *
     * @var string|null
     */
    protected $originationFormat;
    /**
     * How this gateway formats the dialed number. In the template,
     * `{number}` represents the number without its leading `+`. The result
     * is placed before the `sip_uri` host. For example, `1234#{number}`
     * formats `+31201234567` as
     * `sip:1234#31201234567@pbx.example.com:5060`.
     * 
     * A gateway that has not asked for anything else reports `+{number}`,
     * which is E.164. A format with no `{number}` is dialed as it stands, so
     * every number the trunk answers reaches that one number.
     * 
     *
     * @var string|null
     */
    protected $destinationFormat;
    /**
     * A label for this gateway, shown wherever the trunk's inbound routing refers to it. `null` when none was given.
     * 
     *
     * @var string|null
     */
    protected $name;
    /**
     * @var \DateTime|null
     */
    protected $createdAt;
    /**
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
     * SIP URI an inbound call to this trunk is forwarded to. The host only: which number is dialed at that host comes from `destination_format`, because it changes with every call.
     * 
     *
     * @return string|null
     */
    public function getSipUri(): ?string
    {
        return $this->sipUri;
    }
    /**
     * SIP URI an inbound call to this trunk is forwarded to. The host only: which number is dialed at that host comes from `destination_format`, because it changes with every call.
     *
     * @param string|null $sipUri
     *
     * @return self
     */
    public function setSipUri(?string $sipUri): self
    {
        $this->initialized['sipUri'] = true;
        $this->sipUri = $sipUri;
        return $this;
    }
    /**
     * The gateway's place in the trunk's **All gateways (automatic)** hunt group, which tries the lowest priority first. Gateways sharing a priority take an equal share of calls, and any of them may be tried first on a given call. Hunt groups you build in the trunk's inbound routing in the dashboard set their own order.
     * 
     *
     * @return int|null
     */
    public function getPriority(): ?int
    {
        return $this->priority;
    }
    /**
     * The gateway's place in the trunk's **All gateways (automatic)** hunt group, which tries the lowest priority first. Gateways sharing a priority take an equal share of calls, and any of them may be tried first on a given call. Hunt groups you build in the trunk's inbound routing in the dashboard set their own order.
     *
     * @param int|null $priority
     *
     * @return self
     */
    public function setPriority(?int $priority): self
    {
        $this->initialized['priority'] = true;
        $this->priority = $priority;
        return $this;
    }
    /**
     * The format of the calling number sent to this gateway. On an ordinary
     * call, the result is the user part of `From`. A withheld caller has an
     * anonymous `From`. Use `{number}` for the digits without the leading
     * `+`, or omit the placeholder for a fixed value.
     * The default is E.164 (`+{number}`).
     * 
     * When a number (DID) routes a call directly to this trunk, Bird sends
     * the selected identity header (P-Asserted-Identity by default) when the value matches the
     * carrier-delivered caller, including its configured number format, or is an
     * E.164 number the workspace may present. Otherwise Bird omits the header.
     * A Voice Sequence dialing this trunk can supply its own caller.
     * If your PBX screens callers, verify that it accepts an ordinary call
     * with the identity header absent before switching traffic.
     * 
     *
     * @return string|null
     */
    public function getOriginationFormat(): ?string
    {
        return $this->originationFormat;
    }
    /**
    * The format of the calling number sent to this gateway. On an ordinary
    call, the result is the user part of `From`. A withheld caller has an
    anonymous `From`. Use `{number}` for the digits without the leading
    `+`, or omit the placeholder for a fixed value.
    The default is E.164 (`+{number}`).
    
    When a number (DID) routes a call directly to this trunk, Bird sends
    the selected identity header (P-Asserted-Identity by default) when the value matches the
    carrier-delivered caller, including its configured number format, or is an
    E.164 number the workspace may present. Otherwise Bird omits the header.
    A Voice Sequence dialing this trunk can supply its own caller.
    If your PBX screens callers, verify that it accepts an ordinary call
    with the identity header absent before switching traffic.
    
    *
    * @param string|null $originationFormat
    *
    * @return self
    */
    public function setOriginationFormat(?string $originationFormat): self
    {
        $this->initialized['originationFormat'] = true;
        $this->originationFormat = $originationFormat;
        return $this;
    }
    /**
     * How this gateway formats the dialed number. In the template,
     * `{number}` represents the number without its leading `+`. The result
     * is placed before the `sip_uri` host. For example, `1234#{number}`
     * formats `+31201234567` as
     * `sip:1234#31201234567@pbx.example.com:5060`.
     * 
     * A gateway that has not asked for anything else reports `+{number}`,
     * which is E.164. A format with no `{number}` is dialed as it stands, so
     * every number the trunk answers reaches that one number.
     * 
     *
     * @return string|null
     */
    public function getDestinationFormat(): ?string
    {
        return $this->destinationFormat;
    }
    /**
    * How this gateway formats the dialed number. In the template,
    `{number}` represents the number without its leading `+`. The result
    is placed before the `sip_uri` host. For example, `1234#{number}`
    formats `+31201234567` as
    `sip:1234#31201234567@pbx.example.com:5060`.
    
    A gateway that has not asked for anything else reports `+{number}`,
    which is E.164. A format with no `{number}` is dialed as it stands, so
    every number the trunk answers reaches that one number.
    
    *
    * @param string|null $destinationFormat
    *
    * @return self
    */
    public function setDestinationFormat(?string $destinationFormat): self
    {
        $this->initialized['destinationFormat'] = true;
        $this->destinationFormat = $destinationFormat;
        return $this;
    }
    /**
     * A label for this gateway, shown wherever the trunk's inbound routing refers to it. `null` when none was given.
     * 
     *
     * @return string|null
     */
    public function getName(): ?string
    {
        return $this->name;
    }
    /**
     * A label for this gateway, shown wherever the trunk's inbound routing refers to it. `null` when none was given.
     *
     * @param string|null $name
     *
     * @return self
     */
    public function setName(?string $name): self
    {
        $this->initialized['name'] = true;
        $this->name = $name;
        return $this;
    }
    /**
     * @return \DateTime|null
     */
    public function getCreatedAt(): ?\DateTime
    {
        return $this->createdAt;
    }
    /**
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
     * @return \DateTime|null
     */
    public function getUpdatedAt(): ?\DateTime
    {
        return $this->updatedAt;
    }
    /**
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
