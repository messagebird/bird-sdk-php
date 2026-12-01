<?php

namespace MessageBird\Wire\Model;

/**
 * When to offer one accepted value, by the answer to another requirement on the same form.
 */
class ComplianceRequirementFieldOptionCondition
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
     * The `key` of the requirement whose answer decides.
     *
     * @var string|null
     */
    protected $field;
    /**
     * The answers to that requirement this value is offered for.
     *
     * @var list<string>|null
     */
    protected $values;
    /**
     * The `key` of the requirement whose answer decides.
     *
     * @return string|null
     */
    public function getField(): ?string
    {
        return $this->field;
    }
    /**
     * The `key` of the requirement whose answer decides.
     *
     * @param string|null $field
     *
     * @return self
     */
    public function setField(?string $field): self
    {
        $this->initialized['field'] = true;
        $this->field = $field;
        return $this;
    }
    /**
     * The answers to that requirement this value is offered for.
     *
     * @return list<string>|null
     */
    public function getValues(): ?array
    {
        return $this->values;
    }
    /**
     * The answers to that requirement this value is offered for.
     *
     * @param list<string>|null $values
     *
     * @return self
     */
    public function setValues(?array $values): self
    {
        $this->initialized['values'] = true;
        $this->values = $values;
        return $this;
    }
}
