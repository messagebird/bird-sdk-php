<?php

namespace MessageBird\Wire\Model;

/**
 * A geographic region or mailbox provider group for a seed test.
 */
class EmailInboxInsightsSeedRegionOption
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
     * Use this exact name in the regions list for preview, registration or automatic seeding.
     *
     * @var string|null
     */
    protected $value;
    /**
     * How to group this choice. Keep choices without a type selectable.
     *
     * @var string|null
     */
    protected $type;
    /**
     * Example mailbox provider names in coverage response format. Preview your selection to check current availability.
     *
     * @var list<string>|null
     */
    protected $exampleProviders;
    /**
     * Use this exact name in the regions list for preview, registration or automatic seeding.
     *
     * @return string|null
     */
    public function getValue(): ?string
    {
        return $this->value;
    }
    /**
     * Use this exact name in the regions list for preview, registration or automatic seeding.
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
     * How to group this choice. Keep choices without a type selectable.
     *
     * @return string|null
     */
    public function getType(): ?string
    {
        return $this->type;
    }
    /**
     * How to group this choice. Keep choices without a type selectable.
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
     * Example mailbox provider names in coverage response format. Preview your selection to check current availability.
     *
     * @return list<string>|null
     */
    public function getExampleProviders(): ?array
    {
        return $this->exampleProviders;
    }
    /**
     * Example mailbox provider names in coverage response format. Preview your selection to check current availability.
     *
     * @param list<string>|null $exampleProviders
     *
     * @return self
     */
    public function setExampleProviders(?array $exampleProviders): self
    {
        $this->initialized['exampleProviders'] = true;
        $this->exampleProviders = $exampleProviders;
        return $this;
    }
}
