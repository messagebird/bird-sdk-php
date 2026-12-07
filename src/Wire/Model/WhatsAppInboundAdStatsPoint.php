<?php

namespace MessageBird\Wire\Model;

/**
 * Received-message count for a single Click-to-WhatsApp ad over the requested period.
 */
class WhatsAppInboundAdStatsPoint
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
     * Meta ID of the ad, the referral's `source_id` on each message the ad started.
     *
     * @var string|null
     */
    protected $adId;
    /**
     * Newest headline Meta sent for the ad among the counted entries; with `phone_number`, among that number's entries only. Absent when none of them had a headline.
     *
     * @var string|null
     */
    protected $headline;
    /**
     * Distinct messages in the period whose referral named this ad, one for each tap followed by a message; with `phone_number`, only that number's. High-volume counts are approximate.
     *
     * @var int|null
     */
    protected $received;
    /**
     * Meta ID of the ad, the referral's `source_id` on each message the ad started.
     *
     * @return string|null
     */
    public function getAdId(): ?string
    {
        return $this->adId;
    }
    /**
     * Meta ID of the ad, the referral's `source_id` on each message the ad started.
     *
     * @param string|null $adId
     *
     * @return self
     */
    public function setAdId(?string $adId): self
    {
        $this->initialized['adId'] = true;
        $this->adId = $adId;
        return $this;
    }
    /**
     * Newest headline Meta sent for the ad among the counted entries; with `phone_number`, among that number's entries only. Absent when none of them had a headline.
     *
     * @return string|null
     */
    public function getHeadline(): ?string
    {
        return $this->headline;
    }
    /**
     * Newest headline Meta sent for the ad among the counted entries; with `phone_number`, among that number's entries only. Absent when none of them had a headline.
     *
     * @param string|null $headline
     *
     * @return self
     */
    public function setHeadline(?string $headline): self
    {
        $this->initialized['headline'] = true;
        $this->headline = $headline;
        return $this;
    }
    /**
     * Distinct messages in the period whose referral named this ad, one for each tap followed by a message; with `phone_number`, only that number's. High-volume counts are approximate.
     *
     * @return int|null
     */
    public function getReceived(): ?int
    {
        return $this->received;
    }
    /**
     * Distinct messages in the period whose referral named this ad, one for each tap followed by a message; with `phone_number`, only that number's. High-volume counts are approximate.
     *
     * @param int|null $received
     *
     * @return self
     */
    public function setReceived(?int $received): self
    {
        $this->initialized['received'] = true;
        $this->received = $received;
        return $this;
    }
}
