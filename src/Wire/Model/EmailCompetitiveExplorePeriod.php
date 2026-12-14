<?php

namespace MessageBird\Wire\Model;

/**
 * The window an Explore answer covers, as UTC dates, both inclusive.
 */
class EmailCompetitiveExplorePeriod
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
     * First UTC day of the window, inclusive.
     *
     * @var \DateTime|null
     */
    protected $from;
    /**
     * Last UTC day of the window, inclusive.
     *
     * @var \DateTime|null
     */
    protected $to;
    /**
     * First UTC day of the window, inclusive.
     *
     * @return \DateTime|null
     */
    public function getFrom(): ?\DateTime
    {
        return $this->from;
    }
    /**
     * First UTC day of the window, inclusive.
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
     * Last UTC day of the window, inclusive.
     *
     * @return \DateTime|null
     */
    public function getTo(): ?\DateTime
    {
        return $this->to;
    }
    /**
     * Last UTC day of the window, inclusive.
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
}
