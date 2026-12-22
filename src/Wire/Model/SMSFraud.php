<?php

namespace MessageBird\Wire\Model;

/**
 * Fraud risk assessment recorded for an outbound SMS message when Bird processes the send. Authentication messages are assessed asynchronously during processing. Synchronous `202 Accepted` responses and non-authentication messages return `category: unknown`, `score: -1`, and `reason: null`. The assessment is frozen once recorded and is independent of delivery or enforcement outcomes. Check the message `status` and error code to see whether Bird rejected or delivered the send. An `unknown` assessment does not establish that a message is safe.
 */
class SMSFraud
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
     * Fraud risk tier for an outbound SMS message.
     * 
     * - `high`: Strong indicators of SMS pumping or rapid recipient velocity.
     * - `medium`: Moderate destination risk or elevated recipient velocity.
     * - `low`: Assessed with clean traffic or weak historical destination signals.
     * - `unknown`: Bird could not assess the message or no assessment ran, including synchronous `202 Accepted` responses, non-authentication messages, messages predating fraud scoring, and sends where velocity evidence was unavailable and no independent destination risk signal applied. Treat an omitted `fraud` object on a replayed outbound response or event predating fraud scoring the same way. An `unknown` assessment does not establish that the message is safe.
     * 
     *
     * @var string|null
     */
    protected $category;
    /**
     * Numeric fraud score. `-1` when `category` is `unknown`; otherwise an integer from `0` to `100` where higher values indicate higher risk (`0` to `39` for `low`, `40` to `79` for `medium`, `80` to `100` for `high`).
     * 
     *
     * @var int|null
     */
    protected $score;
    /**
     * Primary coarse risk factor when `category` is `medium` or `high`, or `null` when `category` is `low` or `unknown`. Informational; branch on `category` and `score`.
     * 
     *
     * @var string|null
     */
    protected $reason;
    /**
     * Fraud risk tier for an outbound SMS message.
     * 
     * - `high`: Strong indicators of SMS pumping or rapid recipient velocity.
     * - `medium`: Moderate destination risk or elevated recipient velocity.
     * - `low`: Assessed with clean traffic or weak historical destination signals.
     * - `unknown`: Bird could not assess the message or no assessment ran, including synchronous `202 Accepted` responses, non-authentication messages, messages predating fraud scoring, and sends where velocity evidence was unavailable and no independent destination risk signal applied. Treat an omitted `fraud` object on a replayed outbound response or event predating fraud scoring the same way. An `unknown` assessment does not establish that the message is safe.
     * 
     *
     * @return string|null
     */
    public function getCategory(): ?string
    {
        return $this->category;
    }
    /**
    * Fraud risk tier for an outbound SMS message.
    
    - `high`: Strong indicators of SMS pumping or rapid recipient velocity.
    - `medium`: Moderate destination risk or elevated recipient velocity.
    - `low`: Assessed with clean traffic or weak historical destination signals.
    - `unknown`: Bird could not assess the message or no assessment ran, including synchronous `202 Accepted` responses, non-authentication messages, messages predating fraud scoring, and sends where velocity evidence was unavailable and no independent destination risk signal applied. Treat an omitted `fraud` object on a replayed outbound response or event predating fraud scoring the same way. An `unknown` assessment does not establish that the message is safe.
    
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
     * Numeric fraud score. `-1` when `category` is `unknown`; otherwise an integer from `0` to `100` where higher values indicate higher risk (`0` to `39` for `low`, `40` to `79` for `medium`, `80` to `100` for `high`).
     * 
     *
     * @return int|null
     */
    public function getScore(): ?int
    {
        return $this->score;
    }
    /**
     * Numeric fraud score. `-1` when `category` is `unknown`; otherwise an integer from `0` to `100` where higher values indicate higher risk (`0` to `39` for `low`, `40` to `79` for `medium`, `80` to `100` for `high`).
     *
     * @param int|null $score
     *
     * @return self
     */
    public function setScore(?int $score): self
    {
        $this->initialized['score'] = true;
        $this->score = $score;
        return $this;
    }
    /**
     * Primary coarse risk factor when `category` is `medium` or `high`, or `null` when `category` is `low` or `unknown`. Informational; branch on `category` and `score`.
     * 
     *
     * @return string|null
     */
    public function getReason(): ?string
    {
        return $this->reason;
    }
    /**
     * Primary coarse risk factor when `category` is `medium` or `high`, or `null` when `category` is `low` or `unknown`. Informational; branch on `category` and `score`.
     *
     * @param string|null $reason
     *
     * @return self
     */
    public function setReason(?string $reason): self
    {
        $this->initialized['reason'] = true;
        $this->reason = $reason;
        return $this;
    }
}
