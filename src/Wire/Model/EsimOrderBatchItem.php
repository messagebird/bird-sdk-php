<?php

namespace MessageBird\Wire\Model;

/**
 * One one-time data package for a new or existing eSIM. Set esim_id to top up an existing profile. Use the accepted price and revision. Recurring purchases use their individual operations.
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
     * @var string|null
     */
    protected $esimId;
    /**
     * Set to true to accept package validity shortened by the existing eSIM's service period. Without acknowledgment, a shortened top-up rejects the batch before admission.
     *
     * @var bool|null
     */
    protected $acknowledgeShortenedValidity;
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
     * Display name for a new eSIM. Ignored for a top-up.
     *
     * @var string|null
     */
    protected $displayName;
    /**
     * Tags for a new eSIM. Ignored for a top-up.
     *
     * @var list<Tag>|null
     */
    protected $tags;
    /**
     * Your own key-value data for this purchase, also copied to a new eSIM. A top-up does not change the existing profile metadata. Maximum 2 KB serialized.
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
     * @return string|null
     */
    public function getEsimId(): ?string
    {
        return $this->esimId;
    }
    /**
     * @param string|null $esimId
     *
     * @return self
     */
    public function setEsimId(?string $esimId): self
    {
        $this->initialized['esimId'] = true;
        $this->esimId = $esimId;
        return $this;
    }
    /**
     * Set to true to accept package validity shortened by the existing eSIM's service period. Without acknowledgment, a shortened top-up rejects the batch before admission.
     *
     * @return bool|null
     */
    public function getAcknowledgeShortenedValidity(): ?bool
    {
        return $this->acknowledgeShortenedValidity;
    }
    /**
     * Set to true to accept package validity shortened by the existing eSIM's service period. Without acknowledgment, a shortened top-up rejects the batch before admission.
     *
     * @param bool|null $acknowledgeShortenedValidity
     *
     * @return self
     */
    public function setAcknowledgeShortenedValidity(?bool $acknowledgeShortenedValidity): self
    {
        $this->initialized['acknowledgeShortenedValidity'] = true;
        $this->acknowledgeShortenedValidity = $acknowledgeShortenedValidity;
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
     * Display name for a new eSIM. Ignored for a top-up.
     *
     * @return string|null
     */
    public function getDisplayName(): ?string
    {
        return $this->displayName;
    }
    /**
     * Display name for a new eSIM. Ignored for a top-up.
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
     * Tags for a new eSIM. Ignored for a top-up.
     *
     * @return list<Tag>|null
     */
    public function getTags(): ?array
    {
        return $this->tags;
    }
    /**
     * Tags for a new eSIM. Ignored for a top-up.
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
     * Your own key-value data for this purchase, also copied to a new eSIM. A top-up does not change the existing profile metadata. Maximum 2 KB serialized.
     *
     * @return array<string, mixed>|null
     */
    public function getMetadata(): ?iterable
    {
        return $this->metadata;
    }
    /**
     * Your own key-value data for this purchase, also copied to a new eSIM. A top-up does not change the existing profile metadata. Maximum 2 KB serialized.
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
