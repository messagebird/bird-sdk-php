<?php

namespace MessageBird\Wire\Model;

/**
 * The most common Gmail category among messages with category data.
 */
class EmailInboxInsightsGmailCategory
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
     * A Gmail tab, as the measurement identifies it. A lowercase identifier rather than a
     * display name, so pick your own label for it, and treat the set as open: these are
     * Gmail's own tabs, and the measurement reports whichever one it saw.
     * 
     * `none` is a value rather than an absence: Gmail delivered the mail under no tab at all,
     * which is an ordinary outcome and not a gap in the measurement.
     * 
     *
     * @var string|null
     */
    protected $category;
    /**
     * Percentage of Gmail messages with category data in this category, across inbox and spam. A null value means the share is unavailable.
     * 
     *
     * @var float|null
     */
    protected $sharePercent;
    /**
     * A Gmail tab, as the measurement identifies it. A lowercase identifier rather than a
     * display name, so pick your own label for it, and treat the set as open: these are
     * Gmail's own tabs, and the measurement reports whichever one it saw.
     * 
     * `none` is a value rather than an absence: Gmail delivered the mail under no tab at all,
     * which is an ordinary outcome and not a gap in the measurement.
     * 
     *
     * @return string|null
     */
    public function getCategory(): ?string
    {
        return $this->category;
    }
    /**
    * A Gmail tab, as the measurement identifies it. A lowercase identifier rather than a
    display name, so pick your own label for it, and treat the set as open: these are
    Gmail's own tabs, and the measurement reports whichever one it saw.
    
    `none` is a value rather than an absence: Gmail delivered the mail under no tab at all,
    which is an ordinary outcome and not a gap in the measurement.
    
    *
    * @param string|null $category
    *
    * @return self
    */
    public function setCategory(?string $category): self
    {
        $this->initialized['category'] = true;
        $this->category = $category;
        return $this;
    }
    /**
     * Percentage of Gmail messages with category data in this category, across inbox and spam. A null value means the share is unavailable.
     * 
     *
     * @return float|null
     */
    public function getSharePercent(): ?float
    {
        return $this->sharePercent;
    }
    /**
     * Percentage of Gmail messages with category data in this category, across inbox and spam. A null value means the share is unavailable.
     *
     * @param float|null $sharePercent
     *
     * @return self
     */
    public function setSharePercent(?float $sharePercent): self
    {
        $this->initialized['sharePercent'] = true;
        $this->sharePercent = $sharePercent;
        return $this;
    }
}
