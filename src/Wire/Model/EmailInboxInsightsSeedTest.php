<?php

namespace MessageBird\Wire\Model;

/**
 * The fields every view of a seed test carries.
 * 
 * There is no status field. The measurement reports none for a test it has
 * already run, and nothing else on the surface stands in for one, so a test
 * that is still waiting for its send says so by having no subject and no
 * tested-at date rather than by being labelled.
 */
class EmailInboxInsightsSeedTest extends \ArrayObject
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
     * The test's identifier. It is a string and needs to stay one: the values are long enough that any language storing every number as a floating point value will round them, and a rounded identifier matches no test.
     * 
     *
     * @var string|null
     */
    protected $testId;
    /**
     * Subject line of the tested send, or null before the send goes out. With `tested_at`, this is what distinguishes a test that has run from one still waiting for its send.
     * 
     *
     * @var string|null
     */
    protected $subject;
    /**
     * The time the test was detected, or a reporting day represented as midnight UTC when only the date is available. The timestamp does not identify its precision. Display midnight UTC as a UTC date without inferring a send time. Null while the test awaits a send.
     * 
     *
     * @var \DateTime|null
     */
    protected $testedAt;
    /**
     * The seed pool the test used, or null on a test that predates the recording of it.
     * 
     *
     * @var string|null
     */
    protected $listType;
    /**
     * The engagement behaviour the seeds simulated, or null on a test that predates the recording of it.
     * 
     *
     * @var string|null
     */
    protected $engagementProfile;
    /**
     * How many seed addresses the test used.
     *
     * @var int|null
     */
    protected $seedCount;
    /**
     * Share of the test's seed addresses that received the message in the inbox, as a percentage. Null until results arrive.
     * 
     *
     * @var float|null
     */
    protected $inboxRatePercent;
    /**
     * The per-provider grid for one seed test.
     *
     * @var EmailInboxInsightsSeedTestProviders|null
     */
    protected $providers;
    /**
     * Authentication measured at seed mailboxes for this test. Historical tests from before registration can include multiple sends from a recurring campaign. This status applies only to authentication. Read inbox placement independently. When status is `ok`, a zero rate is measured and a null rate is unknown. Each check can evaluate a different number of messages. The test's `seed_count` does not give those counts. A result other than pass can include a missing verdict, so the remaining percentage does not establish an explicit failure rate.
     * 
     *
     * @var EmailInboxInsightsSeedTestAuth|null
     */
    protected $auth;
    /**
     * Engaged against dormant placement, per provider. The status is `not_applicable` for a test run with a single-cohort engagement profile, where there is no second group to compare: hide the comparison rather than showing a zero gap.
     * 
     *
     * @var EmailInboxInsightsSeedEngagementSplit|null
     */
    protected $engagementSplit;
    /**
     * The sending domain the test was run for.
     *
     * @var string|null
     */
    protected $domain;
    /**
     * The regions the test placed seeds in, as the seed-test options name them. Null on a test that predates registration, whose regions were never recorded.
     * 
     *
     * @var list<string>|null
     */
    protected $regions;
    /**
     * Present when the response was served from a short-lived copy rather than fetched for this request: when that copy was fetched.
     * 
     *
     * @var \DateTime|null
     */
    protected $cachedAt;
    /**
     * The test's identifier. It is a string and needs to stay one: the values are long enough that any language storing every number as a floating point value will round them, and a rounded identifier matches no test.
     * 
     *
     * @return string|null
     */
    public function getTestId(): ?string
    {
        return $this->testId;
    }
    /**
     * The test's identifier. It is a string and needs to stay one: the values are long enough that any language storing every number as a floating point value will round them, and a rounded identifier matches no test.
     *
     * @param string|null $testId
     *
     * @return self
     */
    public function setTestId(?string $testId): self
    {
        $this->initialized['testId'] = true;
        $this->testId = $testId;
        return $this;
    }
    /**
     * Subject line of the tested send, or null before the send goes out. With `tested_at`, this is what distinguishes a test that has run from one still waiting for its send.
     * 
     *
     * @return string|null
     */
    public function getSubject(): ?string
    {
        return $this->subject;
    }
    /**
     * Subject line of the tested send, or null before the send goes out. With `tested_at`, this is what distinguishes a test that has run from one still waiting for its send.
     *
     * @param string|null $subject
     *
     * @return self
     */
    public function setSubject(?string $subject): self
    {
        $this->initialized['subject'] = true;
        $this->subject = $subject;
        return $this;
    }
    /**
     * The time the test was detected, or a reporting day represented as midnight UTC when only the date is available. The timestamp does not identify its precision. Display midnight UTC as a UTC date without inferring a send time. Null while the test awaits a send.
     * 
     *
     * @return \DateTime|null
     */
    public function getTestedAt(): ?\DateTime
    {
        return $this->testedAt;
    }
    /**
     * The time the test was detected, or a reporting day represented as midnight UTC when only the date is available. The timestamp does not identify its precision. Display midnight UTC as a UTC date without inferring a send time. Null while the test awaits a send.
     *
     * @param \DateTime|null $testedAt
     *
     * @return self
     */
    public function setTestedAt(?\DateTime $testedAt): self
    {
        $this->initialized['testedAt'] = true;
        $this->testedAt = $testedAt;
        return $this;
    }
    /**
     * The seed pool the test used, or null on a test that predates the recording of it.
     * 
     *
     * @return string|null
     */
    public function getListType(): ?string
    {
        return $this->listType;
    }
    /**
     * The seed pool the test used, or null on a test that predates the recording of it.
     *
     * @param string|null $listType
     *
     * @return self
     */
    public function setListType(?string $listType): self
    {
        $this->initialized['listType'] = true;
        $this->listType = $listType;
        return $this;
    }
    /**
     * The engagement behaviour the seeds simulated, or null on a test that predates the recording of it.
     * 
     *
     * @return string|null
     */
    public function getEngagementProfile(): ?string
    {
        return $this->engagementProfile;
    }
    /**
     * The engagement behaviour the seeds simulated, or null on a test that predates the recording of it.
     *
     * @param string|null $engagementProfile
     *
     * @return self
     */
    public function setEngagementProfile(?string $engagementProfile): self
    {
        $this->initialized['engagementProfile'] = true;
        $this->engagementProfile = $engagementProfile;
        return $this;
    }
    /**
     * How many seed addresses the test used.
     *
     * @return int|null
     */
    public function getSeedCount(): ?int
    {
        return $this->seedCount;
    }
    /**
     * How many seed addresses the test used.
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
     * Share of the test's seed addresses that received the message in the inbox, as a percentage. Null until results arrive.
     * 
     *
     * @return float|null
     */
    public function getInboxRatePercent(): ?float
    {
        return $this->inboxRatePercent;
    }
    /**
     * Share of the test's seed addresses that received the message in the inbox, as a percentage. Null until results arrive.
     *
     * @param float|null $inboxRatePercent
     *
     * @return self
     */
    public function setInboxRatePercent(?float $inboxRatePercent): self
    {
        $this->initialized['inboxRatePercent'] = true;
        $this->inboxRatePercent = $inboxRatePercent;
        return $this;
    }
    /**
     * The per-provider grid for one seed test.
     *
     * @return EmailInboxInsightsSeedTestProviders|null
     */
    public function getProviders(): ?EmailInboxInsightsSeedTestProviders
    {
        return $this->providers;
    }
    /**
     * The per-provider grid for one seed test.
     *
     * @param EmailInboxInsightsSeedTestProviders|null $providers
     *
     * @return self
     */
    public function setProviders(?EmailInboxInsightsSeedTestProviders $providers): self
    {
        $this->initialized['providers'] = true;
        $this->providers = $providers;
        return $this;
    }
    /**
     * Authentication measured at seed mailboxes for this test. Historical tests from before registration can include multiple sends from a recurring campaign. This status applies only to authentication. Read inbox placement independently. When status is `ok`, a zero rate is measured and a null rate is unknown. Each check can evaluate a different number of messages. The test's `seed_count` does not give those counts. A result other than pass can include a missing verdict, so the remaining percentage does not establish an explicit failure rate.
     * 
     *
     * @return EmailInboxInsightsSeedTestAuth|null
     */
    public function getAuth(): ?EmailInboxInsightsSeedTestAuth
    {
        return $this->auth;
    }
    /**
     * Authentication measured at seed mailboxes for this test. Historical tests from before registration can include multiple sends from a recurring campaign. This status applies only to authentication. Read inbox placement independently. When status is `ok`, a zero rate is measured and a null rate is unknown. Each check can evaluate a different number of messages. The test's `seed_count` does not give those counts. A result other than pass can include a missing verdict, so the remaining percentage does not establish an explicit failure rate.
     *
     * @param EmailInboxInsightsSeedTestAuth|null $auth
     *
     * @return self
     */
    public function setAuth(?EmailInboxInsightsSeedTestAuth $auth): self
    {
        $this->initialized['auth'] = true;
        $this->auth = $auth;
        return $this;
    }
    /**
     * Engaged against dormant placement, per provider. The status is `not_applicable` for a test run with a single-cohort engagement profile, where there is no second group to compare: hide the comparison rather than showing a zero gap.
     * 
     *
     * @return EmailInboxInsightsSeedEngagementSplit|null
     */
    public function getEngagementSplit(): ?EmailInboxInsightsSeedEngagementSplit
    {
        return $this->engagementSplit;
    }
    /**
     * Engaged against dormant placement, per provider. The status is `not_applicable` for a test run with a single-cohort engagement profile, where there is no second group to compare: hide the comparison rather than showing a zero gap.
     *
     * @param EmailInboxInsightsSeedEngagementSplit|null $engagementSplit
     *
     * @return self
     */
    public function setEngagementSplit(?EmailInboxInsightsSeedEngagementSplit $engagementSplit): self
    {
        $this->initialized['engagementSplit'] = true;
        $this->engagementSplit = $engagementSplit;
        return $this;
    }
    /**
     * The sending domain the test was run for.
     *
     * @return string|null
     */
    public function getDomain(): ?string
    {
        return $this->domain;
    }
    /**
     * The sending domain the test was run for.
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
     * The regions the test placed seeds in, as the seed-test options name them. Null on a test that predates registration, whose regions were never recorded.
     * 
     *
     * @return list<string>|null
     */
    public function getRegions(): ?array
    {
        return $this->regions;
    }
    /**
     * The regions the test placed seeds in, as the seed-test options name them. Null on a test that predates registration, whose regions were never recorded.
     *
     * @param list<string>|null $regions
     *
     * @return self
     */
    public function setRegions(?array $regions): self
    {
        $this->initialized['regions'] = true;
        $this->regions = $regions;
        return $this;
    }
    /**
     * Present when the response was served from a short-lived copy rather than fetched for this request: when that copy was fetched.
     * 
     *
     * @return \DateTime|null
     */
    public function getCachedAt(): ?\DateTime
    {
        return $this->cachedAt;
    }
    /**
     * Present when the response was served from a short-lived copy rather than fetched for this request: when that copy was fetched.
     *
     * @param \DateTime|null $cachedAt
     *
     * @return self
     */
    public function setCachedAt(?\DateTime $cachedAt): self
    {
        $this->initialized['cachedAt'] = true;
        $this->cachedAt = $cachedAt;
        return $this;
    }
}
