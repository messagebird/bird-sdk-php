<?php

namespace MessageBird\Wire\Model;

/**
 * Package allowance and reported consumption. `total_bytes` is the purchased allowance. `used_bytes`, `remaining_bytes`, and `used_percent` are null until usage is reported, or while a complete supplier inventory confirms the package is absent. A missing coverage in a partial inventory may retain its previous figures. Reports can lag device usage; use `as_of` to show when the balance was updated.
 */
class EsimPackageBalance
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
     * Whether a supplier read has confirmed the package is currently absent. Consumption is null while true. False also covers packages with no measurement yet; it does not promise a recent measurement.
     *
     * @var bool|null
     */
    protected $unavailable;
    /**
     * Total data in bytes, as purchased. Known from the order, so never null.
     *
     * @var int|null
     */
    protected $totalBytes;
    /**
     * Data used in bytes, or null when no current measurement is available.
     *
     * @var int|null
     */
    protected $usedBytes;
    /**
     * Data remaining in bytes, or null when no current measurement is available.
     *
     * @var int|null
     */
    protected $remainingBytes;
    /**
     * Share of the total data already used, as a percentage. Null when no current measurement is available.
     *
     * @var float|null
     */
    protected $usedPercent;
    /**
     * When the balance was last established. Before consumption is reported, this is the package delivery time. Check whether the consumption fields are null before treating this timestamp as a usage update.
     *
     * @var \DateTime|null
     */
    protected $asOf;
    /**
     * Measurement time supplied by the mobile network. Null when no measurement or measurement time is available. Use `as_of` for the balance update time.
     *
     * @var \DateTime|null
     */
    protected $observedAt;
    /**
     * When Bird last checked for a balance, including a response with no usable measurement. Null before the first check. This does not change the last measured balance time in `as_of`.
     *
     * @var \DateTime|null
     */
    protected $checkedAt;
    /**
     * Whether a supplier read has confirmed the package is currently absent. Consumption is null while true. False also covers packages with no measurement yet; it does not promise a recent measurement.
     *
     * @return bool|null
     */
    public function getUnavailable(): ?bool
    {
        return $this->unavailable;
    }
    /**
     * Whether a supplier read has confirmed the package is currently absent. Consumption is null while true. False also covers packages with no measurement yet; it does not promise a recent measurement.
     *
     * @param bool|null $unavailable
     *
     * @return self
     */
    public function setUnavailable(?bool $unavailable): self
    {
        $this->initialized['unavailable'] = true;
        $this->unavailable = $unavailable;
        return $this;
    }
    /**
     * Total data in bytes, as purchased. Known from the order, so never null.
     *
     * @return int|null
     */
    public function getTotalBytes(): ?int
    {
        return $this->totalBytes;
    }
    /**
     * Total data in bytes, as purchased. Known from the order, so never null.
     *
     * @param int|null $totalBytes
     *
     * @return self
     */
    public function setTotalBytes(?int $totalBytes): self
    {
        $this->initialized['totalBytes'] = true;
        $this->totalBytes = $totalBytes;
        return $this;
    }
    /**
     * Data used in bytes, or null when no current measurement is available.
     *
     * @return int|null
     */
    public function getUsedBytes(): ?int
    {
        return $this->usedBytes;
    }
    /**
     * Data used in bytes, or null when no current measurement is available.
     *
     * @param int|null $usedBytes
     *
     * @return self
     */
    public function setUsedBytes(?int $usedBytes): self
    {
        $this->initialized['usedBytes'] = true;
        $this->usedBytes = $usedBytes;
        return $this;
    }
    /**
     * Data remaining in bytes, or null when no current measurement is available.
     *
     * @return int|null
     */
    public function getRemainingBytes(): ?int
    {
        return $this->remainingBytes;
    }
    /**
     * Data remaining in bytes, or null when no current measurement is available.
     *
     * @param int|null $remainingBytes
     *
     * @return self
     */
    public function setRemainingBytes(?int $remainingBytes): self
    {
        $this->initialized['remainingBytes'] = true;
        $this->remainingBytes = $remainingBytes;
        return $this;
    }
    /**
     * Share of the total data already used, as a percentage. Null when no current measurement is available.
     *
     * @return float|null
     */
    public function getUsedPercent(): ?float
    {
        return $this->usedPercent;
    }
    /**
     * Share of the total data already used, as a percentage. Null when no current measurement is available.
     *
     * @param float|null $usedPercent
     *
     * @return self
     */
    public function setUsedPercent(?float $usedPercent): self
    {
        $this->initialized['usedPercent'] = true;
        $this->usedPercent = $usedPercent;
        return $this;
    }
    /**
     * When the balance was last established. Before consumption is reported, this is the package delivery time. Check whether the consumption fields are null before treating this timestamp as a usage update.
     *
     * @return \DateTime|null
     */
    public function getAsOf(): ?\DateTime
    {
        return $this->asOf;
    }
    /**
     * When the balance was last established. Before consumption is reported, this is the package delivery time. Check whether the consumption fields are null before treating this timestamp as a usage update.
     *
     * @param \DateTime|null $asOf
     *
     * @return self
     */
    public function setAsOf(?\DateTime $asOf): self
    {
        $this->initialized['asOf'] = true;
        $this->asOf = $asOf;
        return $this;
    }
    /**
     * Measurement time supplied by the mobile network. Null when no measurement or measurement time is available. Use `as_of` for the balance update time.
     *
     * @return \DateTime|null
     */
    public function getObservedAt(): ?\DateTime
    {
        return $this->observedAt;
    }
    /**
     * Measurement time supplied by the mobile network. Null when no measurement or measurement time is available. Use `as_of` for the balance update time.
     *
     * @param \DateTime|null $observedAt
     *
     * @return self
     */
    public function setObservedAt(?\DateTime $observedAt): self
    {
        $this->initialized['observedAt'] = true;
        $this->observedAt = $observedAt;
        return $this;
    }
    /**
     * When Bird last checked for a balance, including a response with no usable measurement. Null before the first check. This does not change the last measured balance time in `as_of`.
     *
     * @return \DateTime|null
     */
    public function getCheckedAt(): ?\DateTime
    {
        return $this->checkedAt;
    }
    /**
     * When Bird last checked for a balance, including a response with no usable measurement. Null before the first check. This does not change the last measured balance time in `as_of`.
     *
     * @param \DateTime|null $checkedAt
     *
     * @return self
     */
    public function setCheckedAt(?\DateTime $checkedAt): self
    {
        $this->initialized['checkedAt'] = true;
        $this->checkedAt = $checkedAt;
        return $this;
    }
}
