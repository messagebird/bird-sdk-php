<?php

namespace MessageBird\Wire\Model;

/**
 * The watched brand's monthly rental, paid from the organization's wallet unless
 * it is one of the brands your plan includes. A paid month starts on the day the
 * brand was bought, or bought again after a pause.
 */
class EmailCompetitiveWatchlistRowRental extends \ArrayObject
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
     * Where a watched brand's monthly rental stands. `active` renews each month.
     * `held` was removed, or now sends from one of the workspace's own domains, and
     * stays until the month already paid for ends, with its figures unless it is
     * own. `paused` could not pay a renewal, from the wallet or a saved card, has no
     * figures, and is bought again automatically once the wallet can pay.
     * 
     *
     * @var string|null
     */
    protected $state;
    /**
     * When a held brand's paid month ends and it leaves the watchlist. Null for a brand that is not held, and for a held brand whose date could not be read this time.
     * 
     *
     * @var \DateTime|null
     */
    protected $endsAt;
    /**
     * Where a watched brand's monthly rental stands. `active` renews each month.
     * `held` was removed, or now sends from one of the workspace's own domains, and
     * stays until the month already paid for ends, with its figures unless it is
     * own. `paused` could not pay a renewal, from the wallet or a saved card, has no
     * figures, and is bought again automatically once the wallet can pay.
     * 
     *
     * @return string|null
     */
    public function getState(): ?string
    {
        return $this->state;
    }
    /**
    * Where a watched brand's monthly rental stands. `active` renews each month.
    `held` was removed, or now sends from one of the workspace's own domains, and
    stays until the month already paid for ends, with its figures unless it is
    own. `paused` could not pay a renewal, from the wallet or a saved card, has no
    figures, and is bought again automatically once the wallet can pay.
    
    *
    * @param string|null $state
    *
    * @return self
    */
    public function setState(?string $state): self
    {
        $this->initialized['state'] = true;
        $this->state = $state;
        return $this;
    }
    /**
     * When a held brand's paid month ends and it leaves the watchlist. Null for a brand that is not held, and for a held brand whose date could not be read this time.
     * 
     *
     * @return \DateTime|null
     */
    public function getEndsAt(): ?\DateTime
    {
        return $this->endsAt;
    }
    /**
     * When a held brand's paid month ends and it leaves the watchlist. Null for a brand that is not held, and for a held brand whose date could not be read this time.
     *
     * @param \DateTime|null $endsAt
     *
     * @return self
     */
    public function setEndsAt(?\DateTime $endsAt): self
    {
        $this->initialized['endsAt'] = true;
        $this->endsAt = $endsAt;
        return $this;
    }
}
