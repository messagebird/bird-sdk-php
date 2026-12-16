<?php

namespace MessageBird\Wire\Model;

/**
 * The prompt for the verification's accepted call. Submit the incoming caller number, or the digits after `caller_prefix`, to check the verification. It never contains the full caller number.
 */
class VerificationFlashCall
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
     * The E.164 prefix before the code in the incoming caller number.
     *
     * @var string|null
     */
    protected $callerPrefix;
    /**
     * The number of digits after the prefix, which the check compares.
     *
     * @var int|null
     */
    protected $codeLength;
    /**
     * The E.164 prefix before the code in the incoming caller number.
     *
     * @return string|null
     */
    public function getCallerPrefix(): ?string
    {
        return $this->callerPrefix;
    }
    /**
     * The E.164 prefix before the code in the incoming caller number.
     *
     * @param string|null $callerPrefix
     *
     * @return self
     */
    public function setCallerPrefix(?string $callerPrefix): self
    {
        $this->initialized['callerPrefix'] = true;
        $this->callerPrefix = $callerPrefix;
        return $this;
    }
    /**
     * The number of digits after the prefix, which the check compares.
     *
     * @return int|null
     */
    public function getCodeLength(): ?int
    {
        return $this->codeLength;
    }
    /**
     * The number of digits after the prefix, which the check compares.
     *
     * @param int|null $codeLength
     *
     * @return self
     */
    public function setCodeLength(?int $codeLength): self
    {
        $this->initialized['codeLength'] = true;
        $this->codeLength = $codeLength;
        return $this;
    }
}
