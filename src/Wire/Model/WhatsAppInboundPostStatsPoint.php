<?php

namespace MessageBird\Wire\Model;

/**
 * Received-message count for a single post over the requested period.
 */
class WhatsAppInboundPostStatsPoint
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
     * Meta ID of the post, the referral's `source_id` on each message the post started.
     *
     * @var string|null
     */
    protected $postId;
    /**
     * Newest headline Meta sent for the post among the counted entries; with `phone_number`, among that number's entries only. Absent when none of them had a headline.
     *
     * @var string|null
     */
    protected $headline;
    /**
     * Distinct messages in the period whose referral named this post, one for each tap followed by a message; with `phone_number`, only that number's. High-volume counts are approximate.
     *
     * @var int|null
     */
    protected $received;
    /**
     * Meta ID of the post, the referral's `source_id` on each message the post started.
     *
     * @return string|null
     */
    public function getPostId(): ?string
    {
        return $this->postId;
    }
    /**
     * Meta ID of the post, the referral's `source_id` on each message the post started.
     *
     * @param string|null $postId
     *
     * @return self
     */
    public function setPostId(?string $postId): self
    {
        $this->initialized['postId'] = true;
        $this->postId = $postId;
        return $this;
    }
    /**
     * Newest headline Meta sent for the post among the counted entries; with `phone_number`, among that number's entries only. Absent when none of them had a headline.
     *
     * @return string|null
     */
    public function getHeadline(): ?string
    {
        return $this->headline;
    }
    /**
     * Newest headline Meta sent for the post among the counted entries; with `phone_number`, among that number's entries only. Absent when none of them had a headline.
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
     * Distinct messages in the period whose referral named this post, one for each tap followed by a message; with `phone_number`, only that number's. High-volume counts are approximate.
     *
     * @return int|null
     */
    public function getReceived(): ?int
    {
        return $this->received;
    }
    /**
     * Distinct messages in the period whose referral named this post, one for each tap followed by a message; with `phone_number`, only that number's. High-volume counts are approximate.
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
