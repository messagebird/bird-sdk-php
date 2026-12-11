<?php

namespace MessageBird\Wire\Model;

/**
 * Panel companies found behind the workspace's verified sending domains.
 */
class EmailCompetitiveDeclarationSuggestions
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
     * Each company found, with the verified domains that led to it.
     *
     * @var list<EmailCompetitiveDeclarationSuggestion>|null
     */
    protected $suggestions;
    /**
     * Verified sending domains looked up that no panel company sends from.
     *
     * @var list<string>|null
     */
    protected $unmatchedDomains;
    /**
     * `false` when a lookup failed, so a company may be missing. Ask again shortly before concluding the workspace is not in the panel.
     *
     * @var bool|null
     */
    protected $complete;
    /**
     * `true` when some verified sending domains were not looked up. One request looks up eight names, and a subdomain and its registered domain count as two.
     *
     * @var bool|null
     */
    protected $truncated;
    /**
     * Each company found, with the verified domains that led to it.
     *
     * @return list<EmailCompetitiveDeclarationSuggestion>|null
     */
    public function getSuggestions(): ?array
    {
        return $this->suggestions;
    }
    /**
     * Each company found, with the verified domains that led to it.
     *
     * @param list<EmailCompetitiveDeclarationSuggestion>|null $suggestions
     *
     * @return self
     */
    public function setSuggestions(?array $suggestions): self
    {
        $this->initialized['suggestions'] = true;
        $this->suggestions = $suggestions;
        return $this;
    }
    /**
     * Verified sending domains looked up that no panel company sends from.
     *
     * @return list<string>|null
     */
    public function getUnmatchedDomains(): ?array
    {
        return $this->unmatchedDomains;
    }
    /**
     * Verified sending domains looked up that no panel company sends from.
     *
     * @param list<string>|null $unmatchedDomains
     *
     * @return self
     */
    public function setUnmatchedDomains(?array $unmatchedDomains): self
    {
        $this->initialized['unmatchedDomains'] = true;
        $this->unmatchedDomains = $unmatchedDomains;
        return $this;
    }
    /**
     * `false` when a lookup failed, so a company may be missing. Ask again shortly before concluding the workspace is not in the panel.
     *
     * @return bool|null
     */
    public function getComplete(): ?bool
    {
        return $this->complete;
    }
    /**
     * `false` when a lookup failed, so a company may be missing. Ask again shortly before concluding the workspace is not in the panel.
     *
     * @param bool|null $complete
     *
     * @return self
     */
    public function setComplete(?bool $complete): self
    {
        $this->initialized['complete'] = true;
        $this->complete = $complete;
        return $this;
    }
    /**
     * `true` when some verified sending domains were not looked up. One request looks up eight names, and a subdomain and its registered domain count as two.
     *
     * @return bool|null
     */
    public function getTruncated(): ?bool
    {
        return $this->truncated;
    }
    /**
     * `true` when some verified sending domains were not looked up. One request looks up eight names, and a subdomain and its registered domain count as two.
     *
     * @param bool|null $truncated
     *
     * @return self
     */
    public function setTruncated(?bool $truncated): self
    {
        $this->initialized['truncated'] = true;
        $this->truncated = $truncated;
        return $this;
    }
}
