<?php

namespace MessageBird\Wire\Model;

/**
 * A suggestion for raising the limit in `limit`, based on your current plan and the published plans. It is advice: a limit we set for your organization, for example, stays after a plan change. Resuming the broadcast checks the limits: it sends what fits, or returns an error that names the limit. A later read can still show the previous suggestion, or none. Sent to callers who can read the organization's billing.
 */
class EmailBroadcastFundingHoldResolution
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
     * What can raise the limit that stopped the broadcast.
     * 
     * - `upgrade_plan`: switch to the plan in `plan_id`, which has a higher limit.
     * - `enable_overage`: turn email overage on, so sending can continue past the included volume.
     * - `pay_invoice`: pay the overdue invoice.
     * - `add_funds`: add funds to the balance.
     * - `wait_for_reset`: no published plan raises the limit. It resets at `resets_at`.
     * - `contact_sales`: no published plan raises the limit. Contact Bird to raise it.
     * 
     *
     * @var string|null
     */
    protected $action;
    /**
     * The plan to switch to. Present only for `upgrade_plan`.
     *
     * @var string|null
     */
    protected $planId;
    /**
     * When the limit resets. Present only for `wait_for_reset`.
     *
     * @var \DateTime|null
     */
    protected $resetsAt;
    /**
     * What can raise the limit that stopped the broadcast.
     * 
     * - `upgrade_plan`: switch to the plan in `plan_id`, which has a higher limit.
     * - `enable_overage`: turn email overage on, so sending can continue past the included volume.
     * - `pay_invoice`: pay the overdue invoice.
     * - `add_funds`: add funds to the balance.
     * - `wait_for_reset`: no published plan raises the limit. It resets at `resets_at`.
     * - `contact_sales`: no published plan raises the limit. Contact Bird to raise it.
     * 
     *
     * @return string|null
     */
    public function getAction(): ?string
    {
        return $this->action;
    }
    /**
    * What can raise the limit that stopped the broadcast.
    
    - `upgrade_plan`: switch to the plan in `plan_id`, which has a higher limit.
    - `enable_overage`: turn email overage on, so sending can continue past the included volume.
    - `pay_invoice`: pay the overdue invoice.
    - `add_funds`: add funds to the balance.
    - `wait_for_reset`: no published plan raises the limit. It resets at `resets_at`.
    - `contact_sales`: no published plan raises the limit. Contact Bird to raise it.
    
    *
    * @param string|null $action
    *
    * @return self
    */
    public function setAction(?string $action): self
    {
        $this->initialized['action'] = true;
        $this->action = $action;
        return $this;
    }
    /**
     * The plan to switch to. Present only for `upgrade_plan`.
     *
     * @return string|null
     */
    public function getPlanId(): ?string
    {
        return $this->planId;
    }
    /**
     * The plan to switch to. Present only for `upgrade_plan`.
     *
     * @param string|null $planId
     *
     * @return self
     */
    public function setPlanId(?string $planId): self
    {
        $this->initialized['planId'] = true;
        $this->planId = $planId;
        return $this;
    }
    /**
     * When the limit resets. Present only for `wait_for_reset`.
     *
     * @return \DateTime|null
     */
    public function getResetsAt(): ?\DateTime
    {
        return $this->resetsAt;
    }
    /**
     * When the limit resets. Present only for `wait_for_reset`.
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
