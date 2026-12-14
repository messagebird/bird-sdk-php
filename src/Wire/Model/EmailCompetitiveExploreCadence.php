<?php

namespace MessageBird\Wire\Model;

/**
 * How often the domain sends campaigns. The panel averages whole weeks counted back from now, so this covers the whole weeks between `from` and now (at least one and at most 52), not the window's end: for a window ending in the past it spans more than the window, and for a start less than a week ago it spans the last 7 days.
 */
class EmailCompetitiveExploreCadence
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
     * Whether panel figures are available for a row, and when they are not, why.
     * 
     * `ok` means the panel reported figures for the requested period. `not_in_panel`
     * means the panel does not track the sending domain at all, which is common for
     * smaller and newer senders. `no_data` means the panel tracks the domain but
     * observed no mail from it in the period. `unavailable` means the figures could
     * not be retrieved this time and the same request may well succeed on a retry.
     * 
     *
     * @var string|null
     */
    protected $status;
    /**
     * Average campaigns per week; null unless `status` is `ok`.
     *
     * @var float|null
     */
    protected $campaignsPerWeek;
    /**
     * The whole weeks the average covers, counted back from now: the complete weeks between `from` and today, at least one and at most 52, the most the panel averages.
     * 
     *
     * @var int|null
     */
    protected $weeks;
    /**
     * Whether panel figures are available for a row, and when they are not, why.
     * 
     * `ok` means the panel reported figures for the requested period. `not_in_panel`
     * means the panel does not track the sending domain at all, which is common for
     * smaller and newer senders. `no_data` means the panel tracks the domain but
     * observed no mail from it in the period. `unavailable` means the figures could
     * not be retrieved this time and the same request may well succeed on a retry.
     * 
     *
     * @return string|null
     */
    public function getStatus(): ?string
    {
        return $this->status;
    }
    /**
    * Whether panel figures are available for a row, and when they are not, why.
    
    `ok` means the panel reported figures for the requested period. `not_in_panel`
    means the panel does not track the sending domain at all, which is common for
    smaller and newer senders. `no_data` means the panel tracks the domain but
    observed no mail from it in the period. `unavailable` means the figures could
    not be retrieved this time and the same request may well succeed on a retry.
    
    *
    * @param string|null $status
    *
    * @return self
    */
    public function setStatus(?string $status): self
    {
        $this->initialized['status'] = true;
        $this->status = $status;
        return $this;
    }
    /**
     * Average campaigns per week; null unless `status` is `ok`.
     *
     * @return float|null
     */
    public function getCampaignsPerWeek(): ?float
    {
        return $this->campaignsPerWeek;
    }
    /**
     * Average campaigns per week; null unless `status` is `ok`.
     *
     * @param float|null $campaignsPerWeek
     *
     * @return self
     */
    public function setCampaignsPerWeek(?float $campaignsPerWeek): self
    {
        $this->initialized['campaignsPerWeek'] = true;
        $this->campaignsPerWeek = $campaignsPerWeek;
        return $this;
    }
    /**
     * The whole weeks the average covers, counted back from now: the complete weeks between `from` and today, at least one and at most 52, the most the panel averages.
     * 
     *
     * @return int|null
     */
    public function getWeeks(): ?int
    {
        return $this->weeks;
    }
    /**
     * The whole weeks the average covers, counted back from now: the complete weeks between `from` and today, at least one and at most 52, the most the panel averages.
     *
     * @param int|null $weeks
     *
     * @return self
     */
    public function setWeeks(?int $weeks): self
    {
        $this->initialized['weeks'] = true;
        $this->weeks = $weeks;
        return $this;
    }
}
