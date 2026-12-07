<?php

namespace MessageBird\Wire\Model;

class ShareDomainDnsRequest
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
     * Email recipients for the domain's current DNS records. The first address is the direct recipient and the rest are copied on the same email; duplicates are ignored. Any invalid address fails the whole request with `422`.
     *
     * @var list<string>|null
     */
    protected $emails;
    /**
     * Adds the MX records that route the domain's incoming email to Bird. They are included only while receiving is enabled for the domain. Bird's MX records use priority 10. Mail goes to the lowest priority number and is split between records with the same number, so check the domain's existing MX records before publishing these.
     *
     * @var bool|null
     */
    protected $includeReceiving = false;
    /**
     * Email recipients for the domain's current DNS records. The first address is the direct recipient and the rest are copied on the same email; duplicates are ignored. Any invalid address fails the whole request with `422`.
     *
     * @return list<string>|null
     */
    public function getEmails(): ?array
    {
        return $this->emails;
    }
    /**
     * Email recipients for the domain's current DNS records. The first address is the direct recipient and the rest are copied on the same email; duplicates are ignored. Any invalid address fails the whole request with `422`.
     *
     * @param list<string>|null $emails
     *
     * @return self
     */
    public function setEmails(?array $emails): self
    {
        $this->initialized['emails'] = true;
        $this->emails = $emails;
        return $this;
    }
    /**
     * Adds the MX records that route the domain's incoming email to Bird. They are included only while receiving is enabled for the domain. Bird's MX records use priority 10. Mail goes to the lowest priority number and is split between records with the same number, so check the domain's existing MX records before publishing these.
     *
     * @return bool|null
     */
    public function getIncludeReceiving(): ?bool
    {
        return $this->includeReceiving;
    }
    /**
     * Adds the MX records that route the domain's incoming email to Bird. They are included only while receiving is enabled for the domain. Bird's MX records use priority 10. Mail goes to the lowest priority number and is split between records with the same number, so check the domain's existing MX records before publishing these.
     *
     * @param bool|null $includeReceiving
     *
     * @return self
     */
    public function setIncludeReceiving(?bool $includeReceiving): self
    {
        $this->initialized['includeReceiving'] = true;
        $this->includeReceiving = $includeReceiving;
        return $this;
    }
}
