<?php

namespace MessageBird\Wire\Model;

/**
 * A window on one date when calls are not taken, such as a public holiday. It applies on top of the weekly hours, and one date can hold several windows.
 */
class WhatsAppNumberCallHoliday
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
     * The date, in the timezone of the call hours. WhatsApp refuses a date in the past.
     *
     * @var \DateTime|null
     */
    protected $date;
    /**
     * When calls stop being taken.
     *
     * @var string|null
     */
    protected $start;
    /**
     * When calls are taken again, after `start`. Use `23:59` for the rest of the day.
     *
     * @var string|null
     */
    protected $end;
    /**
     * The date, in the timezone of the call hours. WhatsApp refuses a date in the past.
     *
     * @return \DateTime|null
     */
    public function getDate(): ?\DateTime
    {
        return $this->date;
    }
    /**
     * The date, in the timezone of the call hours. WhatsApp refuses a date in the past.
     *
     * @param \DateTime|null $date
     *
     * @return self
     */
    public function setDate(?\DateTime $date): self
    {
        $this->initialized['date'] = true;
        $this->date = $date;
        return $this;
    }
    /**
     * When calls stop being taken.
     *
     * @return string|null
     */
    public function getStart(): ?string
    {
        return $this->start;
    }
    /**
     * When calls stop being taken.
     *
     * @param string|null $start
     *
     * @return self
     */
    public function setStart(?string $start): self
    {
        $this->initialized['start'] = true;
        $this->start = $start;
        return $this;
    }
    /**
     * When calls are taken again, after `start`. Use `23:59` for the rest of the day.
     *
     * @return string|null
     */
    public function getEnd(): ?string
    {
        return $this->end;
    }
    /**
     * When calls are taken again, after `start`. Use `23:59` for the rest of the day.
     *
     * @param string|null $end
     *
     * @return self
     */
    public function setEnd(?string $end): self
    {
        $this->initialized['end'] = true;
        $this->end = $end;
        return $this;
    }
}
