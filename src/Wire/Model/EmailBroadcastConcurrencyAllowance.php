<?php

namespace MessageBird\Wire\Model;

/**
 * How many broadcasts can be in progress at once, and how many are in progress now. A broadcast's send quota leaves that broadcast out of the count. A broadcast is in progress from when it's accepted to send until it finishes, is canceled or pauses. That includes time spent waiting for funds or for an email sending limit. A scheduled broadcast isn't in progress until its send time.
 * 
 * When `active` reaches `limit`, sending a broadcast now returns `E10011`. A scheduled broadcast checks again at its send time and waits while the limit is reached. A `limit` of 0 means no broadcast can start until the limit is raised.
 */
class EmailBroadcastConcurrencyAllowance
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
     * Maximum number of broadcasts that can be in progress at once.
     * 
     *
     * @var int|null
     */
    protected $limit;
    /**
     * Number of broadcasts in progress now: accepted to send, sending, or waiting for funds. On a broadcast's send quota, that broadcast isn't counted.
     * 
     *
     * @var int|null
     */
    protected $active;
    /**
     * A suggestion for raising this limit, based on your current plan and our published plans. A custom limit that holds your organization's limit regardless of plan gets `contact_sales`, because a plan change won't raise it. The limit is checked again when you send.
     * 
     * Included once you reach the limit, if you can read billing. It can be missing while billing data is unavailable. Try again later to get it.
     * 
     *
     * @var EmailBroadcastLimitResolution|null
     */
    protected $resolution;
    /**
     * Maximum number of broadcasts that can be in progress at once.
     * 
     *
     * @return int|null
     */
    public function getLimit(): ?int
    {
        return $this->limit;
    }
    /**
     * Maximum number of broadcasts that can be in progress at once.
     *
     * @param int|null $limit
     *
     * @return self
     */
    public function setLimit(?int $limit): self
    {
        $this->initialized['limit'] = true;
        $this->limit = $limit;
        return $this;
    }
    /**
     * Number of broadcasts in progress now: accepted to send, sending, or waiting for funds. On a broadcast's send quota, that broadcast isn't counted.
     * 
     *
     * @return int|null
     */
    public function getActive(): ?int
    {
        return $this->active;
    }
    /**
     * Number of broadcasts in progress now: accepted to send, sending, or waiting for funds. On a broadcast's send quota, that broadcast isn't counted.
     *
     * @param int|null $active
     *
     * @return self
     */
    public function setActive(?int $active): self
    {
        $this->initialized['active'] = true;
        $this->active = $active;
        return $this;
    }
    /**
     * A suggestion for raising this limit, based on your current plan and our published plans. A custom limit that holds your organization's limit regardless of plan gets `contact_sales`, because a plan change won't raise it. The limit is checked again when you send.
     * 
     * Included once you reach the limit, if you can read billing. It can be missing while billing data is unavailable. Try again later to get it.
     * 
     *
     * @return EmailBroadcastLimitResolution|null
     */
    public function getResolution(): ?EmailBroadcastLimitResolution
    {
        return $this->resolution;
    }
    /**
    * A suggestion for raising this limit, based on your current plan and our published plans. A custom limit that holds your organization's limit regardless of plan gets `contact_sales`, because a plan change won't raise it. The limit is checked again when you send.
    
    Included once you reach the limit, if you can read billing. It can be missing while billing data is unavailable. Try again later to get it.
    
    *
    * @param EmailBroadcastLimitResolution|null $resolution
    *
    * @return self
    */
    public function setResolution(?EmailBroadcastLimitResolution $resolution): self
    {
        $this->initialized['resolution'] = true;
        $this->resolution = $resolution;
        return $this;
    }
}
