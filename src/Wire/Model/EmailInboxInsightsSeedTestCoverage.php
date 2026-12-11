<?php

namespace MessageBird\Wire\Model;

/**
 * Current address counts for the selected seed-test options, before registration.
 */
class EmailInboxInsightsSeedTestCoverage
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
     * The resource represented by this response.
     *
     * @var string|null
     */
    protected $resource;
    /**
     * The sending domain the test would measure.
     *
     * @var string|null
     */
    protected $domain;
    /**
     * Total seed addresses matching all selected options.
     *
     * @var int|null
     */
    protected $seedCount;
    /**
     * Providers with matching addresses, ordered by provider name. An absent provider has no matching addresses.
     *
     * @var list<EmailInboxInsightsSeedProviderCoverage>|null
     */
    protected $providers;
    /**
     * The resource represented by this response.
     *
     * @return string|null
     */
    public function getResource(): ?string
    {
        return $this->resource;
    }
    /**
     * The resource represented by this response.
     *
     * @param string|null $resource
     *
     * @return self
     */
    public function setResource(?string $resource): self
    {
        $this->initialized['resource'] = true;
        $this->resource = $resource;
        return $this;
    }
    /**
     * The sending domain the test would measure.
     *
     * @return string|null
     */
    public function getDomain(): ?string
    {
        return $this->domain;
    }
    /**
     * The sending domain the test would measure.
     *
     * @param string|null $domain
     *
     * @return self
     */
    public function setDomain(?string $domain): self
    {
        $this->initialized['domain'] = true;
        $this->domain = $domain;
        return $this;
    }
    /**
     * Total seed addresses matching all selected options.
     *
     * @return int|null
     */
    public function getSeedCount(): ?int
    {
        return $this->seedCount;
    }
    /**
     * Total seed addresses matching all selected options.
     *
     * @param int|null $seedCount
     *
     * @return self
     */
    public function setSeedCount(?int $seedCount): self
    {
        $this->initialized['seedCount'] = true;
        $this->seedCount = $seedCount;
        return $this;
    }
    /**
     * Providers with matching addresses, ordered by provider name. An absent provider has no matching addresses.
     *
     * @return list<EmailInboxInsightsSeedProviderCoverage>|null
     */
    public function getProviders(): ?array
    {
        return $this->providers;
    }
    /**
     * Providers with matching addresses, ordered by provider name. An absent provider has no matching addresses.
     *
     * @param list<EmailInboxInsightsSeedProviderCoverage>|null $providers
     *
     * @return self
     */
    public function setProviders(?array $providers): self
    {
        $this->initialized['providers'] = true;
        $this->providers = $providers;
        return $this;
    }
}
