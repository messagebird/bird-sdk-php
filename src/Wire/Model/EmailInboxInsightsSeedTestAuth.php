<?php

namespace MessageBird\Wire\Model;

/**
 * Authentication measured at seed mailboxes for this test. Historical tests from before registration can include multiple sends from a recurring campaign. This status applies only to authentication. Read inbox placement independently. When status is `ok`, a zero rate is measured and a null rate is unknown. Each check can evaluate a different number of messages. The test's `seed_count` does not give those counts. A result other than pass can include a missing verdict, so the remaining percentage does not establish an explicit failure rate.
 */
class EmailInboxInsightsSeedTestAuth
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
     * Percentage of recorded SPF results that passed. This count excludes null verdicts but can include explicit missing results. Use only non-null rates with status `ok`. The number of results can differ from `seed_count`.
     * 
     *
     * @var float|null
     */
    protected $spfPassRatePercent;
    /**
     * Percentage of recorded DKIM results that passed. This count excludes null verdicts but can include explicit missing results. Use only non-null rates with status `ok`. The number of results can differ from `seed_count`.
     * 
     *
     * @var float|null
     */
    protected $dkimPassRatePercent;
    /**
     * Percentage of recorded DMARC alignment results that passed. This count excludes null verdicts but can include explicit missing results. Use only non-null rates with status `ok`. The number of results can differ from `seed_count`.
     * 
     *
     * @var float|null
     */
    protected $dmarcAlignedRatePercent;
    /**
     * Whether a section of the response carries figures, and when it does not, why.
     * 
     * `ok` means the section is populated. `no_data` means the measurement ran and
     * observed nothing to report for this domain in the period. `not_configured`
     * means the section needs a setup step that has not been completed yet, such as
     * connecting Google Postmaster Tools; treat it as an invitation to finish
     * setup rather than a fault. `unavailable` means the figures could not be retrieved this time and
     * the same request may well succeed on a retry; the rest of the response is
     * unaffected. `not_applicable` means the section is meaningless for this domain
     * in this period, so there is nothing to show or fix.
     * 
     * A successful response never implies every section is populated; read each
     * section's status rather than assuming figures are present.
     * 
     *
     * @var string|null
     */
    protected $status;
    /**
     * Percentage of recorded SPF results that passed. This count excludes null verdicts but can include explicit missing results. Use only non-null rates with status `ok`. The number of results can differ from `seed_count`.
     * 
     *
     * @return float|null
     */
    public function getSpfPassRatePercent(): ?float
    {
        return $this->spfPassRatePercent;
    }
    /**
     * Percentage of recorded SPF results that passed. This count excludes null verdicts but can include explicit missing results. Use only non-null rates with status `ok`. The number of results can differ from `seed_count`.
     *
     * @param float|null $spfPassRatePercent
     *
     * @return self
     */
    public function setSpfPassRatePercent(?float $spfPassRatePercent): self
    {
        $this->initialized['spfPassRatePercent'] = true;
        $this->spfPassRatePercent = $spfPassRatePercent;
        return $this;
    }
    /**
     * Percentage of recorded DKIM results that passed. This count excludes null verdicts but can include explicit missing results. Use only non-null rates with status `ok`. The number of results can differ from `seed_count`.
     * 
     *
     * @return float|null
     */
    public function getDkimPassRatePercent(): ?float
    {
        return $this->dkimPassRatePercent;
    }
    /**
     * Percentage of recorded DKIM results that passed. This count excludes null verdicts but can include explicit missing results. Use only non-null rates with status `ok`. The number of results can differ from `seed_count`.
     *
     * @param float|null $dkimPassRatePercent
     *
     * @return self
     */
    public function setDkimPassRatePercent(?float $dkimPassRatePercent): self
    {
        $this->initialized['dkimPassRatePercent'] = true;
        $this->dkimPassRatePercent = $dkimPassRatePercent;
        return $this;
    }
    /**
     * Percentage of recorded DMARC alignment results that passed. This count excludes null verdicts but can include explicit missing results. Use only non-null rates with status `ok`. The number of results can differ from `seed_count`.
     * 
     *
     * @return float|null
     */
    public function getDmarcAlignedRatePercent(): ?float
    {
        return $this->dmarcAlignedRatePercent;
    }
    /**
     * Percentage of recorded DMARC alignment results that passed. This count excludes null verdicts but can include explicit missing results. Use only non-null rates with status `ok`. The number of results can differ from `seed_count`.
     *
     * @param float|null $dmarcAlignedRatePercent
     *
     * @return self
     */
    public function setDmarcAlignedRatePercent(?float $dmarcAlignedRatePercent): self
    {
        $this->initialized['dmarcAlignedRatePercent'] = true;
        $this->dmarcAlignedRatePercent = $dmarcAlignedRatePercent;
        return $this;
    }
    /**
     * Whether a section of the response carries figures, and when it does not, why.
     * 
     * `ok` means the section is populated. `no_data` means the measurement ran and
     * observed nothing to report for this domain in the period. `not_configured`
     * means the section needs a setup step that has not been completed yet, such as
     * connecting Google Postmaster Tools; treat it as an invitation to finish
     * setup rather than a fault. `unavailable` means the figures could not be retrieved this time and
     * the same request may well succeed on a retry; the rest of the response is
     * unaffected. `not_applicable` means the section is meaningless for this domain
     * in this period, so there is nothing to show or fix.
     * 
     * A successful response never implies every section is populated; read each
     * section's status rather than assuming figures are present.
     * 
     *
     * @return string|null
     */
    public function getStatus(): ?string
    {
        return $this->status;
    }
    /**
    * Whether a section of the response carries figures, and when it does not, why.
    
    `ok` means the section is populated. `no_data` means the measurement ran and
    observed nothing to report for this domain in the period. `not_configured`
    means the section needs a setup step that has not been completed yet, such as
    connecting Google Postmaster Tools; treat it as an invitation to finish
    setup rather than a fault. `unavailable` means the figures could not be retrieved this time and
    the same request may well succeed on a retry; the rest of the response is
    unaffected. `not_applicable` means the section is meaningless for this domain
    in this period, so there is nothing to show or fix.
    
    A successful response never implies every section is populated; read each
    section's status rather than assuming figures are present.
    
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
}
