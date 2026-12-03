<?php

namespace MessageBird\Wire\Model;

class NumberBulkCancel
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
     * Select up to 25 distinct numbers from one workspace.
     *
     * @var list<string>|null
     */
    protected $numberIds;
    /**
     * Select up to 25 distinct numbers from one workspace.
     *
     * @return list<string>|null
     */
    public function getNumberIds(): ?array
    {
        return $this->numberIds;
    }
    /**
     * Select up to 25 distinct numbers from one workspace.
     *
     * @param list<string>|null $numberIds
     *
     * @return self
     */
    public function setNumberIds(?array $numberIds): self
    {
        $this->initialized['numberIds'] = true;
        $this->numberIds = $numberIds;
        return $this;
    }
}
