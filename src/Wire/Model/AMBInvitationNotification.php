<?php

namespace MessageBird\Wire\Model;

/**
 * The Apple-managed template and values used to render an invitation.
 */
class AMBInvitationNotification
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
     * Apple template identifier approved for this business, such as `binaryChoice.engage.withImage`.
     *
     * @var string|null
     */
    protected $templateId;
    /**
     * Your reference for the invitation, such as an order number or case ID. Quotation marks and apostrophes are not accepted.
     *
     * @var string|null
     */
    protected $referenceId;
    /**
     * Locale Apple uses to render the template. Omit it to use the template's default language.
     *
     * @var string|null
     */
    protected $locale;
    /**
     * Values for the selected Apple template. For `binaryChoice.engage.withImage`, pass `brandName` (string) and `brandLogo` (PNG image as a base64 string, at most 90 KB). Supply the parameter names and JSON value shapes required by your approved template.
     *
     * @var array<string, mixed>|null
     */
    protected $parameters;
    /**
     * Apple template identifier approved for this business, such as `binaryChoice.engage.withImage`.
     *
     * @return string|null
     */
    public function getTemplateId(): ?string
    {
        return $this->templateId;
    }
    /**
     * Apple template identifier approved for this business, such as `binaryChoice.engage.withImage`.
     *
     * @param string|null $templateId
     *
     * @return self
     */
    public function setTemplateId(?string $templateId): self
    {
        $this->initialized['templateId'] = true;
        $this->templateId = $templateId;
        return $this;
    }
    /**
     * Your reference for the invitation, such as an order number or case ID. Quotation marks and apostrophes are not accepted.
     *
     * @return string|null
     */
    public function getReferenceId(): ?string
    {
        return $this->referenceId;
    }
    /**
     * Your reference for the invitation, such as an order number or case ID. Quotation marks and apostrophes are not accepted.
     *
     * @param string|null $referenceId
     *
     * @return self
     */
    public function setReferenceId(?string $referenceId): self
    {
        $this->initialized['referenceId'] = true;
        $this->referenceId = $referenceId;
        return $this;
    }
    /**
     * Locale Apple uses to render the template. Omit it to use the template's default language.
     *
     * @return string|null
     */
    public function getLocale(): ?string
    {
        return $this->locale;
    }
    /**
     * Locale Apple uses to render the template. Omit it to use the template's default language.
     *
     * @param string|null $locale
     *
     * @return self
     */
    public function setLocale(?string $locale): self
    {
        $this->initialized['locale'] = true;
        $this->locale = $locale;
        return $this;
    }
    /**
     * Values for the selected Apple template. For `binaryChoice.engage.withImage`, pass `brandName` (string) and `brandLogo` (PNG image as a base64 string, at most 90 KB). Supply the parameter names and JSON value shapes required by your approved template.
     *
     * @return array<string, mixed>|null
     */
    public function getParameters(): ?iterable
    {
        return $this->parameters;
    }
    /**
     * Values for the selected Apple template. For `binaryChoice.engage.withImage`, pass `brandName` (string) and `brandLogo` (PNG image as a base64 string, at most 90 KB). Supply the parameter names and JSON value shapes required by your approved template.
     *
     * @param array<string, mixed>|null $parameters
     *
     * @return self
     */
    public function setParameters(?iterable $parameters): self
    {
        $this->initialized['parameters'] = true;
        $this->parameters = $parameters;
        return $this;
    }
}
