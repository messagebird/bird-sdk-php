<?php

namespace MessageBird\Wire\Model;

/**
 * Per-post breakdown of received messages for the requested period, ranked by volume descending and capped at the requested `limit` (default 50, max 200).
 */
class WhatsAppInboundStatsByPostResponse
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
     * The window the server actually computed against. The summary serves two window grains: calendar days (bounds are YYYY-MM-DD) and hours (bounds are RFC 3339 instants on the hour). The grain of `from` and `to` mirrors the grain of the request's bounds.
     * 
     *
     * @var WhatsAppStatsSummaryPeriod|null
     */
    protected $period;
    /**
     * Post rows ranked by received-message volume descending, capped at the requested `limit`. A post with no messages in the period is absent rather than zero-filled.
     * 
     *
     * @var list<WhatsAppInboundPostStatsPoint>|null
     */
    protected $data;
    /**
     * Total distinct posts with received messages in the period, regardless of `limit`; with `phone_number`, the posts that number received messages from. When it exceeds the number of rows returned, the ranking was capped; raise `limit` (up to 200) or narrow the window to see more.
     *
     * @var int|null
     */
    protected $total;
    /**
     * The window the server actually computed against. The summary serves two window grains: calendar days (bounds are YYYY-MM-DD) and hours (bounds are RFC 3339 instants on the hour). The grain of `from` and `to` mirrors the grain of the request's bounds.
     * 
     *
     * @return WhatsAppStatsSummaryPeriod|null
     */
    public function getPeriod(): ?WhatsAppStatsSummaryPeriod
    {
        return $this->period;
    }
    /**
     * The window the server actually computed against. The summary serves two window grains: calendar days (bounds are YYYY-MM-DD) and hours (bounds are RFC 3339 instants on the hour). The grain of `from` and `to` mirrors the grain of the request's bounds.
     *
     * @param WhatsAppStatsSummaryPeriod|null $period
     *
     * @return self
     */
    public function setPeriod(?WhatsAppStatsSummaryPeriod $period): self
    {
        $this->initialized['period'] = true;
        $this->period = $period;
        return $this;
    }
    /**
     * Post rows ranked by received-message volume descending, capped at the requested `limit`. A post with no messages in the period is absent rather than zero-filled.
     * 
     *
     * @return list<WhatsAppInboundPostStatsPoint>|null
     */
    public function getData(): ?array
    {
        return $this->data;
    }
    /**
     * Post rows ranked by received-message volume descending, capped at the requested `limit`. A post with no messages in the period is absent rather than zero-filled.
     *
     * @param list<WhatsAppInboundPostStatsPoint>|null $data
     *
     * @return self
     */
    public function setData(?array $data): self
    {
        $this->initialized['data'] = true;
        $this->data = $data;
        return $this;
    }
    /**
     * Total distinct posts with received messages in the period, regardless of `limit`; with `phone_number`, the posts that number received messages from. When it exceeds the number of rows returned, the ranking was capped; raise `limit` (up to 200) or narrow the window to see more.
     *
     * @return int|null
     */
    public function getTotal(): ?int
    {
        return $this->total;
    }
    /**
     * Total distinct posts with received messages in the period, regardless of `limit`; with `phone_number`, the posts that number received messages from. When it exceeds the number of rows returned, the ranking was capped; raise `limit` (up to 200) or narrow the window to see more.
     *
     * @param int|null $total
     *
     * @return self
     */
    public function setTotal(?int $total): self
    {
        $this->initialized['total'] = true;
        $this->total = $total;
        return $this;
    }
}
