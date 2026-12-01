<?php

namespace MessageBird\Wire\Model;

/**
 * The sending limit that stopped the broadcast the last time we checked. Sent to callers who can read the organization's billing; for others it is absent even while a limit applies.
 */
class EmailBroadcastFundingHoldLimit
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
     * Which sending limit stopped the broadcast. Apart from `daily_limit`, the values match `EmailSendAllowanceLimitReason` and mean the same thing.
     * 
     * - `daily_limit`: the organization's daily email limit. It resets at midnight UTC.
     * - `plan`: the organization's monthly email sending cap for the billing period: the plan's monthly email limit, or one we have set for the organization. It can be higher than the plan's included volume.
     * - `custom_limit`: a limit we have set for the organization. These limits currently report as `plan` or `daily_limit`. This value is declared in advance so reporting them as `custom_limit` will not be a breaking change.
     * - `overage_off`: email overage is turned off, so sending stops at the included volume.
     * - `overage_ceiling`: email overage is billed up to a configured multiple of the included volume, and the organization reached it.
     * - `overdue_payment`: an overdue payment pauses email overage, so sending stops at the included volume.
     * - `unfunded`: the balance cannot pay for email beyond the included volume.
     * 
     *
     * @var string|null
     */
    protected $key;
    /**
     * How many emails the limit allows. Absent for `overdue_payment` and `unfunded`, which are not a number you can raise.
     *
     * @var int|null
     */
    protected $value;
    /**
     * When the limit resets. Absent when it does not reset, such as for `overdue_payment`, `unfunded` or a limit of zero.
     *
     * @var \DateTime|null
     */
    protected $resetsAt;
    /**
     * Which sending limit stopped the broadcast. Apart from `daily_limit`, the values match `EmailSendAllowanceLimitReason` and mean the same thing.
     * 
     * - `daily_limit`: the organization's daily email limit. It resets at midnight UTC.
     * - `plan`: the organization's monthly email sending cap for the billing period: the plan's monthly email limit, or one we have set for the organization. It can be higher than the plan's included volume.
     * - `custom_limit`: a limit we have set for the organization. These limits currently report as `plan` or `daily_limit`. This value is declared in advance so reporting them as `custom_limit` will not be a breaking change.
     * - `overage_off`: email overage is turned off, so sending stops at the included volume.
     * - `overage_ceiling`: email overage is billed up to a configured multiple of the included volume, and the organization reached it.
     * - `overdue_payment`: an overdue payment pauses email overage, so sending stops at the included volume.
     * - `unfunded`: the balance cannot pay for email beyond the included volume.
     * 
     *
     * @return string|null
     */
    public function getKey(): ?string
    {
        return $this->key;
    }
    /**
    * Which sending limit stopped the broadcast. Apart from `daily_limit`, the values match `EmailSendAllowanceLimitReason` and mean the same thing.
    
    - `daily_limit`: the organization's daily email limit. It resets at midnight UTC.
    - `plan`: the organization's monthly email sending cap for the billing period: the plan's monthly email limit, or one we have set for the organization. It can be higher than the plan's included volume.
    - `custom_limit`: a limit we have set for the organization. These limits currently report as `plan` or `daily_limit`. This value is declared in advance so reporting them as `custom_limit` will not be a breaking change.
    - `overage_off`: email overage is turned off, so sending stops at the included volume.
    - `overage_ceiling`: email overage is billed up to a configured multiple of the included volume, and the organization reached it.
    - `overdue_payment`: an overdue payment pauses email overage, so sending stops at the included volume.
    - `unfunded`: the balance cannot pay for email beyond the included volume.
    
    *
    * @param string|null $key
    *
    * @return self
    */
    public function setKey(?string $key): self
    {
        $this->initialized['key'] = true;
        $this->key = $key;
        return $this;
    }
    /**
     * How many emails the limit allows. Absent for `overdue_payment` and `unfunded`, which are not a number you can raise.
     *
     * @return int|null
     */
    public function getValue(): ?int
    {
        return $this->value;
    }
    /**
     * How many emails the limit allows. Absent for `overdue_payment` and `unfunded`, which are not a number you can raise.
     *
     * @param int|null $value
     *
     * @return self
     */
    public function setValue(?int $value): self
    {
        $this->initialized['value'] = true;
        $this->value = $value;
        return $this;
    }
    /**
     * When the limit resets. Absent when it does not reset, such as for `overdue_payment`, `unfunded` or a limit of zero.
     *
     * @return \DateTime|null
     */
    public function getResetsAt(): ?\DateTime
    {
        return $this->resetsAt;
    }
    /**
     * When the limit resets. Absent when it does not reset, such as for `overdue_payment`, `unfunded` or a limit of zero.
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
}
