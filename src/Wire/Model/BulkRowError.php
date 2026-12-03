<?php

namespace MessageBird\Wire\Model;

class BulkRowError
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
     * Machine-readable error category for coarse client branching, the closed vocabulary shared by the top-level error `type` and per-row bulk errors.
     *
     * @var string|null
     */
    protected $type;
    /**
     * Specific error code for this row, from the same catalog as the top-level error `code`. The code distinguishes cases a coarse `type` cannot, such as two different reasons a row is invalid.
     *
     * @var string|null
     */
    protected $code;
    /**
     * Human-readable explanation of why this row failed.
     *
     * @var string|null
     */
    protected $message;
    /**
     * Machine-readable error category for coarse client branching, the closed vocabulary shared by the top-level error `type` and per-row bulk errors.
     *
     * @return string|null
     */
    public function getType(): ?string
    {
        return $this->type;
    }
    /**
     * Machine-readable error category for coarse client branching, the closed vocabulary shared by the top-level error `type` and per-row bulk errors.
     *
     * @param string|null $type
     *
     * @return self
     */
    public function setType(?string $type): self
    {
        $this->initialized['type'] = true;
        $this->type = $type;
        return $this;
    }
    /**
     * Specific error code for this row, from the same catalog as the top-level error `code`. The code distinguishes cases a coarse `type` cannot, such as two different reasons a row is invalid.
     *
     * @return string|null
     */
    public function getCode(): ?string
    {
        return $this->code;
    }
    /**
     * Specific error code for this row, from the same catalog as the top-level error `code`. The code distinguishes cases a coarse `type` cannot, such as two different reasons a row is invalid.
     *
     * @param string|null $code
     *
     * @return self
     */
    public function setCode(?string $code): self
    {
        $this->initialized['code'] = true;
        $this->code = $code;
        return $this;
    }
    /**
     * Human-readable explanation of why this row failed.
     *
     * @return string|null
     */
    public function getMessage(): ?string
    {
        return $this->message;
    }
    /**
     * Human-readable explanation of why this row failed.
     *
     * @param string|null $message
     *
     * @return self
     */
    public function setMessage(?string $message): self
    {
        $this->initialized['message'] = true;
        $this->message = $message;
        return $this;
    }
}
