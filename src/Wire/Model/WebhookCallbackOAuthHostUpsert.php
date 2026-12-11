<?php

namespace MessageBird\Wire\Model;

class WebhookCallbackOAuthHostUpsert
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
     * Public DNS hostname to allowlist for OAuth Bearer tokens on direct callbacks (HTTPS port 443 only; normalized to lowercase ASCII). Authorizes sending the bound profile's Bearer token to every HTTPS/443 path on this hostname; only allowlist a dedicated hostname you control, never a shared webhook catch-all host. Must not include scheme, port, path, credentials, wildcards, or IP literals.
     *
     * @var string|null
     */
    protected $host;
    /**
     * @var string|null
     */
    protected $oauthProfileId;
    /**
     * Public DNS hostname to allowlist for OAuth Bearer tokens on direct callbacks (HTTPS port 443 only; normalized to lowercase ASCII). Authorizes sending the bound profile's Bearer token to every HTTPS/443 path on this hostname; only allowlist a dedicated hostname you control, never a shared webhook catch-all host. Must not include scheme, port, path, credentials, wildcards, or IP literals.
     *
     * @return string|null
     */
    public function getHost(): ?string
    {
        return $this->host;
    }
    /**
     * Public DNS hostname to allowlist for OAuth Bearer tokens on direct callbacks (HTTPS port 443 only; normalized to lowercase ASCII). Authorizes sending the bound profile's Bearer token to every HTTPS/443 path on this hostname; only allowlist a dedicated hostname you control, never a shared webhook catch-all host. Must not include scheme, port, path, credentials, wildcards, or IP literals.
     *
     * @param string|null $host
     *
     * @return self
     */
    public function setHost(?string $host): self
    {
        $this->initialized['host'] = true;
        $this->host = $host;
        return $this;
    }
    /**
     * @return string|null
     */
    public function getOauthProfileId(): ?string
    {
        return $this->oauthProfileId;
    }
    /**
     * @param string|null $oauthProfileId
     *
     * @return self
     */
    public function setOauthProfileId(?string $oauthProfileId): self
    {
        $this->initialized['oauthProfileId'] = true;
        $this->oauthProfileId = $oauthProfileId;
        return $this;
    }
}
