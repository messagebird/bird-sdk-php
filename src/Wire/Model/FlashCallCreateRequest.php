<?php

namespace MessageBird\Wire\Model;

class FlashCallCreateRequest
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
     * The phone number to call. It also identifies the Flash Call: a check must supply the same number.
     *
     * @var FlashCallTo|null
     */
    protected $to;
    /**
     * Optional key/value pairs to attach to the verification, for example a correlation id. Returned on the verification. Use strings for identifiers, especially integers above 9007199254740991: JavaScript numbers and the Go SDK's default map decoding can round larger integers.
     *
     * @var array<string, mixed>|null
     */
    protected $metadata;
    /**
     * The phone number to call. It also identifies the Flash Call: a check must supply the same number.
     *
     * @return FlashCallTo|null
     */
    public function getTo(): ?FlashCallTo
    {
        return $this->to;
    }
    /**
     * The phone number to call. It also identifies the Flash Call: a check must supply the same number.
     *
     * @param FlashCallTo|null $to
     *
     * @return self
     */
    public function setTo(?FlashCallTo $to): self
    {
        $this->initialized['to'] = true;
        $this->to = $to;
        return $this;
    }
    /**
     * Optional key/value pairs to attach to the verification, for example a correlation id. Returned on the verification. Use strings for identifiers, especially integers above 9007199254740991: JavaScript numbers and the Go SDK's default map decoding can round larger integers.
     *
     * @return array<string, mixed>|null
     */
    public function getMetadata(): ?iterable
    {
        return $this->metadata;
    }
    /**
     * Optional key/value pairs to attach to the verification, for example a correlation id. Returned on the verification. Use strings for identifiers, especially integers above 9007199254740991: JavaScript numbers and the Go SDK's default map decoding can round larger integers.
     *
     * @param array<string, mixed>|null $metadata
     *
     * @return self
     */
    public function setMetadata(?iterable $metadata): self
    {
        $this->initialized['metadata'] = true;
        $this->metadata = $metadata;
        return $this;
    }
}
