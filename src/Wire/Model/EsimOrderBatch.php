<?php

namespace MessageBird\Wire\Model;

/**
 * A group of independently fulfilled eSIM orders. Order position is stable. Read each order for funding, provisioning and any credit; admission does not guarantee delivery.
 */
class EsimOrderBatch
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
     * When all orders in the batch were admitted.
     *
     * @var \DateTime|null
     */
    protected $createdAt;
    /**
     * Current individual orders, in submission order. Completed orders identify the eSIM and package; failed orders carry their failure and any credit reference.
     *
     * @var list<EsimOrder>|null
     */
    protected $orders;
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
     * When all orders in the batch were admitted.
     *
     * @return \DateTime|null
     */
    public function getCreatedAt(): ?\DateTime
    {
        return $this->createdAt;
    }
    /**
     * When all orders in the batch were admitted.
     *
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
     * Current individual orders, in submission order. Completed orders identify the eSIM and package; failed orders carry their failure and any credit reference.
     *
     * @return list<EsimOrder>|null
     */
    public function getOrders(): ?array
    {
        return $this->orders;
    }
    /**
     * Current individual orders, in submission order. Completed orders identify the eSIM and package; failed orders carry their failure and any credit reference.
     *
     * @param list<EsimOrder>|null $orders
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
