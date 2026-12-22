<?php

namespace MessageBird\Wire\Model;

/**
 * One new eSIM and its one-time package. Use the accepted checkout price and revision. Top-ups and recurring purchases use their existing individual operations.
 */
class EsimOrderBatchItem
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
     * @var string|null
     */
    protected $offerId;
    /**
     * Accepted offer revision. A changed revision rejects the entire batch before admission.
     *
     * @var int|null
     */
    protected $offerRevision;
    /**
     * @var Money|null
     */
    protected $expectedPrice;
    /**
     * @var string|null
     */
    protected $subscriberId;
    /**
     * Display name for the new eSIM.
     *
     * @var string|null
     */
    protected $displayName;
    /**
     * Tags for the new eSIM.
     *
     * @var list<Tag>|null
     */
    protected $tags;
    /**
     * Your own key-value data for this eSIM. Maximum 2 KB serialized.
     *
     * @var array<string, mixed>|null
     */
    protected $metadata;
    /**
     * @return string|null
     */
    public function getOfferId(): ?string
    {
        return $this->offerId;
    }
    /**
     * @param string|null $offerId
     *
     * @return self
     */
    public function setOfferId(?string $offerId): self
    {
        $this->initialized['offerId'] = true;
        $this->offerId = $offerId;
        return $this;
    }
    /**
     * Accepted offer revision. A changed revision rejects the entire batch before admission.
     *
     * @return int|null
     */
    public function getOfferRevision(): ?int
    {
        return $this->offerRevision;
    }
    /**
     * Accepted offer revision. A changed revision rejects the entire batch before admission.
     *
     * @param int|null $offerRevision
     *
     * @return self
     */
    public function setOfferRevision(?int $offerRevision): self
    {
        $this->initialized['offerRevision'] = true;
        $this->offerRevision = $offerRevision;
        return $this;
    }
    /**
     * @return Money|null
     */
    public function getExpectedPrice(): ?Money
    {
        return $this->expectedPrice;
    }
    /**
     * @param Money|null $expectedPrice
     *
     * @return self
     */
    public function setExpectedPrice(?Money $expectedPrice): self
    {
        $this->initialized['expectedPrice'] = true;
        $this->expectedPrice = $expectedPrice;
        return $this;
    }
    /**
     * @return string|null
     */
    public function getSubscriberId(): ?string
    {
        return $this->subscriberId;
    }
    /**
     * @param string|null $subscriberId
     *
     * @return self
     */
    public function setSubscriberId(?string $subscriberId): self
    {
        $this->initialized['subscriberId'] = true;
        $this->subscriberId = $subscriberId;
        return $this;
    }
    /**
     * Display name for the new eSIM.
     *
     * @return string|null
     */
    public function getDisplayName(): ?string
    {
        return $this->displayName;
    }
    /**
     * Display name for the new eSIM.
     *
     * @param string|null $displayName
     *
     * @return self
     */
    public function setDisplayName(?string $displayName): self
    {
        $this->initialized['displayName'] = true;
        $this->displayName = $displayName;
        return $this;
    }
    /**
     * Tags for the new eSIM.
     *
     * @return list<Tag>|null
     */
    public function getTags(): ?array
    {
        return $this->tags;
    }
    /**
     * Tags for the new eSIM.
     *
     * @param list<Tag>|null $tags
     *
     * @return self
     */
    public function setTags(?array $tags): self
    {
        $this->initialized['tags'] = true;
        $this->tags = $tags;
        return $this;
    }
    /**
     * Your own key-value data for this eSIM. Maximum 2 KB serialized.
     *
     * @return array<string, mixed>|null
     */
    public function getMetadata(): ?iterable
    {
        return $this->metadata;
    }
    /**
     * Your own key-value data for this eSIM. Maximum 2 KB serialized.
     *
     * @param array<string, mixed>|null $metadata
     *
     * @return self
     */
    public function setMetadata(?iterable $metadata): self
    {
        $this->initialized['metadata'] = true;
        $this->metadata = $metadata;
        return $this;
    }
}
