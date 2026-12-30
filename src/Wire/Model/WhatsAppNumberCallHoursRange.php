<?php

namespace MessageBird\Wire\Model;

/**
 * A span of one day when calls are taken, in 24-hour `HH:MM` local time. `open` is before `close`, so a span cannot run past midnight, and a day's spans do not overlap.
 */
class WhatsAppNumberCallHoursRange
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
     * When calls start being taken.
     *
     * @var string|null
     */
    protected $open;
    /**
     * When calls stop being taken.
     *
     * @var string|null
     */
    protected $close;
    /**
     * When calls start being taken.
     *
     * @return string|null
     */
    public function getOpen(): ?string
    {
        return $this->open;
    }
    /**
     * When calls start being taken.
     *
     * @param string|null $open
     *
     * @return self
     */
    public function setOpen(?string $open): self
    {
        $this->initialized['open'] = true;
        $this->open = $open;
        return $this;
    }
    /**
     * When calls stop being taken.
     *
     * @return string|null
     */
    public function getClose(): ?string
    {
        return $this->close;
    }
    /**
     * When calls stop being taken.
     *
     * @param string|null $close
     *
     * @return self
     */
    public function setClose(?string $close): self
    {
        $this->initialized['close'] = true;
        $this->close = $close;
        return $this;
    }
}
