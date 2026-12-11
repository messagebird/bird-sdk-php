<?php

namespace MessageBird\Wire\Model;

/**
 * A suggestion for raising this limit, based on your current plan and our published plans. A custom limit that holds your organization's limit regardless of plan gets `contact_sales`, because a plan change won't raise it. The limit is checked again when you send.
 * 
 * Included once you reach the limit, if you can read billing. It can be missing while billing data is unavailable. Try again later to get it.
 */
class EmailBroadcastLimitResolution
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
     * How you can raise the limit. More actions can be added later, so treat a value you don't recognize as no suggestion.
     * 
     * - `upgrade_plan`: move to the plan in `plan_id`, which has a higher limit.
     * - `contact_sales`: no published plan has a higher limit, or your organization has a custom limit that a plan change won't raise. Contact support to raise it.
     * 
     *
     * @var string|null
     */
    protected $action;
    /**
     * The plan to move to. Included only for `upgrade_plan`.
     *
     * @var string|null
     */
    protected $planId;
    /**
     * How you can raise the limit. More actions can be added later, so treat a value you don't recognize as no suggestion.
     * 
     * - `upgrade_plan`: move to the plan in `plan_id`, which has a higher limit.
     * - `contact_sales`: no published plan has a higher limit, or your organization has a custom limit that a plan change won't raise. Contact support to raise it.
     * 
     *
     * @return string|null
     */
    public function getAction(): ?string
    {
        return $this->action;
    }
    /**
    * How you can raise the limit. More actions can be added later, so treat a value you don't recognize as no suggestion.
    
    - `upgrade_plan`: move to the plan in `plan_id`, which has a higher limit.
    - `contact_sales`: no published plan has a higher limit, or your organization has a custom limit that a plan change won't raise. Contact support to raise it.
    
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
     * The plan to move to. Included only for `upgrade_plan`.
     *
     * @return string|null
     */
    public function getPlanId(): ?string
    {
        return $this->planId;
    }
    /**
     * The plan to move to. Included only for `upgrade_plan`.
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
}
