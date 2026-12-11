<?php

namespace MessageBird\Wire\Model;

/**
 * One region seeds can be placed in.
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
     * The value to send when registering a test against this region. Free text rather than an enumeration: the set belongs to the measurement and is wider than the continents it looks like, so send one of these back verbatim rather than composing your own. Some values are mailbox-provider groups rather than places: Gmail belongs to Primary Webmail, not to North America - US.
     * 
     *
     * @var string|null
     */
    protected $value;
    /**
     * The value to send when registering a test against this region. Free text rather than an enumeration: the set belongs to the measurement and is wider than the continents it looks like, so send one of these back verbatim rather than composing your own. Some values are mailbox-provider groups rather than places: Gmail belongs to Primary Webmail, not to North America - US.
     * 
     *
     * @return string|null
     */
    public function getValue(): ?string
    {
        return $this->value;
    }
    /**
     * The value to send when registering a test against this region. Free text rather than an enumeration: the set belongs to the measurement and is wider than the continents it looks like, so send one of these back verbatim rather than composing your own. Some values are mailbox-provider groups rather than places: Gmail belongs to Primary Webmail, not to North America - US.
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
}
