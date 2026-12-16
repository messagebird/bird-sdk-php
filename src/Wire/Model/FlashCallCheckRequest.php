<?php

namespace MessageBird\Wire\Model;

class FlashCallCheckRequest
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
     * The incoming caller number, or the digits after `flash_call.caller_prefix` that the recipient typed. Send the full number in any format your app reads it in, such as `+31 85 027 9551`, `0031850279551` or `850279551`: spaces, dots, dashes, brackets and a leading `+` are ignored, and the last `flash_call.code_length` digits are compared. A value with fewer digits than that returns `422`. An incorrect value is a normal `200` outcome with `success: false`. It does not return an error.
     *
     * @var string|null
     */
    protected $code;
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
     * The incoming caller number, or the digits after `flash_call.caller_prefix` that the recipient typed. Send the full number in any format your app reads it in, such as `+31 85 027 9551`, `0031850279551` or `850279551`: spaces, dots, dashes, brackets and a leading `+` are ignored, and the last `flash_call.code_length` digits are compared. A value with fewer digits than that returns `422`. An incorrect value is a normal `200` outcome with `success: false`. It does not return an error.
     *
     * @return string|null
     */
    public function getCode(): ?string
    {
        return $this->code;
    }
    /**
     * The incoming caller number, or the digits after `flash_call.caller_prefix` that the recipient typed. Send the full number in any format your app reads it in, such as `+31 85 027 9551`, `0031850279551` or `850279551`: spaces, dots, dashes, brackets and a leading `+` are ignored, and the last `flash_call.code_length` digits are compared. A value with fewer digits than that returns `422`. An incorrect value is a normal `200` outcome with `success: false`. It does not return an error.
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
}
