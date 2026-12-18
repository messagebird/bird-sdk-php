<?php

namespace MessageBird\Wire\Model;

/**
 * A change to your registration.
 */
class VoiceRegistrationUpdate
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
     * `false` stops calls ringing you and sets `not_accepting_reason` to `busy`. `true` makes you available again and clears `busy` and `not_responding`. It resets `missed_calls` if you had missed or declined three calls in a row, even while `not_accepting_reason` showed `busy`. A call already on its way to you can still ring, and missing or declining it still counts.
     *
     * @var bool|null
     */
    protected $acceptingCalls;
    /**
     * `false` stops calls ringing you and sets `not_accepting_reason` to `busy`. `true` makes you available again and clears `busy` and `not_responding`. It resets `missed_calls` if you had missed or declined three calls in a row, even while `not_accepting_reason` showed `busy`. A call already on its way to you can still ring, and missing or declining it still counts.
     *
     * @return bool|null
     */
    public function getAcceptingCalls(): ?bool
    {
        return $this->acceptingCalls;
    }
    /**
     * `false` stops calls ringing you and sets `not_accepting_reason` to `busy`. `true` makes you available again and clears `busy` and `not_responding`. It resets `missed_calls` if you had missed or declined three calls in a row, even while `not_accepting_reason` showed `busy`. A call already on its way to you can still ring, and missing or declining it still counts.
     *
     * @param bool|null $acceptingCalls
     *
     * @return self
     */
    public function setAcceptingCalls(?bool $acceptingCalls): self
    {
        $this->initialized['acceptingCalls'] = true;
        $this->acceptingCalls = $acceptingCalls;
        return $this;
    }
}
