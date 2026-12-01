<?php

namespace MessageBird\Wire\Model;

class ComplianceRequirementFieldOption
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
     * What to send.
     *
     * @var string|null
     */
    protected $value;
    /**
     * What to show.
     *
     * @var string|null
     */
    protected $label;
    /**
     * Offer this value only when the requirement named in `field` is answered with one of `values`, and offer it while that requirement has no answer yet. A new submission that pairs the value with another answer is refused with a validation error. An update to a submission you already filed is not refused for the pairing; read the submission's status for what happens next. Absent when the value does not depend on another answer. Set today on the options of `business_registration_type` on a form that verifies a business and takes one registration type and one `business_registration_country`, by the country answered there.
     * 
     *
     * @var ComplianceRequirementFieldOptionOfferedWhen|null
     */
    protected $offeredWhen;
    /**
     * What to send.
     *
     * @return string|null
     */
    public function getValue(): ?string
    {
        return $this->value;
    }
    /**
     * What to send.
     *
     * @param string|null $value
     *
     * @return self
     */
    public function setValue(?string $value): self
    {
        $this->initialized['value'] = true;
        $this->value = $value;
        return $this;
    }
    /**
     * What to show.
     *
     * @return string|null
     */
    public function getLabel(): ?string
    {
        return $this->label;
    }
    /**
     * What to show.
     *
     * @param string|null $label
     *
     * @return self
     */
    public function setLabel(?string $label): self
    {
        $this->initialized['label'] = true;
        $this->label = $label;
        return $this;
    }
    /**
     * Offer this value only when the requirement named in `field` is answered with one of `values`, and offer it while that requirement has no answer yet. A new submission that pairs the value with another answer is refused with a validation error. An update to a submission you already filed is not refused for the pairing; read the submission's status for what happens next. Absent when the value does not depend on another answer. Set today on the options of `business_registration_type` on a form that verifies a business and takes one registration type and one `business_registration_country`, by the country answered there.
     * 
     *
     * @return ComplianceRequirementFieldOptionOfferedWhen|null
     */
    public function getOfferedWhen(): ?ComplianceRequirementFieldOptionOfferedWhen
    {
        return $this->offeredWhen;
    }
    /**
     * Offer this value only when the requirement named in `field` is answered with one of `values`, and offer it while that requirement has no answer yet. A new submission that pairs the value with another answer is refused with a validation error. An update to a submission you already filed is not refused for the pairing; read the submission's status for what happens next. Absent when the value does not depend on another answer. Set today on the options of `business_registration_type` on a form that verifies a business and takes one registration type and one `business_registration_country`, by the country answered there.
     *
     * @param ComplianceRequirementFieldOptionOfferedWhen|ComplianceRequirementFieldOptionCondition|array|null $offeredWhen
     *
     * @return self
     */
    public function setOfferedWhen($offeredWhen): self
    {
        $this->initialized['offeredWhen'] = true;
        $this->offeredWhen = \MessageBird\Core\ModelWrapper::normalize($offeredWhen, ComplianceRequirementFieldOptionOfferedWhen::class);
        return $this;
    }
}
