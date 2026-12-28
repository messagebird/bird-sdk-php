<?php

namespace MessageBird\Wire\Model;

/**
 * Purchase up to 20 one-time packages for new or existing eSIMs in one confirmed request. Each entry creates a separate order, including repeated identical entries.
 */
class EsimOrderBatchCreate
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
     * Purchases in submission order. All entries are validated and admitted together; provisioning and funding outcomes remain independent.
     *
     * @var list<EsimOrderBatchItem>|null
     */
    protected $orders;
    /**
     * Purchases in submission order. All entries are validated and admitted together; provisioning and funding outcomes remain independent.
     *
     * @return list<EsimOrderBatchItem>|null
     */
    public function getOrders(): ?array
    {
        return $this->orders;
    }
    /**
     * Purchases in submission order. All entries are validated and admitted together; provisioning and funding outcomes remain independent.
     *
     * @param list<EsimOrderBatchItem>|null $orders
     *
     * @return self
     */
    public function setOrders(?array $orders): self
    {
        $this->initialized['orders'] = true;
        $this->orders = $orders;
        return $this;
    }
}
