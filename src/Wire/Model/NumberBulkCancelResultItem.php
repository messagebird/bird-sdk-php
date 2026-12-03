<?php

namespace MessageBird\Wire\Model;

class NumberBulkCancelResultItem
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
     * Identifier of a number allocated to your workspace, as returned in the id field of `GET /v1/numbers`.
     *
     * @var string|null
     */
    protected $numberId;
    /**
     * A scheduled number remains allocated with its current restrictions until its release date. A released number was given up immediately. A failed item was refused. Retry unattempted items in a new request. For an unknown outcome, check the number before retrying because the cancellation may have taken effect.
     *
     * @var string|null
     */
    protected $outcome;
    /**
     * End of the paid period for a scheduled cancellation.
     *
     * @var \DateTime|null
     */
    protected $releasesAt;
    /**
     * Time of release for an immediately released number.
     *
     * @var \DateTime|null
     */
    protected $releasedAt;
    /**
     * @var BulkRowError|null
     */
    protected $error;
    /**
     * Identifier of a number allocated to your workspace, as returned in the id field of `GET /v1/numbers`.
     *
     * @return string|null
     */
    public function getNumberId(): ?string
    {
        return $this->numberId;
    }
    /**
     * Identifier of a number allocated to your workspace, as returned in the id field of `GET /v1/numbers`.
     *
     * @param string|null $numberId
     *
     * @return self
     */
    public function setNumberId(?string $numberId): self
    {
        $this->initialized['numberId'] = true;
        $this->numberId = $numberId;
        return $this;
    }
    /**
     * A scheduled number remains allocated with its current restrictions until its release date. A released number was given up immediately. A failed item was refused. Retry unattempted items in a new request. For an unknown outcome, check the number before retrying because the cancellation may have taken effect.
     *
     * @return string|null
     */
    public function getOutcome(): ?string
    {
        return $this->outcome;
    }
    /**
     * A scheduled number remains allocated with its current restrictions until its release date. A released number was given up immediately. A failed item was refused. Retry unattempted items in a new request. For an unknown outcome, check the number before retrying because the cancellation may have taken effect.
     *
     * @param string|null $outcome
     *
     * @return self
     */
    public function setOutcome(?string $outcome): self
    {
        $this->initialized['outcome'] = true;
        $this->outcome = $outcome;
        return $this;
    }
    /**
     * End of the paid period for a scheduled cancellation.
     *
     * @return \DateTime|null
     */
    public function getReleasesAt(): ?\DateTime
    {
        return $this->releasesAt;
    }
    /**
     * End of the paid period for a scheduled cancellation.
     *
     * @param \DateTime|null $releasesAt
     *
     * @return self
     */
    public function setReleasesAt(?\DateTime $releasesAt): self
    {
        $this->initialized['releasesAt'] = true;
        $this->releasesAt = $releasesAt;
        return $this;
    }
    /**
     * Time of release for an immediately released number.
     *
     * @return \DateTime|null
     */
    public function getReleasedAt(): ?\DateTime
    {
        return $this->releasedAt;
    }
    /**
     * Time of release for an immediately released number.
     *
     * @param \DateTime|null $releasedAt
     *
     * @return self
     */
    public function setReleasedAt(?\DateTime $releasedAt): self
    {
        $this->initialized['releasedAt'] = true;
        $this->releasedAt = $releasedAt;
        return $this;
    }
    /**
     * @return BulkRowError|null
     */
    public function getError(): ?BulkRowError
    {
        return $this->error;
    }
    /**
     * @param BulkRowError|null $error
     *
     * @return self
     */
    public function setError(?BulkRowError $error): self
    {
        $this->initialized['error'] = true;
        $this->error = $error;
        return $this;
    }
}
