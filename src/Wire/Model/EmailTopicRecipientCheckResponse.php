<?php

namespace MessageBird\Wire\Model;

/**
 * Preference eligibility result for one recipient on this email topic and Brand. Delivery suppressions such as hard bounces are evaluated at send time and are not part of this check.
 */
class EmailTopicRecipientCheckResponse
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
     * Returns `true` when the recipient's stated preferences allow receiving marketing email for this topic from the selected Brand.
     *
     * @var bool|null
     */
    protected $eligible;
    /**
     * Why the recipient is not eligible when `eligible` is `false`; `null` or absent when eligible.
     *
     * @var string|null
     */
    protected $reason;
    /**
     * Returns `true` when the recipient's stated preferences allow receiving marketing email for this topic from the selected Brand.
     *
     * @return bool|null
     */
    public function getEligible(): ?bool
    {
        return $this->eligible;
    }
    /**
     * Returns `true` when the recipient's stated preferences allow receiving marketing email for this topic from the selected Brand.
     *
     * @param bool|null $eligible
     *
     * @return self
     */
    public function setEligible(?bool $eligible): self
    {
        $this->initialized['eligible'] = true;
        $this->eligible = $eligible;
        return $this;
    }
    /**
     * Why the recipient is not eligible when `eligible` is `false`; `null` or absent when eligible.
     *
     * @return string|null
     */
    public function getReason(): ?string
    {
        return $this->reason;
    }
    /**
     * Why the recipient is not eligible when `eligible` is `false`; `null` or absent when eligible.
     *
     * @param string|null $reason
     *
     * @return self
     */
    public function setReason(?string $reason): self
    {
        $this->initialized['reason'] = true;
        $this->reason = $reason;
        return $this;
    }
}
