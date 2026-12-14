<?php

namespace MessageBird\Wire\Model;

/**
 * A change to the gateway's address, its place in the order, or how it wants numbers spelled. Every field is optional; an omitted field is left unchanged.
 */
class VoiceTrunkGatewayUpdate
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
     * SIP URI an inbound call to this trunk should be forwarded to. Give the host only, with an optional port: which number is dialed there comes from `destination_format`, so a URI carrying a user part is rejected.
     * 
     *
     * @var string|null
     */
    protected $sipUri;
    /**
     * The gateway's place in the trunk's **All gateways (automatic)** hunt group, which tries the lowest priority first. Give two gateways the same priority to share calls between them evenly. Hunt groups you build in the trunk's inbound routing in the dashboard set their own order.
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
     * Send an empty string to restore E.164 (`+{number}`).
     * A format can contain digits, letters and
     * the characters `-_.!~*'()&=+$,;?/%#`. Use `{number}` at most once.
     * Other placeholders are rejected.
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
     * How this gateway formats the dialed number. In the template, `{number}`
     * represents the number without its leading `+`. The result is placed before
     * the `sip_uri` host. For example, `1234#{number}` formats `+31201234567` as
     * `sip:1234#31201234567@pbx.example.com:5060`.
     * 
     * Send an empty string to go back to E.164, which is `+{number}`. A format
     * with no `{number}` at all sends every number this trunk answers to one fixed
     * number, so `777000447973` reaches `sip:777000447973@pbx.example.com:5060`
     * whatever was dialed. The same rules as `origination_format` apply to what
     * the template may contain.
     * 
     *
     * @var string|null
     */
    protected $destinationFormat;
    /**
     * A label for this gateway, shown wherever the trunk's inbound routing refers to it. `null` removes it.
     *
     * @var string|null
     */
    protected $name;
    /**
     * SIP URI an inbound call to this trunk should be forwarded to. Give the host only, with an optional port: which number is dialed there comes from `destination_format`, so a URI carrying a user part is rejected.
     * 
     *
     * @return string|null
     */
    public function getSipUri(): ?string
    {
        return $this->sipUri;
    }
    /**
     * SIP URI an inbound call to this trunk should be forwarded to. Give the host only, with an optional port: which number is dialed there comes from `destination_format`, so a URI carrying a user part is rejected.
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
     * The gateway's place in the trunk's **All gateways (automatic)** hunt group, which tries the lowest priority first. Give two gateways the same priority to share calls between them evenly. Hunt groups you build in the trunk's inbound routing in the dashboard set their own order.
     * 
     *
     * @return int|null
     */
    public function getPriority(): ?int
    {
        return $this->priority;
    }
    /**
     * The gateway's place in the trunk's **All gateways (automatic)** hunt group, which tries the lowest priority first. Give two gateways the same priority to share calls between them evenly. Hunt groups you build in the trunk's inbound routing in the dashboard set their own order.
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
     * Send an empty string to restore E.164 (`+{number}`).
     * A format can contain digits, letters and
     * the characters `-_.!~*'()&=+$,;?/%#`. Use `{number}` at most once.
     * Other placeholders are rejected.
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
    Send an empty string to restore E.164 (`+{number}`).
    A format can contain digits, letters and
    the characters `-_.!~*'()&=+$,;?/%#`. Use `{number}` at most once.
    Other placeholders are rejected.
    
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
     * How this gateway formats the dialed number. In the template, `{number}`
     * represents the number without its leading `+`. The result is placed before
     * the `sip_uri` host. For example, `1234#{number}` formats `+31201234567` as
     * `sip:1234#31201234567@pbx.example.com:5060`.
     * 
     * Send an empty string to go back to E.164, which is `+{number}`. A format
     * with no `{number}` at all sends every number this trunk answers to one fixed
     * number, so `777000447973` reaches `sip:777000447973@pbx.example.com:5060`
     * whatever was dialed. The same rules as `origination_format` apply to what
     * the template may contain.
     * 
     *
     * @return string|null
     */
    public function getDestinationFormat(): ?string
    {
        return $this->destinationFormat;
    }
    /**
    * How this gateway formats the dialed number. In the template, `{number}`
    represents the number without its leading `+`. The result is placed before
    the `sip_uri` host. For example, `1234#{number}` formats `+31201234567` as
    `sip:1234#31201234567@pbx.example.com:5060`.
    
    Send an empty string to go back to E.164, which is `+{number}`. A format
    with no `{number}` at all sends every number this trunk answers to one fixed
    number, so `777000447973` reaches `sip:777000447973@pbx.example.com:5060`
    whatever was dialed. The same rules as `origination_format` apply to what
    the template may contain.
    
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
     * A label for this gateway, shown wherever the trunk's inbound routing refers to it. `null` removes it.
     *
     * @return string|null
     */
    public function getName(): ?string
    {
        return $this->name;
    }
    /**
     * A label for this gateway, shown wherever the trunk's inbound routing refers to it. `null` removes it.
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
}
