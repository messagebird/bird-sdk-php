<?php

namespace MessageBird\Wire\Model;

/**
 * How many broadcasts you can send in the current period, and how many you have left. Each broadcast counts as one, however many emails it sends. The period is your billing period, or the current UTC day when you don't have a current billing period.
 * 
 * Sending or scheduling a broadcast for the first time, including creating it with `send`, uses one broadcast from the period you're in when you make the request, whatever its scheduled send time. Sending a broadcast that's already scheduled doesn't use another. `send_at` on the send-quota request doesn't change these numbers.
 */
class EmailBroadcastCountAllowance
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
     * Maximum number of broadcasts you can send in this period.
     * 
     *
     * @var int|null
     */
    protected $limit;
    /**
     * Number of broadcasts you have left in this period. At 0, you can't send or schedule a new broadcast until `resets_at`. A `limit` of 0 doesn't reset, so it has to be raised first.
     * 
     *
     * @var int|null
     */
    protected $remaining;
    /**
     * When this period ends and your broadcast count starts again from 0. This is the end of your billing period, or the end of the UTC day when you don't have a current billing period.
     * 
     *
     * @var \DateTime|null
     */
    protected $resetsAt;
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
     * Maximum number of broadcasts you can send in this period.
     * 
     *
     * @return int|null
     */
    public function getLimit(): ?int
    {
        return $this->limit;
    }
    /**
     * Maximum number of broadcasts you can send in this period.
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
     * Number of broadcasts you have left in this period. At 0, you can't send or schedule a new broadcast until `resets_at`. A `limit` of 0 doesn't reset, so it has to be raised first.
     * 
     *
     * @return int|null
     */
    public function getRemaining(): ?int
    {
        return $this->remaining;
    }
    /**
     * Number of broadcasts you have left in this period. At 0, you can't send or schedule a new broadcast until `resets_at`. A `limit` of 0 doesn't reset, so it has to be raised first.
     *
     * @param int|null $remaining
     *
     * @return self
     */
    public function setRemaining(?int $remaining): self
    {
        $this->initialized['remaining'] = true;
        $this->remaining = $remaining;
        return $this;
    }
    /**
     * When this period ends and your broadcast count starts again from 0. This is the end of your billing period, or the end of the UTC day when you don't have a current billing period.
     * 
     *
     * @return \DateTime|null
     */
    public function getResetsAt(): ?\DateTime
    {
        return $this->resetsAt;
    }
    /**
     * When this period ends and your broadcast count starts again from 0. This is the end of your billing period, or the end of the UTC day when you don't have a current billing period.
     *
     * @param \DateTime|null $resetsAt
     *
     * @return self
     */
    public function setResetsAt(?\DateTime $resetsAt): self
    {
        $this->initialized['resetsAt'] = true;
        $this->resetsAt = $resetsAt;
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
