<?php

namespace MessageBird\Wire\Model;

class NumberBulkCancelResult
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
     * One outcome per number, in request order.
     *
     * @var list<NumberBulkCancelResultItem>|null
     */
    protected $data;
    /**
     * One outcome per number, in request order.
     *
     * @return list<NumberBulkCancelResultItem>|null
     */
    public function getData(): ?array
    {
        return $this->data;
    }
    /**
     * One outcome per number, in request order.
     *
     * @param list<NumberBulkCancelResultItem>|null $data
     *
     * @return self
     */
    public function setData(?array $data): self
    {
        $this->initialized['data'] = true;
        $this->data = $data;
        return $this;
    }
}
