<?php

namespace MessageBird\Wire\Model;

/**
 * Time range and cause for an `E01038` refusal when requested tag statistics span buckets affected by monthly tag cardinality caps or an ingestion gap.
 */
class IncompletePeriodErrorContext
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
     * Tag name whose statistics were incomplete in the window. Omitted when the incomplete window is not scoped to a single tag name.
     *
     * @var string|null
     */
    protected $tagName;
    /**
     * Inclusive UTC start of the incomplete sub-range inside the requested window.
     *
     * @var \DateTime|null
     */
    protected $from;
    /**
     * Exclusive UTC end of the incomplete sub-range inside the requested window.
     *
     * @var \DateTime|null
     */
    protected $to;
    /**
     * Why per-value tag statistics are unavailable across `[from, to)`: `value_limit_exceeded` when distinct values for `tag_name` exceeded its monthly share, `pair_budget_exceeded` when the workspace exhausted its monthly `(tag_name, tag_value)` pair budget before admitting `tag_name`, or `window_incomplete` when an ingestion gap or cold restore prevented exact per-value verification.
     * 
     *
     * @var string|null
     */
    protected $reason;
    /**
     * Which period failed completeness verification: `current` for the primary `[from, to]` request window, or `previous_comparison` when `compare=previous_period` was requested and only the prior comparison window was incomplete.
     * 
     *
     * @var string|null
     */
    protected $window;
    /**
     * Tag name whose statistics were incomplete in the window. Omitted when the incomplete window is not scoped to a single tag name.
     *
     * @return string|null
     */
    public function getTagName(): ?string
    {
        return $this->tagName;
    }
    /**
     * Tag name whose statistics were incomplete in the window. Omitted when the incomplete window is not scoped to a single tag name.
     *
     * @param string|null $tagName
     *
     * @return self
     */
    public function setTagName(?string $tagName): self
    {
        $this->initialized['tagName'] = true;
        $this->tagName = $tagName;
        return $this;
    }
    /**
     * Inclusive UTC start of the incomplete sub-range inside the requested window.
     *
     * @return \DateTime|null
     */
    public function getFrom(): ?\DateTime
    {
        return $this->from;
    }
    /**
     * Inclusive UTC start of the incomplete sub-range inside the requested window.
     *
     * @param \DateTime|null $from
     *
     * @return self
     */
    public function setFrom(?\DateTime $from): self
    {
        $this->initialized['from'] = true;
        $this->from = $from;
        return $this;
    }
    /**
     * Exclusive UTC end of the incomplete sub-range inside the requested window.
     *
     * @return \DateTime|null
     */
    public function getTo(): ?\DateTime
    {
        return $this->to;
    }
    /**
     * Exclusive UTC end of the incomplete sub-range inside the requested window.
     *
     * @param \DateTime|null $to
     *
     * @return self
     */
    public function setTo(?\DateTime $to): self
    {
        $this->initialized['to'] = true;
        $this->to = $to;
        return $this;
    }
    /**
     * Why per-value tag statistics are unavailable across `[from, to)`: `value_limit_exceeded` when distinct values for `tag_name` exceeded its monthly share, `pair_budget_exceeded` when the workspace exhausted its monthly `(tag_name, tag_value)` pair budget before admitting `tag_name`, or `window_incomplete` when an ingestion gap or cold restore prevented exact per-value verification.
     * 
     *
     * @return string|null
     */
    public function getReason(): ?string
    {
        return $this->reason;
    }
    /**
     * Why per-value tag statistics are unavailable across `[from, to)`: `value_limit_exceeded` when distinct values for `tag_name` exceeded its monthly share, `pair_budget_exceeded` when the workspace exhausted its monthly `(tag_name, tag_value)` pair budget before admitting `tag_name`, or `window_incomplete` when an ingestion gap or cold restore prevented exact per-value verification.
     *
     * @param string|null $reason
     *
     * @return self
     */
    public function setReason(?string $reason): self
    {
        $this->initialized['reason'] = true;
        $this->reason = $reason;
        return $this;
    }
    /**
     * Which period failed completeness verification: `current` for the primary `[from, to]` request window, or `previous_comparison` when `compare=previous_period` was requested and only the prior comparison window was incomplete.
     * 
     *
     * @return string|null
     */
    public function getWindow(): ?string
    {
        return $this->window;
    }
    /**
     * Which period failed completeness verification: `current` for the primary `[from, to]` request window, or `previous_comparison` when `compare=previous_period` was requested and only the prior comparison window was incomplete.
     *
     * @param string|null $window
     *
     * @return self
     */
    public function setWindow(?string $window): self
    {
        $this->initialized['window'] = true;
        $this->window = $window;
        return $this;
    }
}
