<?php

namespace MessageBird\Wire\Model;

/**
 * The email service providers the domain sends through and its estimated list size, over the panel's own trailing 30 days rather than the window.
 */
class EmailCompetitiveExploreEsp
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
     * The providers the panel detected. Often empty even for a domain that sends through one, so an empty list does not mean it uses none.
     * 
     *
     * @var list<EmailCompetitiveExploreEspRef>|null
     */
    protected $esps;
    /**
     * Estimated number of recipients the domain mails; null when the panel has no estimate.
     *
     * @var int|null
     */
    protected $listSize;
    /**
     * When the panel last computed these figures; null when it has not.
     *
     * @var \DateTime|null
     */
    protected $asOf;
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
     * The providers the panel detected. Often empty even for a domain that sends through one, so an empty list does not mean it uses none.
     * 
     *
     * @return list<EmailCompetitiveExploreEspRef>|null
     */
    public function getEsps(): ?array
    {
        return $this->esps;
    }
    /**
     * The providers the panel detected. Often empty even for a domain that sends through one, so an empty list does not mean it uses none.
     *
     * @param list<EmailCompetitiveExploreEspRef>|null $esps
     *
     * @return self
     */
    public function setEsps(?array $esps): self
    {
        $this->initialized['esps'] = true;
        $this->esps = $esps;
        return $this;
    }
    /**
     * Estimated number of recipients the domain mails; null when the panel has no estimate.
     *
     * @return int|null
     */
    public function getListSize(): ?int
    {
        return $this->listSize;
    }
    /**
     * Estimated number of recipients the domain mails; null when the panel has no estimate.
     *
     * @param int|null $listSize
     *
     * @return self
     */
    public function setListSize(?int $listSize): self
    {
        $this->initialized['listSize'] = true;
        $this->listSize = $listSize;
        return $this;
    }
    /**
     * When the panel last computed these figures; null when it has not.
     *
     * @return \DateTime|null
     */
    public function getAsOf(): ?\DateTime
    {
        return $this->asOf;
    }
    /**
     * When the panel last computed these figures; null when it has not.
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
}
