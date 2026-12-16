<?php

namespace MessageBird\Wire\Model;

class VerificationFlashCallSetupUpdate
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
     * Flash-only destination countries. Omit to keep the selection, null allows all available countries, and an empty list prevents new calls. Bird's availability restrictions always apply.
     *
     * @var list<string>|null
     */
    protected $allowedCountries;
    /**
     * Rolling 24-hour workspace limit in the wallet currency, from zero up to any finite max_spend_limit, with at most six decimal places. Omit to keep the saved limit; null restores Bird's default, which is unlimited unless Bird has assigned a limit. Changes do not reset usage or end calls in progress.
     *
     * @var VerificationFlashCallSetupUpdateWorkspaceSpendLimit|null
     */
    protected $workspaceSpendLimit;
    /**
     * Flash-only destination countries. Omit to keep the selection, null allows all available countries, and an empty list prevents new calls. Bird's availability restrictions always apply.
     *
     * @return list<string>|null
     */
    public function getAllowedCountries(): ?array
    {
        return $this->allowedCountries;
    }
    /**
     * Flash-only destination countries. Omit to keep the selection, null allows all available countries, and an empty list prevents new calls. Bird's availability restrictions always apply.
     *
     * @param list<string>|null $allowedCountries
     *
     * @return self
     */
    public function setAllowedCountries(?array $allowedCountries): self
    {
        $this->initialized['allowedCountries'] = true;
        $this->allowedCountries = $allowedCountries;
        return $this;
    }
    /**
     * Rolling 24-hour workspace limit in the wallet currency, from zero up to any finite max_spend_limit, with at most six decimal places. Omit to keep the saved limit; null restores Bird's default, which is unlimited unless Bird has assigned a limit. Changes do not reset usage or end calls in progress.
     *
     * @return VerificationFlashCallSetupUpdateWorkspaceSpendLimit|null
     */
    public function getWorkspaceSpendLimit(): ?VerificationFlashCallSetupUpdateWorkspaceSpendLimit
    {
        return $this->workspaceSpendLimit;
    }
    /**
     * Rolling 24-hour workspace limit in the wallet currency, from zero up to any finite max_spend_limit, with at most six decimal places. Omit to keep the saved limit; null restores Bird's default, which is unlimited unless Bird has assigned a limit. Changes do not reset usage or end calls in progress.
     *
     * @param VerificationFlashCallSetupUpdateWorkspaceSpendLimit|null $workspaceSpendLimit
     *
     * @return self
     */
    public function setWorkspaceSpendLimit(?VerificationFlashCallSetupUpdateWorkspaceSpendLimit $workspaceSpendLimit): self
    {
        $this->initialized['workspaceSpendLimit'] = true;
        $this->workspaceSpendLimit = $workspaceSpendLimit;
        return $this;
    }
}
