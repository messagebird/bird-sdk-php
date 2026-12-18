<?php

namespace MessageBird\Wire\Model;

/**
 * The device that holds the registration. Calls ring only that device.
 */
class VoiceRegistrationDevice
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
     * The device's browser and operating system. Null when the browser did not name them.
     *
     * @var string|null
     */
    protected $label;
    /**
     * The device's browser and operating system. Null when the browser did not name them.
     *
     * @return string|null
     */
    public function getLabel(): ?string
    {
        return $this->label;
    }
    /**
     * The device's browser and operating system. Null when the browser did not name them.
     *
     * @param string|null $label
     *
     * @return self
     */
    public function setLabel(?string $label): self
    {
        $this->initialized['label'] = true;
        $this->label = $label;
        return $this;
    }
}
