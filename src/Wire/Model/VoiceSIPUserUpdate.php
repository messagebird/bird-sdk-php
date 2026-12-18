<?php

namespace MessageBird\Wire\Model;

class VoiceSIPUserUpdate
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
     * The name shown for this user. Leading and trailing whitespace is removed; send null or a blank name to remove it, or omit it to leave it alone. A device's REGISTER that adds or refreshes its registration with a non-empty `From` display name replaces an edit or restores a cleared name.
     * 
     *
     * @var string|null
     */
    protected $displayName;
    /**
     * Replace the map. Send null or an empty map to clear it, or omit it to leave it unchanged.
     *
     * @var VoiceSIPUserUpdateRoutingData|null
     */
    protected $routingData;
    /**
     * Set to false to disable the user, or true to enable it. Omit it to leave it unchanged. Disabling a user refuses registration, removes its registrations and, within a few seconds, ends its calls in progress over WebRTC, except emergency calls.
     * 
     *
     * @var bool|null
     */
    protected $enabled;
    /**
     * The name shown for this user. Leading and trailing whitespace is removed; send null or a blank name to remove it, or omit it to leave it alone. A device's REGISTER that adds or refreshes its registration with a non-empty `From` display name replaces an edit or restores a cleared name.
     * 
     *
     * @return string|null
     */
    public function getDisplayName(): ?string
    {
        return $this->displayName;
    }
    /**
     * The name shown for this user. Leading and trailing whitespace is removed; send null or a blank name to remove it, or omit it to leave it alone. A device's REGISTER that adds or refreshes its registration with a non-empty `From` display name replaces an edit or restores a cleared name.
     *
     * @param string|null $displayName
     *
     * @return self
     */
    public function setDisplayName(?string $displayName): self
    {
        $this->initialized['displayName'] = true;
        $this->displayName = $displayName;
        return $this;
    }
    /**
     * Replace the map. Send null or an empty map to clear it, or omit it to leave it unchanged.
     *
     * @return VoiceSIPUserUpdateRoutingData|null
     */
    public function getRoutingData(): ?VoiceSIPUserUpdateRoutingData
    {
        return $this->routingData;
    }
    /**
     * Replace the map. Send null or an empty map to clear it, or omit it to leave it unchanged.
     *
     * @param VoiceSIPUserUpdateRoutingData|null $routingData
     *
     * @return self
     */
    public function setRoutingData(?VoiceSIPUserUpdateRoutingData $routingData): self
    {
        $this->initialized['routingData'] = true;
        $this->routingData = $routingData;
        return $this;
    }
    /**
     * Set to false to disable the user, or true to enable it. Omit it to leave it unchanged. Disabling a user refuses registration, removes its registrations and, within a few seconds, ends its calls in progress over WebRTC, except emergency calls.
     * 
     *
     * @return bool|null
     */
    public function getEnabled(): ?bool
    {
        return $this->enabled;
    }
    /**
     * Set to false to disable the user, or true to enable it. Omit it to leave it unchanged. Disabling a user refuses registration, removes its registrations and, within a few seconds, ends its calls in progress over WebRTC, except emergency calls.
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
}
