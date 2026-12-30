<?php

namespace MessageBird\Wire\Model;

/**
 * The calling settings to change. Every field is optional and an omitted one is left as it is.
 */
class WhatsAppNumberCallingUpdate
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
     * Turn calling on or off. Turning it off keeps the voice number and every setting, so turning it back on is immediate. Every `true` points the number's calls at Bird and replaces any other call destination, even when calling is already on. Omit to leave it as it is.
     *
     * @var bool|null
     */
    protected $enabled;
    /**
     * Whether WhatsApp shows a call button, and in which countries. Replaces the whole setting. Omit to leave it as it is.
     *
     * @var WhatsAppNumberCallingUpdateCallButton|null
     */
    protected $callButton;
    /**
     * Whether WhatsApp asks a contact who called you to let you call them back. Omit to leave it as it is.
     *
     * @var bool|null
     */
    protected $callbackPermissionPrompt;
    /**
     * When contacts can call. Replaces the whole schedule, so send every day and holiday you are keeping. Send `null` to take calls at any time. Omit to leave it as it is.
     *
     * @var WhatsAppNumberCallingUpdateCallHours|null
     */
    protected $callHours;
    /**
     * Which contacts the number can call. WhatsApp refuses `allow_unless_permission_revoked` with `422` and its reason on a number it does not offer it to. Omit to leave it as it is. When calling is first turned on without it, WhatsApp can choose `allow_unless_permission_revoked` itself on a number it offers that mode to.
     *
     * @var string|null
     */
    protected $permissionMode;
    /**
     * Turn calling on or off. Turning it off keeps the voice number and every setting, so turning it back on is immediate. Every `true` points the number's calls at Bird and replaces any other call destination, even when calling is already on. Omit to leave it as it is.
     *
     * @return bool|null
     */
    public function getEnabled(): ?bool
    {
        return $this->enabled;
    }
    /**
     * Turn calling on or off. Turning it off keeps the voice number and every setting, so turning it back on is immediate. Every `true` points the number's calls at Bird and replaces any other call destination, even when calling is already on. Omit to leave it as it is.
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
     * Whether WhatsApp shows a call button, and in which countries. Replaces the whole setting. Omit to leave it as it is.
     *
     * @return WhatsAppNumberCallingUpdateCallButton|null
     */
    public function getCallButton(): ?WhatsAppNumberCallingUpdateCallButton
    {
        return $this->callButton;
    }
    /**
     * Whether WhatsApp shows a call button, and in which countries. Replaces the whole setting. Omit to leave it as it is.
     *
     * @param WhatsAppNumberCallingUpdateCallButton|WhatsAppNumberCallButton|array|null $callButton
     *
     * @return self
     */
    public function setCallButton($callButton): self
    {
        $this->initialized['callButton'] = true;
        $this->callButton = \MessageBird\Core\ModelWrapper::normalize($callButton, WhatsAppNumberCallingUpdateCallButton::class);
        return $this;
    }
    /**
     * Whether WhatsApp asks a contact who called you to let you call them back. Omit to leave it as it is.
     *
     * @return bool|null
     */
    public function getCallbackPermissionPrompt(): ?bool
    {
        return $this->callbackPermissionPrompt;
    }
    /**
     * Whether WhatsApp asks a contact who called you to let you call them back. Omit to leave it as it is.
     *
     * @param bool|null $callbackPermissionPrompt
     *
     * @return self
     */
    public function setCallbackPermissionPrompt(?bool $callbackPermissionPrompt): self
    {
        $this->initialized['callbackPermissionPrompt'] = true;
        $this->callbackPermissionPrompt = $callbackPermissionPrompt;
        return $this;
    }
    /**
     * When contacts can call. Replaces the whole schedule, so send every day and holiday you are keeping. Send `null` to take calls at any time. Omit to leave it as it is.
     *
     * @return WhatsAppNumberCallingUpdateCallHours|null
     */
    public function getCallHours(): ?WhatsAppNumberCallingUpdateCallHours
    {
        return $this->callHours;
    }
    /**
     * When contacts can call. Replaces the whole schedule, so send every day and holiday you are keeping. Send `null` to take calls at any time. Omit to leave it as it is.
     *
     * @param WhatsAppNumberCallingUpdateCallHours|null $callHours
     *
     * @return self
     */
    public function setCallHours(?WhatsAppNumberCallingUpdateCallHours $callHours): self
    {
        $this->initialized['callHours'] = true;
        $this->callHours = $callHours;
        return $this;
    }
    /**
     * Which contacts the number can call. WhatsApp refuses `allow_unless_permission_revoked` with `422` and its reason on a number it does not offer it to. Omit to leave it as it is. When calling is first turned on without it, WhatsApp can choose `allow_unless_permission_revoked` itself on a number it offers that mode to.
     *
     * @return string|null
     */
    public function getPermissionMode(): ?string
    {
        return $this->permissionMode;
    }
    /**
     * Which contacts the number can call. WhatsApp refuses `allow_unless_permission_revoked` with `422` and its reason on a number it does not offer it to. Omit to leave it as it is. When calling is first turned on without it, WhatsApp can choose `allow_unless_permission_revoked` itself on a number it offers that mode to.
     *
     * @param string|null $permissionMode
     *
     * @return self
     */
    public function setPermissionMode(?string $permissionMode): self
    {
        $this->initialized['permissionMode'] = true;
        $this->permissionMode = $permissionMode;
        return $this;
    }
}
