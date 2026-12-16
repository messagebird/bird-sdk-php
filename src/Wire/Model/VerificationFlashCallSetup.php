<?php

namespace MessageBird\Wire\Model;

class VerificationFlashCallSetup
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
     * Wallet currency for setting a workspace limit, including when spending is unlimited. Null until a wallet currency is available.
     *
     * @var string|null
     */
    protected $walletCurrencyCode;
    /**
     * Whether Bird has enabled Flash Call for your organization.
     *
     * @var bool|null
     */
    protected $enabled;
    /**
     * Available destination countries, after country policy, coverage and workspace restrictions.
     *
     * @var list<string>|null
     */
    protected $countries;
    /**
     * Gross spending limit for this workspace in its wallet currency. Null with spend_limit_status ready means unlimited. Otherwise null means the wallet currency or a required conversion is unavailable. A zero maximum confirms a zero limit without converting the saved amount. A zero limit prevents new calls.
     *
     * @var VerificationFlashCallSetupSpendLimit|null
     */
    protected $spendLimit;
    /**
     * Rolling period to which the spending limit applies, in seconds.
     *
     * @var int|null
     */
    protected $spendWindowSeconds;
    /**
     * Countries currently available from Bird before applying this workspace's Flash-only selection.
     *
     * @var list<string>|null
     */
    protected $availableCountries;
    /**
     * Saved Flash-only selection. Null allows all available countries; an empty list prevents new calls. Saved countries remain listed if Bird later pauses them.
     *
     * @var list<string>|null
     */
    protected $allowedCountries;
    /**
     * Bird's default rolling 24-hour workspace spending limit in the wallet currency. Unlimited by default. Null means unlimited when wallet_currency_code is available, or that the wallet currency is unavailable.
     *
     * @var VerificationFlashCallSetupDefaultSpendLimit|null
     */
    protected $defaultSpendLimit;
    /**
     * Maximum rolling 24-hour workspace spending limit permitted by Bird in the wallet currency. Unlimited by default. Null means unlimited when wallet_currency_code is available, or that the wallet currency is unavailable.
     *
     * @var VerificationFlashCallSetupMaxSpendLimit|null
     */
    protected $maxSpendLimit;
    /**
     * Saved workspace limit expressed in the current wallet currency. Null when no override is saved or its currency conversion is unavailable or unnecessary because the maximum is zero. Any finite max_spend_limit caps the effective spend_limit.
     *
     * @var VerificationFlashCallSetupWorkspaceSpendLimit|null
     */
    protected $workspaceSpendLimit;
    /**
     * Original saved workspace limit in the currency used when it was set. Null uses Bird's default. Remains available if conversion into the current wallet currency fails.
     *
     * @var VerificationFlashCallSetupSavedWorkspaceSpendLimit|null
     */
    protected $savedWorkspaceSpendLimit;
    /**
     * Whether the effective spending limit is confirmed. ready includes a confirmed zero limit and unlimited spending (spend_limit is null). wallet_required means the wallet currency is unavailable. conversion_unavailable means the saved limit could not be converted to the wallet currency. Refresh setup to try again. This may be a lookup timeout and does not establish that call admission will fail. Call admission independently requires a wallet and any needed currency conversion.
     * 
     *
     * @var string|null
     */
    protected $spendLimitStatus;
    /**
     * Wallet currency for setting a workspace limit, including when spending is unlimited. Null until a wallet currency is available.
     *
     * @return string|null
     */
    public function getWalletCurrencyCode(): ?string
    {
        return $this->walletCurrencyCode;
    }
    /**
     * Wallet currency for setting a workspace limit, including when spending is unlimited. Null until a wallet currency is available.
     *
     * @param string|null $walletCurrencyCode
     *
     * @return self
     */
    public function setWalletCurrencyCode(?string $walletCurrencyCode): self
    {
        $this->initialized['walletCurrencyCode'] = true;
        $this->walletCurrencyCode = $walletCurrencyCode;
        return $this;
    }
    /**
     * Whether Bird has enabled Flash Call for your organization.
     *
     * @return bool|null
     */
    public function getEnabled(): ?bool
    {
        return $this->enabled;
    }
    /**
     * Whether Bird has enabled Flash Call for your organization.
     *
     * @param bool|null $enabled
     *
     * @return self
     */
    public function setEnabled(?bool $enabled): self
    {
        $this->initialized['enabled'] = true;
        $this->enabled = $enabled;
        return $this;
    }
    /**
     * Available destination countries, after country policy, coverage and workspace restrictions.
     *
     * @return list<string>|null
     */
    public function getCountries(): ?array
    {
        return $this->countries;
    }
    /**
     * Available destination countries, after country policy, coverage and workspace restrictions.
     *
     * @param list<string>|null $countries
     *
     * @return self
     */
    public function setCountries(?array $countries): self
    {
        $this->initialized['countries'] = true;
        $this->countries = $countries;
        return $this;
    }
    /**
     * Gross spending limit for this workspace in its wallet currency. Null with spend_limit_status ready means unlimited. Otherwise null means the wallet currency or a required conversion is unavailable. A zero maximum confirms a zero limit without converting the saved amount. A zero limit prevents new calls.
     *
     * @return VerificationFlashCallSetupSpendLimit|null
     */
    public function getSpendLimit(): ?VerificationFlashCallSetupSpendLimit
    {
        return $this->spendLimit;
    }
    /**
     * Gross spending limit for this workspace in its wallet currency. Null with spend_limit_status ready means unlimited. Otherwise null means the wallet currency or a required conversion is unavailable. A zero maximum confirms a zero limit without converting the saved amount. A zero limit prevents new calls.
     *
     * @param VerificationFlashCallSetupSpendLimit|null $spendLimit
     *
     * @return self
     */
    public function setSpendLimit(?VerificationFlashCallSetupSpendLimit $spendLimit): self
    {
        $this->initialized['spendLimit'] = true;
        $this->spendLimit = $spendLimit;
        return $this;
    }
    /**
     * Rolling period to which the spending limit applies, in seconds.
     *
     * @return int|null
     */
    public function getSpendWindowSeconds(): ?int
    {
        return $this->spendWindowSeconds;
    }
    /**
     * Rolling period to which the spending limit applies, in seconds.
     *
     * @param int|null $spendWindowSeconds
     *
     * @return self
     */
    public function setSpendWindowSeconds(?int $spendWindowSeconds): self
    {
        $this->initialized['spendWindowSeconds'] = true;
        $this->spendWindowSeconds = $spendWindowSeconds;
        return $this;
    }
    /**
     * Countries currently available from Bird before applying this workspace's Flash-only selection.
     *
     * @return list<string>|null
     */
    public function getAvailableCountries(): ?array
    {
        return $this->availableCountries;
    }
    /**
     * Countries currently available from Bird before applying this workspace's Flash-only selection.
     *
     * @param list<string>|null $availableCountries
     *
     * @return self
     */
    public function setAvailableCountries(?array $availableCountries): self
    {
        $this->initialized['availableCountries'] = true;
        $this->availableCountries = $availableCountries;
        return $this;
    }
    /**
     * Saved Flash-only selection. Null allows all available countries; an empty list prevents new calls. Saved countries remain listed if Bird later pauses them.
     *
     * @return list<string>|null
     */
    public function getAllowedCountries(): ?array
    {
        return $this->allowedCountries;
    }
    /**
     * Saved Flash-only selection. Null allows all available countries; an empty list prevents new calls. Saved countries remain listed if Bird later pauses them.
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
     * Bird's default rolling 24-hour workspace spending limit in the wallet currency. Unlimited by default. Null means unlimited when wallet_currency_code is available, or that the wallet currency is unavailable.
     *
     * @return VerificationFlashCallSetupDefaultSpendLimit|null
     */
    public function getDefaultSpendLimit(): ?VerificationFlashCallSetupDefaultSpendLimit
    {
        return $this->defaultSpendLimit;
    }
    /**
     * Bird's default rolling 24-hour workspace spending limit in the wallet currency. Unlimited by default. Null means unlimited when wallet_currency_code is available, or that the wallet currency is unavailable.
     *
     * @param VerificationFlashCallSetupDefaultSpendLimit|null $defaultSpendLimit
     *
     * @return self
     */
    public function setDefaultSpendLimit(?VerificationFlashCallSetupDefaultSpendLimit $defaultSpendLimit): self
    {
        $this->initialized['defaultSpendLimit'] = true;
        $this->defaultSpendLimit = $defaultSpendLimit;
        return $this;
    }
    /**
     * Maximum rolling 24-hour workspace spending limit permitted by Bird in the wallet currency. Unlimited by default. Null means unlimited when wallet_currency_code is available, or that the wallet currency is unavailable.
     *
     * @return VerificationFlashCallSetupMaxSpendLimit|null
     */
    public function getMaxSpendLimit(): ?VerificationFlashCallSetupMaxSpendLimit
    {
        return $this->maxSpendLimit;
    }
    /**
     * Maximum rolling 24-hour workspace spending limit permitted by Bird in the wallet currency. Unlimited by default. Null means unlimited when wallet_currency_code is available, or that the wallet currency is unavailable.
     *
     * @param VerificationFlashCallSetupMaxSpendLimit|null $maxSpendLimit
     *
     * @return self
     */
    public function setMaxSpendLimit(?VerificationFlashCallSetupMaxSpendLimit $maxSpendLimit): self
    {
        $this->initialized['maxSpendLimit'] = true;
        $this->maxSpendLimit = $maxSpendLimit;
        return $this;
    }
    /**
     * Saved workspace limit expressed in the current wallet currency. Null when no override is saved or its currency conversion is unavailable or unnecessary because the maximum is zero. Any finite max_spend_limit caps the effective spend_limit.
     *
     * @return VerificationFlashCallSetupWorkspaceSpendLimit|null
     */
    public function getWorkspaceSpendLimit(): ?VerificationFlashCallSetupWorkspaceSpendLimit
    {
        return $this->workspaceSpendLimit;
    }
    /**
     * Saved workspace limit expressed in the current wallet currency. Null when no override is saved or its currency conversion is unavailable or unnecessary because the maximum is zero. Any finite max_spend_limit caps the effective spend_limit.
     *
     * @param VerificationFlashCallSetupWorkspaceSpendLimit|null $workspaceSpendLimit
     *
     * @return self
     */
    public function setWorkspaceSpendLimit(?VerificationFlashCallSetupWorkspaceSpendLimit $workspaceSpendLimit): self
    {
        $this->initialized['workspaceSpendLimit'] = true;
        $this->workspaceSpendLimit = $workspaceSpendLimit;
        return $this;
    }
    /**
     * Original saved workspace limit in the currency used when it was set. Null uses Bird's default. Remains available if conversion into the current wallet currency fails.
     *
     * @return VerificationFlashCallSetupSavedWorkspaceSpendLimit|null
     */
    public function getSavedWorkspaceSpendLimit(): ?VerificationFlashCallSetupSavedWorkspaceSpendLimit
    {
        return $this->savedWorkspaceSpendLimit;
    }
    /**
     * Original saved workspace limit in the currency used when it was set. Null uses Bird's default. Remains available if conversion into the current wallet currency fails.
     *
     * @param VerificationFlashCallSetupSavedWorkspaceSpendLimit|null $savedWorkspaceSpendLimit
     *
     * @return self
     */
    public function setSavedWorkspaceSpendLimit(?VerificationFlashCallSetupSavedWorkspaceSpendLimit $savedWorkspaceSpendLimit): self
    {
        $this->initialized['savedWorkspaceSpendLimit'] = true;
        $this->savedWorkspaceSpendLimit = $savedWorkspaceSpendLimit;
        return $this;
    }
    /**
     * Whether the effective spending limit is confirmed. ready includes a confirmed zero limit and unlimited spending (spend_limit is null). wallet_required means the wallet currency is unavailable. conversion_unavailable means the saved limit could not be converted to the wallet currency. Refresh setup to try again. This may be a lookup timeout and does not establish that call admission will fail. Call admission independently requires a wallet and any needed currency conversion.
     * 
     *
     * @return string|null
     */
    public function getSpendLimitStatus(): ?string
    {
        return $this->spendLimitStatus;
    }
    /**
     * Whether the effective spending limit is confirmed. ready includes a confirmed zero limit and unlimited spending (spend_limit is null). wallet_required means the wallet currency is unavailable. conversion_unavailable means the saved limit could not be converted to the wallet currency. Refresh setup to try again. This may be a lookup timeout and does not establish that call admission will fail. Call admission independently requires a wallet and any needed currency conversion.
     *
     * @param string|null $spendLimitStatus
     *
     * @return self
     */
    public function setSpendLimitStatus(?string $spendLimitStatus): self
    {
        $this->initialized['spendLimitStatus'] = true;
        $this->spendLimitStatus = $spendLimitStatus;
        return $this;
    }
}
