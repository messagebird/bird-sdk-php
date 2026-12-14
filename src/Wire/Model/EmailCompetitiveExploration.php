<?php

namespace MessageBird\Wire\Model;

/**
 * The organization's Explore plan limits and the days the run would use.
 */
class EmailCompetitiveExploration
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
     * Distinct UTC days per calendar month the organization may explore one registrable domain; null when unlimited. A limit of 31 never refuses.
     * 
     *
     * @var int|null
     */
    protected $daysLimit;
    /**
     * How many days back from today a window may start.
     *
     * @var int|null
     */
    protected $historyDaysMax;
    /**
     * One entry per registrable domain the run counts a day for; empty for reads that count none.
     * 
     *
     * @var list<EmailCompetitiveExplorationTarget>|null
     */
    protected $targets;
    /**
     * Distinct UTC days per calendar month the organization may explore one registrable domain; null when unlimited. A limit of 31 never refuses.
     * 
     *
     * @return int|null
     */
    public function getDaysLimit(): ?int
    {
        return $this->daysLimit;
    }
    /**
     * Distinct UTC days per calendar month the organization may explore one registrable domain; null when unlimited. A limit of 31 never refuses.
     *
     * @param int|null $daysLimit
     *
     * @return self
     */
    public function setDaysLimit(?int $daysLimit): self
    {
        $this->initialized['daysLimit'] = true;
        $this->daysLimit = $daysLimit;
        return $this;
    }
    /**
     * How many days back from today a window may start.
     *
     * @return int|null
     */
    public function getHistoryDaysMax(): ?int
    {
        return $this->historyDaysMax;
    }
    /**
     * How many days back from today a window may start.
     *
     * @param int|null $historyDaysMax
     *
     * @return self
     */
    public function setHistoryDaysMax(?int $historyDaysMax): self
    {
        $this->initialized['historyDaysMax'] = true;
        $this->historyDaysMax = $historyDaysMax;
        return $this;
    }
    /**
     * One entry per registrable domain the run counts a day for; empty for reads that count none.
     * 
     *
     * @return list<EmailCompetitiveExplorationTarget>|null
     */
    public function getTargets(): ?array
    {
        return $this->targets;
    }
    /**
     * One entry per registrable domain the run counts a day for; empty for reads that count none.
     *
     * @param list<EmailCompetitiveExplorationTarget>|null $targets
     *
     * @return self
     */
    public function setTargets(?array $targets): self
    {
        $this->initialized['targets'] = true;
        $this->targets = $targets;
        return $this;
    }
}
