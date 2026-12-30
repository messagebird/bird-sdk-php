<?php

namespace MessageBird\Wire\Model;

/**
 * Unsubscribe counts broken down by scope (each email topic plus all marketing). Rows overlap because one recipient can opt out of a topic and then all marketing from the same email.
 */
class EmailStatsUnsubscribesResponse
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
     * The window this Brand breakdown was actually computed against. Bounds are either inclusive calendar days (YYYY-MM-DD in the requested `timezone`, UTC when omitted) or RFC 3339 UTC instants marking the starts of the first and last included 15-minute quarters (aligned to local quarter-hour boundaries when `timezone` is set).
     * 
     *
     * @var EmailStatsBrandPeriod|null
     */
    protected $period;
    /**
     * Unsubscribe rows by scope, ordered by `unsubscribes` descending. A row with `topic_id` set to `null` represents all-marketing opt-outs.
     *
     * @var list<EmailUnsubscribeScopeStatsPoint>|null
     */
    protected $data;
    /**
     * The window this Brand breakdown was actually computed against. Bounds are either inclusive calendar days (YYYY-MM-DD in the requested `timezone`, UTC when omitted) or RFC 3339 UTC instants marking the starts of the first and last included 15-minute quarters (aligned to local quarter-hour boundaries when `timezone` is set).
     * 
     *
     * @return EmailStatsBrandPeriod|null
     */
    public function getPeriod(): ?EmailStatsBrandPeriod
    {
        return $this->period;
    }
    /**
     * The window this Brand breakdown was actually computed against. Bounds are either inclusive calendar days (YYYY-MM-DD in the requested `timezone`, UTC when omitted) or RFC 3339 UTC instants marking the starts of the first and last included 15-minute quarters (aligned to local quarter-hour boundaries when `timezone` is set).
     *
     * @param EmailStatsBrandPeriod|null $period
     *
     * @return self
     */
    public function setPeriod(?EmailStatsBrandPeriod $period): self
    {
        $this->initialized['period'] = true;
        $this->period = $period;
        return $this;
    }
    /**
     * Unsubscribe rows by scope, ordered by `unsubscribes` descending. A row with `topic_id` set to `null` represents all-marketing opt-outs.
     *
     * @return list<EmailUnsubscribeScopeStatsPoint>|null
     */
    public function getData(): ?array
    {
        return $this->data;
    }
    /**
     * Unsubscribe rows by scope, ordered by `unsubscribes` descending. A row with `topic_id` set to `null` represents all-marketing opt-outs.
     *
     * @param list<EmailUnsubscribeScopeStatsPoint>|null $data
     *
     * @return self
     */
    public function setData(?array $data): self
    {
        $this->initialized['data'] = true;
        $this->data = $data;
        return $this;
    }
}
