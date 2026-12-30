<?php

namespace MessageBird\Wire\Model;

/**
 * The hours calls are taken on each day of the week, at most two spans a day. An empty list closes that day. At least one day has hours.
 */
class WhatsAppNumberCallHoursWeekly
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
     * The spans calls are taken in on one day. An empty list closes the day.
     *
     * @var list<WhatsAppNumberCallHoursRange>|null
     */
    protected $monday;
    /**
     * The spans calls are taken in on one day. An empty list closes the day.
     *
     * @var list<WhatsAppNumberCallHoursRange>|null
     */
    protected $tuesday;
    /**
     * The spans calls are taken in on one day. An empty list closes the day.
     *
     * @var list<WhatsAppNumberCallHoursRange>|null
     */
    protected $wednesday;
    /**
     * The spans calls are taken in on one day. An empty list closes the day.
     *
     * @var list<WhatsAppNumberCallHoursRange>|null
     */
    protected $thursday;
    /**
     * The spans calls are taken in on one day. An empty list closes the day.
     *
     * @var list<WhatsAppNumberCallHoursRange>|null
     */
    protected $friday;
    /**
     * The spans calls are taken in on one day. An empty list closes the day.
     *
     * @var list<WhatsAppNumberCallHoursRange>|null
     */
    protected $saturday;
    /**
     * The spans calls are taken in on one day. An empty list closes the day.
     *
     * @var list<WhatsAppNumberCallHoursRange>|null
     */
    protected $sunday;
    /**
     * The spans calls are taken in on one day. An empty list closes the day.
     *
     * @return list<WhatsAppNumberCallHoursRange>|null
     */
    public function getMonday(): ?array
    {
        return $this->monday;
    }
    /**
     * The spans calls are taken in on one day. An empty list closes the day.
     *
     * @param list<WhatsAppNumberCallHoursRange>|null $monday
     *
     * @return self
     */
    public function setMonday(?array $monday): self
    {
        $this->initialized['monday'] = true;
        $this->monday = $monday;
        return $this;
    }
    /**
     * The spans calls are taken in on one day. An empty list closes the day.
     *
     * @return list<WhatsAppNumberCallHoursRange>|null
     */
    public function getTuesday(): ?array
    {
        return $this->tuesday;
    }
    /**
     * The spans calls are taken in on one day. An empty list closes the day.
     *
     * @param list<WhatsAppNumberCallHoursRange>|null $tuesday
     *
     * @return self
     */
    public function setTuesday(?array $tuesday): self
    {
        $this->initialized['tuesday'] = true;
        $this->tuesday = $tuesday;
        return $this;
    }
    /**
     * The spans calls are taken in on one day. An empty list closes the day.
     *
     * @return list<WhatsAppNumberCallHoursRange>|null
     */
    public function getWednesday(): ?array
    {
        return $this->wednesday;
    }
    /**
     * The spans calls are taken in on one day. An empty list closes the day.
     *
     * @param list<WhatsAppNumberCallHoursRange>|null $wednesday
     *
     * @return self
     */
    public function setWednesday(?array $wednesday): self
    {
        $this->initialized['wednesday'] = true;
        $this->wednesday = $wednesday;
        return $this;
    }
    /**
     * The spans calls are taken in on one day. An empty list closes the day.
     *
     * @return list<WhatsAppNumberCallHoursRange>|null
     */
    public function getThursday(): ?array
    {
        return $this->thursday;
    }
    /**
     * The spans calls are taken in on one day. An empty list closes the day.
     *
     * @param list<WhatsAppNumberCallHoursRange>|null $thursday
     *
     * @return self
     */
    public function setThursday(?array $thursday): self
    {
        $this->initialized['thursday'] = true;
        $this->thursday = $thursday;
        return $this;
    }
    /**
     * The spans calls are taken in on one day. An empty list closes the day.
     *
     * @return list<WhatsAppNumberCallHoursRange>|null
     */
    public function getFriday(): ?array
    {
        return $this->friday;
    }
    /**
     * The spans calls are taken in on one day. An empty list closes the day.
     *
     * @param list<WhatsAppNumberCallHoursRange>|null $friday
     *
     * @return self
     */
    public function setFriday(?array $friday): self
    {
        $this->initialized['friday'] = true;
        $this->friday = $friday;
        return $this;
    }
    /**
     * The spans calls are taken in on one day. An empty list closes the day.
     *
     * @return list<WhatsAppNumberCallHoursRange>|null
     */
    public function getSaturday(): ?array
    {
        return $this->saturday;
    }
    /**
     * The spans calls are taken in on one day. An empty list closes the day.
     *
     * @param list<WhatsAppNumberCallHoursRange>|null $saturday
     *
     * @return self
     */
    public function setSaturday(?array $saturday): self
    {
        $this->initialized['saturday'] = true;
        $this->saturday = $saturday;
        return $this;
    }
    /**
     * The spans calls are taken in on one day. An empty list closes the day.
     *
     * @return list<WhatsAppNumberCallHoursRange>|null
     */
    public function getSunday(): ?array
    {
        return $this->sunday;
    }
    /**
     * The spans calls are taken in on one day. An empty list closes the day.
     *
     * @param list<WhatsAppNumberCallHoursRange>|null $sunday
     *
     * @return self
     */
    public function setSunday(?array $sunday): self
    {
        $this->initialized['sunday'] = true;
        $this->sunday = $sunday;
        return $this;
    }
}
