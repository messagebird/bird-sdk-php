<?php

namespace MessageBird\Wire\Model;

/**
 * Where one language stands, without its content: content lives under a version, read that for it. An object rather than a bare status string, so detail beyond status can arrive later as a sibling property instead of a breaking change.
 */
class WhatsAppTemplateLanguageState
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
     * On a template, where this language stands on the version currently in service. On a version, what that version's submission did with this language. Absent on a draft, which has not been submitted.
     * 
     *
     * @var string|null
     */
    protected $status;
    /**
     * Meta's quality rating for one language, with the rating it moved from and when it moved. Once Meta rates a language, list or get the template, or get the individual language on its live version, to read the rating. Version summaries always omit quality, including the live version's summary. Superseded versions carry no rating.
     * 
     *
     * @var WhatsAppTemplateQuality|null
     */
    protected $quality;
    /**
     * When this language's content was last submitted to Meta. Null on a draft, which has not been submitted, and null for a built-in template's language, shipped already approved rather than submitted on your behalf.
     * 
     *
     * @var \DateTime|null
     */
    protected $submittedAt;
    /**
     * The next time you can edit this language, if Meta's one-edit-per-day limit on an approved language is currently spent. Null when an edit is allowed right now, though Meta also caps an approved language at ten edits per rolling 30 days: a null here does not guarantee an edit will succeed if you are close to that limit too.
     * 
     *
     * @var \DateTime|null
     */
    protected $editableAt;
    /**
     * Opens this language in WhatsApp Manager if you have access to the business portfolio. The link can stay the same across edits. It is null when no link is available, including for deleted languages and built-in templates.
     * 
     *
     * @var string|null
     */
    protected $whatsappManagerUrl;
    /**
     * Why Meta refused this content, present when `status` is `rejected`. Absent otherwise.
     * 
     *
     * @var WhatsAppTemplateLanguageStateRejection|null
     */
    protected $rejection;
    /**
     * Why the submission did not complete. Present when `status` is `submit_failed`. Also present when WhatsApp refused a change to `optimization_spec` or `message_send_ttl_seconds`; the language keeps sending on the maximum price and time-to-live WhatsApp already held. Absent otherwise, including on a rejection, whose reason is in `rejection`.
     * 
     *
     * @var WhatsAppTemplateLanguageStateError|null
     */
    protected $error;
    /**
     * On a template, where this language stands on the version currently in service. On a version, what that version's submission did with this language. Absent on a draft, which has not been submitted.
     * 
     *
     * @return string|null
     */
    public function getStatus(): ?string
    {
        return $this->status;
    }
    /**
     * On a template, where this language stands on the version currently in service. On a version, what that version's submission did with this language. Absent on a draft, which has not been submitted.
     *
     * @param string|null $status
     *
     * @return self
     */
    public function setStatus(?string $status): self
    {
        $this->initialized['status'] = true;
        $this->status = $status;
        return $this;
    }
    /**
     * Meta's quality rating for one language, with the rating it moved from and when it moved. Once Meta rates a language, list or get the template, or get the individual language on its live version, to read the rating. Version summaries always omit quality, including the live version's summary. Superseded versions carry no rating.
     * 
     *
     * @return WhatsAppTemplateQuality|null
     */
    public function getQuality(): ?WhatsAppTemplateQuality
    {
        return $this->quality;
    }
    /**
     * Meta's quality rating for one language, with the rating it moved from and when it moved. Once Meta rates a language, list or get the template, or get the individual language on its live version, to read the rating. Version summaries always omit quality, including the live version's summary. Superseded versions carry no rating.
     *
     * @param WhatsAppTemplateQuality|null $quality
     *
     * @return self
     */
    public function setQuality(?WhatsAppTemplateQuality $quality): self
    {
        $this->initialized['quality'] = true;
        $this->quality = $quality;
        return $this;
    }
    /**
     * When this language's content was last submitted to Meta. Null on a draft, which has not been submitted, and null for a built-in template's language, shipped already approved rather than submitted on your behalf.
     * 
     *
     * @return \DateTime|null
     */
    public function getSubmittedAt(): ?\DateTime
    {
        return $this->submittedAt;
    }
    /**
     * When this language's content was last submitted to Meta. Null on a draft, which has not been submitted, and null for a built-in template's language, shipped already approved rather than submitted on your behalf.
     *
     * @param \DateTime|null $submittedAt
     *
     * @return self
     */
    public function setSubmittedAt(?\DateTime $submittedAt): self
    {
        $this->initialized['submittedAt'] = true;
        $this->submittedAt = $submittedAt;
        return $this;
    }
    /**
     * The next time you can edit this language, if Meta's one-edit-per-day limit on an approved language is currently spent. Null when an edit is allowed right now, though Meta also caps an approved language at ten edits per rolling 30 days: a null here does not guarantee an edit will succeed if you are close to that limit too.
     * 
     *
     * @return \DateTime|null
     */
    public function getEditableAt(): ?\DateTime
    {
        return $this->editableAt;
    }
    /**
     * The next time you can edit this language, if Meta's one-edit-per-day limit on an approved language is currently spent. Null when an edit is allowed right now, though Meta also caps an approved language at ten edits per rolling 30 days: a null here does not guarantee an edit will succeed if you are close to that limit too.
     *
     * @param \DateTime|null $editableAt
     *
     * @return self
     */
    public function setEditableAt(?\DateTime $editableAt): self
    {
        $this->initialized['editableAt'] = true;
        $this->editableAt = $editableAt;
        return $this;
    }
    /**
     * Opens this language in WhatsApp Manager if you have access to the business portfolio. The link can stay the same across edits. It is null when no link is available, including for deleted languages and built-in templates.
     * 
     *
     * @return string|null
     */
    public function getWhatsappManagerUrl(): ?string
    {
        return $this->whatsappManagerUrl;
    }
    /**
     * Opens this language in WhatsApp Manager if you have access to the business portfolio. The link can stay the same across edits. It is null when no link is available, including for deleted languages and built-in templates.
     *
     * @param string|null $whatsappManagerUrl
     *
     * @return self
     */
    public function setWhatsappManagerUrl(?string $whatsappManagerUrl): self
    {
        $this->initialized['whatsappManagerUrl'] = true;
        $this->whatsappManagerUrl = $whatsappManagerUrl;
        return $this;
    }
    /**
     * Why Meta refused this content, present when `status` is `rejected`. Absent otherwise.
     * 
     *
     * @return WhatsAppTemplateLanguageStateRejection|null
     */
    public function getRejection(): ?WhatsAppTemplateLanguageStateRejection
    {
        return $this->rejection;
    }
    /**
     * Why Meta refused this content, present when `status` is `rejected`. Absent otherwise.
     *
     * @param WhatsAppTemplateLanguageStateRejection|WhatsAppTemplateRejection|array|null $rejection
     *
     * @return self
     */
    public function setRejection($rejection): self
    {
        $this->initialized['rejection'] = true;
        $this->rejection = \MessageBird\Core\ModelWrapper::normalize($rejection, WhatsAppTemplateLanguageStateRejection::class);
        return $this;
    }
    /**
     * Why the submission did not complete. Present when `status` is `submit_failed`. Also present when WhatsApp refused a change to `optimization_spec` or `message_send_ttl_seconds`; the language keeps sending on the maximum price and time-to-live WhatsApp already held. Absent otherwise, including on a rejection, whose reason is in `rejection`.
     * 
     *
     * @return WhatsAppTemplateLanguageStateError|null
     */
    public function getError(): ?WhatsAppTemplateLanguageStateError
    {
        return $this->error;
    }
    /**
     * Why the submission did not complete. Present when `status` is `submit_failed`. Also present when WhatsApp refused a change to `optimization_spec` or `message_send_ttl_seconds`; the language keeps sending on the maximum price and time-to-live WhatsApp already held. Absent otherwise, including on a rejection, whose reason is in `rejection`.
     *
     * @param WhatsAppTemplateLanguageStateError|WhatsAppTemplateSubmissionError|array|null $error
     *
     * @return self
     */
    public function setError($error): self
    {
        $this->initialized['error'] = true;
        $this->error = \MessageBird\Core\ModelWrapper::normalize($error, WhatsAppTemplateLanguageStateError::class);
        return $this;
    }
}
