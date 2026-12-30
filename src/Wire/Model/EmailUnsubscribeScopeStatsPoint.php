<?php

namespace MessageBird\Wire\Model;

/**
 * Distinct recipients who unsubscribed from one scope (an email topic, or all marketing when `topic_id` is `null`) in the requested period. Rows overlap when a recipient unsubscribes from multiple scopes and do not sum to the total unsubscribes count.
 */
class EmailUnsubscribeScopeStatsPoint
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
     * Email topic that the unsubscribe applied to, or `null` for all-marketing opt-outs.
     *
     * @var string|null
     */
    protected $topicId;
    /**
     * Current name of the topic when `topic_id` is set, or `null` for all-marketing opt-outs.
     *
     * @var string|null
     */
    protected $topicName;
    /**
     * Returns `true` when `topic_id` refers to an archived topic; `false` for active topics and all-marketing opt-outs.
     *
     * @var bool|null
     */
    protected $topicArchived;
    /**
     * Distinct recipients who unsubscribed from this scope during the period.
     *
     * @var int|null
     */
    protected $unsubscribes;
    /**
     * Email topic that the unsubscribe applied to, or `null` for all-marketing opt-outs.
     *
     * @return string|null
     */
    public function getTopicId(): ?string
    {
        return $this->topicId;
    }
    /**
     * Email topic that the unsubscribe applied to, or `null` for all-marketing opt-outs.
     *
     * @param string|null $topicId
     *
     * @return self
     */
    public function setTopicId(?string $topicId): self
    {
        $this->initialized['topicId'] = true;
        $this->topicId = $topicId;
        return $this;
    }
    /**
     * Current name of the topic when `topic_id` is set, or `null` for all-marketing opt-outs.
     *
     * @return string|null
     */
    public function getTopicName(): ?string
    {
        return $this->topicName;
    }
    /**
     * Current name of the topic when `topic_id` is set, or `null` for all-marketing opt-outs.
     *
     * @param string|null $topicName
     *
     * @return self
     */
    public function setTopicName(?string $topicName): self
    {
        $this->initialized['topicName'] = true;
        $this->topicName = $topicName;
        return $this;
    }
    /**
     * Returns `true` when `topic_id` refers to an archived topic; `false` for active topics and all-marketing opt-outs.
     *
     * @return bool|null
     */
    public function getTopicArchived(): ?bool
    {
        return $this->topicArchived;
    }
    /**
     * Returns `true` when `topic_id` refers to an archived topic; `false` for active topics and all-marketing opt-outs.
     *
     * @param bool|null $topicArchived
     *
     * @return self
     */
    public function setTopicArchived(?bool $topicArchived): self
    {
        $this->initialized['topicArchived'] = true;
        $this->topicArchived = $topicArchived;
        return $this;
    }
    /**
     * Distinct recipients who unsubscribed from this scope during the period.
     *
     * @return int|null
     */
    public function getUnsubscribes(): ?int
    {
        return $this->unsubscribes;
    }
    /**
     * Distinct recipients who unsubscribed from this scope during the period.
     *
     * @param int|null $unsubscribes
     *
     * @return self
     */
    public function setUnsubscribes(?int $unsubscribes): self
    {
        $this->initialized['unsubscribes'] = true;
        $this->unsubscribes = $unsubscribes;
        return $this;
    }
}
