<?php

namespace MessageBird\Wire\Model;

/**
 * One registrable domain the run would count a day for.
 */
class EmailCompetitiveExplorationTarget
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
     * The registrable domain the day limit counts, such as `jcrew.com` for `e.jcrew.com`.
     *
     * @var string|null
     */
    protected $target;
    /**
     * Distinct UTC days the organization explored it this calendar month (UTC).
     *
     * @var int|null
     */
    protected $daysUsed;
    /**
     * Whether the run would count today as a new day; false when today is already counted.
     *
     * @var bool|null
     */
    protected $countsNewDay;
    /**
     * Whether this target has no day left, which refuses the run with `E24012`.
     *
     * @var bool|null
     */
    protected $blocked;
    /**
     * The registrable domain the day limit counts, such as `jcrew.com` for `e.jcrew.com`.
     *
     * @return string|null
     */
    public function getTarget(): ?string
    {
        return $this->target;
    }
    /**
     * The registrable domain the day limit counts, such as `jcrew.com` for `e.jcrew.com`.
     *
     * @param string|null $target
     *
     * @return self
     */
    public function setTarget(?string $target): self
    {
        $this->initialized['target'] = true;
        $this->target = $target;
        return $this;
    }
    /**
     * Distinct UTC days the organization explored it this calendar month (UTC).
     *
     * @return int|null
     */
    public function getDaysUsed(): ?int
    {
        return $this->daysUsed;
    }
    /**
     * Distinct UTC days the organization explored it this calendar month (UTC).
     *
     * @param int|null $daysUsed
     *
     * @return self
     */
    public function setDaysUsed(?int $daysUsed): self
    {
        $this->initialized['daysUsed'] = true;
        $this->daysUsed = $daysUsed;
        return $this;
    }
    /**
     * Whether the run would count today as a new day; false when today is already counted.
     *
     * @return bool|null
     */
    public function getCountsNewDay(): ?bool
    {
        return $this->countsNewDay;
    }
    /**
     * Whether the run would count today as a new day; false when today is already counted.
     *
     * @param bool|null $countsNewDay
     *
     * @return self
     */
    public function setCountsNewDay(?bool $countsNewDay): self
    {
        $this->initialized['countsNewDay'] = true;
        $this->countsNewDay = $countsNewDay;
        return $this;
    }
    /**
     * Whether this target has no day left, which refuses the run with `E24012`.
     *
     * @return bool|null
     */
    public function getBlocked(): ?bool
    {
        return $this->blocked;
    }
    /**
     * Whether this target has no day left, which refuses the run with `E24012`.
     *
     * @param bool|null $blocked
     *
     * @return self
     */
    public function setBlocked(?bool $blocked): self
    {
        $this->initialized['blocked'] = true;
        $this->blocked = $blocked;
        return $this;
    }
}
