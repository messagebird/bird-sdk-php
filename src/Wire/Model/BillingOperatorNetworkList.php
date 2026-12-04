<?php

namespace MessageBird\Wire\Model;

class BillingOperatorNetworkList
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
     * @var list<BillingOperatorNetwork>|null
     */
    protected $data;
    /**
     * @return list<BillingOperatorNetwork>|null
     */
    public function getData(): ?array
    {
        return $this->data;
    }
    /**
     * @param list<BillingOperatorNetwork>|null $data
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
