<?php

namespace MessageBird\Wire\Model;

class CreateVoiceCallRequest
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
     * A phone number in E.164 form, such as `+12025550100`, or a WhatsApp number written as `wa` followed by its E.164 form, such as `wa+12025550100`.
     *
     * @var string|null
     */
    protected $from;
    /**
     * A phone number in E.164 form, such as `+12025550100`, or a WhatsApp number written as `wa` followed by its E.164 form, such as `wa+12025550100`.
     *
     * @var string|null
     */
    protected $to;
    /**
     * Maximum ringing time for the original dialing attempt, shared across routing candidates.
     *
     * @var int|null
     */
    protected $ringingTimeoutSeconds = 30;
    /**
     * Supply exactly one of `id`, to run a saved sequence's active publication, or `definition`, to run a sequence once without saving it.
     *
     * @var CreateVoiceCallSequenceRequest|null
     */
    protected $sequence;
    /**
     * A phone number in E.164 form, such as `+12025550100`, or a WhatsApp number written as `wa` followed by its E.164 form, such as `wa+12025550100`.
     *
     * @return string|null
     */
    public function getFrom(): ?string
    {
        return $this->from;
    }
    /**
     * A phone number in E.164 form, such as `+12025550100`, or a WhatsApp number written as `wa` followed by its E.164 form, such as `wa+12025550100`.
     *
     * @param string|null $from
     *
     * @return self
     */
    public function setFrom(?string $from): self
    {
        $this->initialized['from'] = true;
        $this->from = $from;
        return $this;
    }
    /**
     * A phone number in E.164 form, such as `+12025550100`, or a WhatsApp number written as `wa` followed by its E.164 form, such as `wa+12025550100`.
     *
     * @return string|null
     */
    public function getTo(): ?string
    {
        return $this->to;
    }
    /**
     * A phone number in E.164 form, such as `+12025550100`, or a WhatsApp number written as `wa` followed by its E.164 form, such as `wa+12025550100`.
     *
     * @param string|null $to
     *
     * @return self
     */
    public function setTo(?string $to): self
    {
        $this->initialized['to'] = true;
        $this->to = $to;
        return $this;
    }
    /**
     * Maximum ringing time for the original dialing attempt, shared across routing candidates.
     *
     * @return int|null
     */
    public function getRingingTimeoutSeconds(): ?int
    {
        return $this->ringingTimeoutSeconds;
    }
    /**
     * Maximum ringing time for the original dialing attempt, shared across routing candidates.
     *
     * @param int|null $ringingTimeoutSeconds
     *
     * @return self
     */
    public function setRingingTimeoutSeconds(?int $ringingTimeoutSeconds): self
    {
        $this->initialized['ringingTimeoutSeconds'] = true;
        $this->ringingTimeoutSeconds = $ringingTimeoutSeconds;
        return $this;
    }
    /**
     * Supply exactly one of `id`, to run a saved sequence's active publication, or `definition`, to run a sequence once without saving it.
     *
     * @return CreateVoiceCallSequenceRequest|null
     */
    public function getSequence(): ?CreateVoiceCallSequenceRequest
    {
        return $this->sequence;
    }
    /**
     * Supply exactly one of `id`, to run a saved sequence's active publication, or `definition`, to run a sequence once without saving it.
     *
     * @param CreateVoiceCallSequenceRequest|null $sequence
     *
     * @return self
     */
    public function setSequence(?CreateVoiceCallSequenceRequest $sequence): self
    {
        $this->initialized['sequence'] = true;
        $this->sequence = $sequence;
        return $this;
    }
}
