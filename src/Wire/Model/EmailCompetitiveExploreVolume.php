<?php

namespace MessageBird\Wire\Model;

/**
 * The domain's volume over the window, in total and as a series.
 */
class EmailCompetitiveExploreVolume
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
     * Volume over the whole window; null when `status` is `unavailable`.
     *
     * @var EmailCompetitiveExploreVolumeTotal|null
     */
    protected $total;
    /**
     * The width of each series bucket, which the panel sets from the window's length:
     * 
     * - `day` for windows up to 31 days.
     * - `week` for windows up to 182 days.
     * - `month` (calendar months) beyond that.
     * 
     * `null` when the series could not be read or holds no bucket.
     * 
     *
     * @var string|null
     */
    protected $grain;
    /**
     * The window's buckets, oldest first. Empty when `status` is `unavailable`.
     *
     * @var list<EmailCompetitiveExploreVolumeBucket>|null
     */
    protected $series;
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
     * Volume over the whole window; null when `status` is `unavailable`.
     *
     * @return EmailCompetitiveExploreVolumeTotal|null
     */
    public function getTotal(): ?EmailCompetitiveExploreVolumeTotal
    {
        return $this->total;
    }
    /**
     * Volume over the whole window; null when `status` is `unavailable`.
     *
     * @param EmailCompetitiveExploreVolumeTotal|null $total
     *
     * @return self
     */
    public function setTotal(?EmailCompetitiveExploreVolumeTotal $total): self
    {
        $this->initialized['total'] = true;
        $this->total = $total;
        return $this;
    }
    /**
     * The width of each series bucket, which the panel sets from the window's length:
     * 
     * - `day` for windows up to 31 days.
     * - `week` for windows up to 182 days.
     * - `month` (calendar months) beyond that.
     * 
     * `null` when the series could not be read or holds no bucket.
     * 
     *
     * @return string|null
     */
    public function getGrain(): ?string
    {
        return $this->grain;
    }
    /**
    * The width of each series bucket, which the panel sets from the window's length:
    
    - `day` for windows up to 31 days.
    - `week` for windows up to 182 days.
    - `month` (calendar months) beyond that.
    
    `null` when the series could not be read or holds no bucket.
    
    *
    * @param string|null $grain
    *
    * @return self
    */
    public function setGrain(?string $grain): self
    {
        $this->initialized['grain'] = true;
        $this->grain = $grain;
        return $this;
    }
    /**
     * The window's buckets, oldest first. Empty when `status` is `unavailable`.
     *
     * @return list<EmailCompetitiveExploreVolumeBucket>|null
     */
    public function getSeries(): ?array
    {
        return $this->series;
    }
    /**
     * The window's buckets, oldest first. Empty when `status` is `unavailable`.
     *
     * @param list<EmailCompetitiveExploreVolumeBucket>|null $series
     *
     * @return self
     */
    public function setSeries(?array $series): self
    {
        $this->initialized['series'] = true;
        $this->series = $series;
        return $this;
    }
}
