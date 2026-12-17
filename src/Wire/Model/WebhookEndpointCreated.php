<?php

namespace MessageBird\Wire\Model;

class WebhookEndpointCreated extends \ArrayObject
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
     * HTTPS URL where the API delivers events for this endpoint.
     *
     * @var string|null
     */
    protected $url;
    /**
     * Human-readable label for the endpoint.
     *
     * @var string|null
     */
    protected $description;
    /**
     * Mailbox scope configured through filter, or null.
     *
     * @var WebhookEndpointFilter|null
     */
    protected $filter;
    /**
     * Event types this endpoint is subscribed to; only matching events are delivered. Change the set with [Update a webhook endpoint](/docs/api/reference/update-webhook).
     * 
     *
     * @var list<string>|null
     */
    protected $events;
    /**
     * Delivery state of the endpoint.
     * 
     * - `active`: The initial state; events are being delivered normally.
     * - `degraded`: Recent deliveries are failing. We keep delivering and retrying,
     *   and the endpoint returns to `active` automatically once deliveries succeed
     *   again.
     * - `paused`: All delivery is stopped, either because an update set `status` to
     *   `paused` or automatically after sustained delivery failures. A paused endpoint
     *   never resumes on its own: re-enable it with
     *   [Update a webhook endpoint](/docs/api/reference/update-webhook), then
     *   [Replay failed deliveries](/docs/api/reference/create-webhook-replay) to
     *   recover the deliveries that failed before the pause. Events that arrived
     *   while it was paused were never attempted, so a replay does not reach them.
     * 
     *
     * @var string|null
     */
    protected $status;
    /**
     * How each delivery to the endpoint is built.
     *
     * @var mixed|null
     */
    protected $destination;
    /**
     * What to do next with this endpoint. The responses that create or update a connector endpoint suggest testing it. A test can trigger a real routine run or only read the connected platform, depending on the connector. Other responses that return one endpoint return an empty list, and lists omit it.
     *
     * @var list<NextAction>|null
     */
    protected $next;
    /**
     * Linked workspace OAuth profile ID (`wop_` prefix), or null when unlinked.
     *
     * @var string|null
     */
    protected $oauthProfileId;
    /**
     * @var \DateTime|null
     */
    protected $createdAt;
    /**
     * @var \DateTime|null
     */
    protected $updatedAt;
    /**
     * Signing secret for this endpoint (`whsec_` prefix), used to verify every delivery signature. Present in this response only: store it immediately, it cannot be retrieved again. If you lose it, mint a new one with [Rotate webhook signing secret](/docs/api/reference/rotate-webhook-secret).
     * 
     *
     * @var string|null
     */
    protected $secret;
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
     * HTTPS URL where the API delivers events for this endpoint.
     *
     * @return string|null
     */
    public function getUrl(): ?string
    {
        return $this->url;
    }
    /**
     * HTTPS URL where the API delivers events for this endpoint.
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
     * Human-readable label for the endpoint.
     *
     * @return string|null
     */
    public function getDescription(): ?string
    {
        return $this->description;
    }
    /**
     * Human-readable label for the endpoint.
     *
     * @param string|null $description
     *
     * @return self
     */
    public function setDescription(?string $description): self
    {
        $this->initialized['description'] = true;
        $this->description = $description;
        return $this;
    }
    /**
     * Mailbox scope configured through filter, or null.
     *
     * @return WebhookEndpointFilter|null
     */
    public function getFilter(): ?WebhookEndpointFilter
    {
        return $this->filter;
    }
    /**
     * Mailbox scope configured through filter, or null.
     *
     * @param WebhookEndpointFilter|null $filter
     *
     * @return self
     */
    public function setFilter(?WebhookEndpointFilter $filter): self
    {
        $this->initialized['filter'] = true;
        $this->filter = $filter;
        return $this;
    }
    /**
     * Event types this endpoint is subscribed to; only matching events are delivered. Change the set with [Update a webhook endpoint](/docs/api/reference/update-webhook).
     * 
     *
     * @return list<string>|null
     */
    public function getEvents(): ?array
    {
        return $this->events;
    }
    /**
     * Event types this endpoint is subscribed to; only matching events are delivered. Change the set with [Update a webhook endpoint](/docs/api/reference/update-webhook).
     *
     * @param list<string>|null $events
     *
     * @return self
     */
    public function setEvents(?array $events): self
    {
        $this->initialized['events'] = true;
        $this->events = $events;
        return $this;
    }
    /**
     * Delivery state of the endpoint.
     * 
     * - `active`: The initial state; events are being delivered normally.
     * - `degraded`: Recent deliveries are failing. We keep delivering and retrying,
     *   and the endpoint returns to `active` automatically once deliveries succeed
     *   again.
     * - `paused`: All delivery is stopped, either because an update set `status` to
     *   `paused` or automatically after sustained delivery failures. A paused endpoint
     *   never resumes on its own: re-enable it with
     *   [Update a webhook endpoint](/docs/api/reference/update-webhook), then
     *   [Replay failed deliveries](/docs/api/reference/create-webhook-replay) to
     *   recover the deliveries that failed before the pause. Events that arrived
     *   while it was paused were never attempted, so a replay does not reach them.
     * 
     *
     * @return string|null
     */
    public function getStatus(): ?string
    {
        return $this->status;
    }
    /**
    * Delivery state of the endpoint.
    
    - `active`: The initial state; events are being delivered normally.
    - `degraded`: Recent deliveries are failing. We keep delivering and retrying,
     and the endpoint returns to `active` automatically once deliveries succeed
     again.
    - `paused`: All delivery is stopped, either because an update set `status` to
     `paused` or automatically after sustained delivery failures. A paused endpoint
     never resumes on its own: re-enable it with
     [Update a webhook endpoint](/docs/api/reference/update-webhook), then
     [Replay failed deliveries](/docs/api/reference/create-webhook-replay) to
     recover the deliveries that failed before the pause. Events that arrived
     while it was paused were never attempted, so a replay does not reach them.
    
    *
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
     * How each delivery to the endpoint is built.
     *
     * @return mixed
     */
    public function getDestination()
    {
        return $this->destination;
    }
    /**
     * How each delivery to the endpoint is built.
     *
     * @param mixed $destination
     *
     * @return self
     */
    public function setDestination($destination): self
    {
        $this->initialized['destination'] = true;
        $this->destination = $destination;
        return $this;
    }
    /**
     * What to do next with this endpoint. The responses that create or update a connector endpoint suggest testing it. A test can trigger a real routine run or only read the connected platform, depending on the connector. Other responses that return one endpoint return an empty list, and lists omit it.
     *
     * @return list<NextAction>|null
     */
    public function getNext(): ?array
    {
        return $this->next;
    }
    /**
     * What to do next with this endpoint. The responses that create or update a connector endpoint suggest testing it. A test can trigger a real routine run or only read the connected platform, depending on the connector. Other responses that return one endpoint return an empty list, and lists omit it.
     *
     * @param list<NextAction>|null $next
     *
     * @return self
     */
    public function setNext(?array $next): self
    {
        $this->initialized['next'] = true;
        $this->next = $next;
        return $this;
    }
    /**
     * Linked workspace OAuth profile ID (`wop_` prefix), or null when unlinked.
     *
     * @return string|null
     */
    public function getOauthProfileId(): ?string
    {
        return $this->oauthProfileId;
    }
    /**
     * Linked workspace OAuth profile ID (`wop_` prefix), or null when unlinked.
     *
     * @param string|null $oauthProfileId
     *
     * @return self
     */
    public function setOauthProfileId(?string $oauthProfileId): self
    {
        $this->initialized['oauthProfileId'] = true;
        $this->oauthProfileId = $oauthProfileId;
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
    /**
     * Signing secret for this endpoint (`whsec_` prefix), used to verify every delivery signature. Present in this response only: store it immediately, it cannot be retrieved again. If you lose it, mint a new one with [Rotate webhook signing secret](/docs/api/reference/rotate-webhook-secret).
     * 
     *
     * @return string|null
     */
    public function getSecret(): ?string
    {
        return $this->secret;
    }
    /**
     * Signing secret for this endpoint (`whsec_` prefix), used to verify every delivery signature. Present in this response only: store it immediately, it cannot be retrieved again. If you lose it, mint a new one with [Rotate webhook signing secret](/docs/api/reference/rotate-webhook-secret).
     *
     * @param string|null $secret
     *
     * @return self
     */
    public function setSecret(?string $secret): self
    {
        $this->initialized['secret'] = true;
        $this->secret = $secret;
        return $this;
    }
}
