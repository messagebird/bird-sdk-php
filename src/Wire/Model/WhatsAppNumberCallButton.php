<?php

namespace MessageBird\Wire\Model;

/**
 * The call button WhatsApp shows in the chat with this number and on its business profile.
 */
class WhatsAppNumberCallButton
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
     * Whether WhatsApp shows the call button.
     *
     * @var bool|null
     */
    protected $enabled;
    /**
     * Show the button only to contacts whose phone number is from one of these countries. `null` shows it to every contact.
     *
     * @var list<string>|null
     */
    protected $countries;
    /**
     * Whether WhatsApp shows the call button.
     *
     * @return bool|null
     */
    public function getEnabled(): ?bool
    {
        return $this->enabled;
    }
    /**
     * Whether WhatsApp shows the call button.
     *
     * @param bool|null $enabled
     *
     * @return self
     */
    public function setEnabled(?bool $enabled): self
    {
        $this->initialized['enabled'] = true;
        $this->enabled = $enabled;
        return $this;
    }
    /**
     * Show the button only to contacts whose phone number is from one of these countries. `null` shows it to every contact.
     *
     * @return list<string>|null
     */
    public function getCountries(): ?array
    {
        return $this->countries;
    }
    /**
     * Show the button only to contacts whose phone number is from one of these countries. `null` shows it to every contact.
     *
     * @param list<string>|null $countries
     *
     * @return self
     */
    public function setCountries(?array $countries): self
    {
        $this->initialized['countries'] = true;
        $this->countries = $countries;
        return $this;
    }
}
