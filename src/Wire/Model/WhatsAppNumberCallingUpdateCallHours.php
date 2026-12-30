<?php

namespace MessageBird\Wire\Model;

/**
 * The hours contacts can call this number: a weekly schedule, and times on given dates when calls are not taken.
 */
class WhatsAppNumberCallingUpdateCallHours extends \ArrayObject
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
     * The IANA timezone the hours are in.
     *
     * @var string|null
     */
    protected $timezone;
    /**
     * The hours calls are taken on each day of the week, at most two spans a day. An empty list closes that day. At least one day has hours.
     *
     * @var WhatsAppNumberCallHoursWeekly|null
     */
    protected $weekly;
    /**
     * Windows on given dates when calls are not taken, such as public holidays.
     *
     * @var list<WhatsAppNumberCallHoliday>|null
     */
    protected $holidays;
    /**
     * The IANA timezone the hours are in.
     *
     * @return string|null
     */
    public function getTimezone(): ?string
    {
        return $this->timezone;
    }
    /**
     * The IANA timezone the hours are in.
     *
     * @param string|null $timezone
     *
     * @return self
     */
    public function setTimezone(?string $timezone): self
    {
        $this->initialized['timezone'] = true;
        $this->timezone = $timezone;
        return $this;
    }
    /**
     * The hours calls are taken on each day of the week, at most two spans a day. An empty list closes that day. At least one day has hours.
     *
     * @return WhatsAppNumberCallHoursWeekly|null
     */
    public function getWeekly(): ?WhatsAppNumberCallHoursWeekly
    {
        return $this->weekly;
    }
    /**
     * The hours calls are taken on each day of the week, at most two spans a day. An empty list closes that day. At least one day has hours.
     *
     * @param WhatsAppNumberCallHoursWeekly|null $weekly
     *
     * @return self
     */
    public function setWeekly(?WhatsAppNumberCallHoursWeekly $weekly): self
    {
        $this->initialized['weekly'] = true;
        $this->weekly = $weekly;
        return $this;
    }
    /**
     * Windows on given dates when calls are not taken, such as public holidays.
     *
     * @return list<WhatsAppNumberCallHoliday>|null
     */
    public function getHolidays(): ?array
    {
        return $this->holidays;
    }
    /**
     * Windows on given dates when calls are not taken, such as public holidays.
     *
     * @param list<WhatsAppNumberCallHoliday>|null $holidays
     *
     * @return self
     */
    public function setHolidays(?array $holidays): self
    {
        $this->initialized['holidays'] = true;
        $this->holidays = $holidays;
        return $this;
    }
}
