<?php

namespace MessageBird\Wire\Model;

class EmailCompetitiveExploreEstimateRequest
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
     * A charged Explore read: `measure` reads a domain's figures (`email.competitive.explore.domains.measures.get`), `domain_campaigns` one page of a domain's campaigns (`email.competitive.explore.domains.campaigns.list`), `campaign` opens one campaign (`email.competitive.explore.campaigns.get`), `campaign_search` and `body_search` read one page of a campaign search (`email.competitive.explore.campaigns.search`) without and with `body`, `ip` one IPv4 address (`email.competitive.explore.ips.get`), `ip_range_total` a range's total volume (`email.competitive.explore.ip_ranges.total.get`), `ip_range_scan` a range address by address (`email.competitive.explore.ip_ranges.ips.list`), `overlap` compares a domain's audience with named domains (`email.competitive.explore.domains.overlap.get`), `competing_audiences` lists the domains whose audiences overlap most with a domain's (`email.competitive.explore.domains.competing_audiences.get`), and `domain_research` researches multiple domains (`email.competitive.explore.research`).
     * 
     *
     * @var string|null
     */
    protected $operation;
    /**
     * A sending domain to research, such as `e.jcrew.com`. Case and a trailing dot are ignored. The day limit counts its registrable domain (`jcrew.com`), so every subdomain of one registrable domain shares its days.
     * 
     *
     * @var string|null
     */
    protected $domain;
    /**
     * The figures `measure` would read. Required for `measure`.
     *
     * @var list<string>|null
     */
    protected $metrics;
    /**
     * A public IPv4 address in dotted decimal, such as `13.110.210.245`. IPv6 is not supported. Private, loopback, link-local, shared (CGNAT), multicast, documentation, benchmarking and other reserved addresses are refused, because the panel never sees mail from them.
     * 
     *
     * @var string|null
     */
    protected $ip;
    /**
     * A public IPv4 address in dotted decimal, such as `13.110.210.245`. IPv6 is not supported. Private, loopback, link-local, shared (CGNAT), multicast, documentation, benchmarking and other reserved addresses are refused, because the panel never sees mail from them.
     * 
     *
     * @var string|null
     */
    protected $startIp;
    /**
     * The last octet of the range's final address. Required for `ip_range_total` and `ip_range_scan`.
     * 
     *
     * @var int|null
     */
    protected $lastBlock;
    /**
     * First UTC day of the window, inclusive, in YYYY-MM-DD. Defaults to 30 days before `to`. It must be on or before `to` and no earlier than the plan's Explore history reaches back from today (`E24013`, with the limit in the error's details).
     * 
     *
     * @var \DateTime|null
     */
    protected $from;
    /**
     * Last UTC day of the window, inclusive, in YYYY-MM-DD. Defaults to today, and can be at most today.
     * 
     *
     * @var \DateTime|null
     */
    protected $to;
    /**
     * Identifier of a campaign in the panel, from an Explore campaign list. It is a string for the same reason a brand id is: the values are wide enough that a client storing every number as a floating point value would round them.
     * 
     *
     * @var string|null
     */
    protected $campaignId;
    /**
     * Words to search campaigns for, matched without regard to case. Leading and trailing spaces are ignored.
     * 
     *
     * @var string|null
     */
    protected $subject;
    /**
     * Words to search campaigns for, matched without regard to case. Leading and trailing spaces are ignored.
     * 
     *
     * @var string|null
     */
    protected $body;
    /**
     * Identifier of the brand in the panel's catalog, used to add it to the watchlist. It is a string for the same reason a campaign id is: the values are wide enough that a client storing every number as a floating point value would round them, and a rounded identifier matches no brand at all.
     * 
     *
     * @var string|null
     */
    protected $brandId;
    /**
     * A sending domain to research, such as `e.jcrew.com`. Case and a trailing dot are ignored. The day limit counts its registrable domain (`jcrew.com`), so every subdomain of one registrable domain shares its days.
     * 
     *
     * @var string|null
     */
    protected $sendingDomain;
    /**
     * A sender's from address, such as `news@e.jcrew.com`. Case in its domain part is ignored. The day limit counts the registrable domain of its domain part (`jcrew.com`).
     * 
     *
     * @var string|null
     */
    protected $fromAddress;
    /**
     * Identifier of an industry in the panel's catalog. It is a string for the same reason a brand id is: the values are wide enough that a client storing every number as a floating point value would round them.
     * 
     *
     * @var string|null
     */
    protected $industryId;
    /**
     * Identifier of an email service provider in the panel's catalog. It is a string for the same reason a brand id is: the values are wide enough that a client storing every number as a floating point value would round them.
     * 
     *
     * @var string|null
     */
    protected $espId;
    /**
     * Whether a search would keep commercial email only.
     *
     * @var bool|null
     */
    protected $onlyCommercial = false;
    /**
     * The domains `overlap` would compare `domain` with. Required for `overlap`.
     *
     * @var list<string>|null
     */
    protected $with;
    /**
     * The domains `domain_research` would research. Required for `domain_research`.
     *
     * @var list<string>|null
     */
    protected $domains;
    /**
     * A charged Explore read: `measure` reads a domain's figures (`email.competitive.explore.domains.measures.get`), `domain_campaigns` one page of a domain's campaigns (`email.competitive.explore.domains.campaigns.list`), `campaign` opens one campaign (`email.competitive.explore.campaigns.get`), `campaign_search` and `body_search` read one page of a campaign search (`email.competitive.explore.campaigns.search`) without and with `body`, `ip` one IPv4 address (`email.competitive.explore.ips.get`), `ip_range_total` a range's total volume (`email.competitive.explore.ip_ranges.total.get`), `ip_range_scan` a range address by address (`email.competitive.explore.ip_ranges.ips.list`), `overlap` compares a domain's audience with named domains (`email.competitive.explore.domains.overlap.get`), `competing_audiences` lists the domains whose audiences overlap most with a domain's (`email.competitive.explore.domains.competing_audiences.get`), and `domain_research` researches multiple domains (`email.competitive.explore.research`).
     * 
     *
     * @return string|null
     */
    public function getOperation(): ?string
    {
        return $this->operation;
    }
    /**
     * A charged Explore read: `measure` reads a domain's figures (`email.competitive.explore.domains.measures.get`), `domain_campaigns` one page of a domain's campaigns (`email.competitive.explore.domains.campaigns.list`), `campaign` opens one campaign (`email.competitive.explore.campaigns.get`), `campaign_search` and `body_search` read one page of a campaign search (`email.competitive.explore.campaigns.search`) without and with `body`, `ip` one IPv4 address (`email.competitive.explore.ips.get`), `ip_range_total` a range's total volume (`email.competitive.explore.ip_ranges.total.get`), `ip_range_scan` a range address by address (`email.competitive.explore.ip_ranges.ips.list`), `overlap` compares a domain's audience with named domains (`email.competitive.explore.domains.overlap.get`), `competing_audiences` lists the domains whose audiences overlap most with a domain's (`email.competitive.explore.domains.competing_audiences.get`), and `domain_research` researches multiple domains (`email.competitive.explore.research`).
     *
     * @param string|null $operation
     *
     * @return self
     */
    public function setOperation(?string $operation): self
    {
        $this->initialized['operation'] = true;
        $this->operation = $operation;
        return $this;
    }
    /**
     * A sending domain to research, such as `e.jcrew.com`. Case and a trailing dot are ignored. The day limit counts its registrable domain (`jcrew.com`), so every subdomain of one registrable domain shares its days.
     * 
     *
     * @return string|null
     */
    public function getDomain(): ?string
    {
        return $this->domain;
    }
    /**
     * A sending domain to research, such as `e.jcrew.com`. Case and a trailing dot are ignored. The day limit counts its registrable domain (`jcrew.com`), so every subdomain of one registrable domain shares its days.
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
     * The figures `measure` would read. Required for `measure`.
     *
     * @return list<string>|null
     */
    public function getMetrics(): ?array
    {
        return $this->metrics;
    }
    /**
     * The figures `measure` would read. Required for `measure`.
     *
     * @param list<string>|null $metrics
     *
     * @return self
     */
    public function setMetrics(?array $metrics): self
    {
        $this->initialized['metrics'] = true;
        $this->metrics = $metrics;
        return $this;
    }
    /**
     * A public IPv4 address in dotted decimal, such as `13.110.210.245`. IPv6 is not supported. Private, loopback, link-local, shared (CGNAT), multicast, documentation, benchmarking and other reserved addresses are refused, because the panel never sees mail from them.
     * 
     *
     * @return string|null
     */
    public function getIp(): ?string
    {
        return $this->ip;
    }
    /**
     * A public IPv4 address in dotted decimal, such as `13.110.210.245`. IPv6 is not supported. Private, loopback, link-local, shared (CGNAT), multicast, documentation, benchmarking and other reserved addresses are refused, because the panel never sees mail from them.
     *
     * @param string|null $ip
     *
     * @return self
     */
    public function setIp(?string $ip): self
    {
        $this->initialized['ip'] = true;
        $this->ip = $ip;
        return $this;
    }
    /**
     * A public IPv4 address in dotted decimal, such as `13.110.210.245`. IPv6 is not supported. Private, loopback, link-local, shared (CGNAT), multicast, documentation, benchmarking and other reserved addresses are refused, because the panel never sees mail from them.
     * 
     *
     * @return string|null
     */
    public function getStartIp(): ?string
    {
        return $this->startIp;
    }
    /**
     * A public IPv4 address in dotted decimal, such as `13.110.210.245`. IPv6 is not supported. Private, loopback, link-local, shared (CGNAT), multicast, documentation, benchmarking and other reserved addresses are refused, because the panel never sees mail from them.
     *
     * @param string|null $startIp
     *
     * @return self
     */
    public function setStartIp(?string $startIp): self
    {
        $this->initialized['startIp'] = true;
        $this->startIp = $startIp;
        return $this;
    }
    /**
     * The last octet of the range's final address. Required for `ip_range_total` and `ip_range_scan`.
     * 
     *
     * @return int|null
     */
    public function getLastBlock(): ?int
    {
        return $this->lastBlock;
    }
    /**
     * The last octet of the range's final address. Required for `ip_range_total` and `ip_range_scan`.
     *
     * @param int|null $lastBlock
     *
     * @return self
     */
    public function setLastBlock(?int $lastBlock): self
    {
        $this->initialized['lastBlock'] = true;
        $this->lastBlock = $lastBlock;
        return $this;
    }
    /**
     * First UTC day of the window, inclusive, in YYYY-MM-DD. Defaults to 30 days before `to`. It must be on or before `to` and no earlier than the plan's Explore history reaches back from today (`E24013`, with the limit in the error's details).
     * 
     *
     * @return \DateTime|null
     */
    public function getFrom(): ?\DateTime
    {
        return $this->from;
    }
    /**
     * First UTC day of the window, inclusive, in YYYY-MM-DD. Defaults to 30 days before `to`. It must be on or before `to` and no earlier than the plan's Explore history reaches back from today (`E24013`, with the limit in the error's details).
     *
     * @param \DateTime|null $from
     *
     * @return self
     */
    public function setFrom(?\DateTime $from): self
    {
        $this->initialized['from'] = true;
        $this->from = $from;
        return $this;
    }
    /**
     * Last UTC day of the window, inclusive, in YYYY-MM-DD. Defaults to today, and can be at most today.
     * 
     *
     * @return \DateTime|null
     */
    public function getTo(): ?\DateTime
    {
        return $this->to;
    }
    /**
     * Last UTC day of the window, inclusive, in YYYY-MM-DD. Defaults to today, and can be at most today.
     *
     * @param \DateTime|null $to
     *
     * @return self
     */
    public function setTo(?\DateTime $to): self
    {
        $this->initialized['to'] = true;
        $this->to = $to;
        return $this;
    }
    /**
     * Identifier of a campaign in the panel, from an Explore campaign list. It is a string for the same reason a brand id is: the values are wide enough that a client storing every number as a floating point value would round them.
     * 
     *
     * @return string|null
     */
    public function getCampaignId(): ?string
    {
        return $this->campaignId;
    }
    /**
     * Identifier of a campaign in the panel, from an Explore campaign list. It is a string for the same reason a brand id is: the values are wide enough that a client storing every number as a floating point value would round them.
     *
     * @param string|null $campaignId
     *
     * @return self
     */
    public function setCampaignId(?string $campaignId): self
    {
        $this->initialized['campaignId'] = true;
        $this->campaignId = $campaignId;
        return $this;
    }
    /**
     * Words to search campaigns for, matched without regard to case. Leading and trailing spaces are ignored.
     * 
     *
     * @return string|null
     */
    public function getSubject(): ?string
    {
        return $this->subject;
    }
    /**
     * Words to search campaigns for, matched without regard to case. Leading and trailing spaces are ignored.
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
     * Words to search campaigns for, matched without regard to case. Leading and trailing spaces are ignored.
     * 
     *
     * @return string|null
     */
    public function getBody(): ?string
    {
        return $this->body;
    }
    /**
     * Words to search campaigns for, matched without regard to case. Leading and trailing spaces are ignored.
     *
     * @param string|null $body
     *
     * @return self
     */
    public function setBody(?string $body): self
    {
        $this->initialized['body'] = true;
        $this->body = $body;
        return $this;
    }
    /**
     * Identifier of the brand in the panel's catalog, used to add it to the watchlist. It is a string for the same reason a campaign id is: the values are wide enough that a client storing every number as a floating point value would round them, and a rounded identifier matches no brand at all.
     * 
     *
     * @return string|null
     */
    public function getBrandId(): ?string
    {
        return $this->brandId;
    }
    /**
     * Identifier of the brand in the panel's catalog, used to add it to the watchlist. It is a string for the same reason a campaign id is: the values are wide enough that a client storing every number as a floating point value would round them, and a rounded identifier matches no brand at all.
     *
     * @param string|null $brandId
     *
     * @return self
     */
    public function setBrandId(?string $brandId): self
    {
        $this->initialized['brandId'] = true;
        $this->brandId = $brandId;
        return $this;
    }
    /**
     * A sending domain to research, such as `e.jcrew.com`. Case and a trailing dot are ignored. The day limit counts its registrable domain (`jcrew.com`), so every subdomain of one registrable domain shares its days.
     * 
     *
     * @return string|null
     */
    public function getSendingDomain(): ?string
    {
        return $this->sendingDomain;
    }
    /**
     * A sending domain to research, such as `e.jcrew.com`. Case and a trailing dot are ignored. The day limit counts its registrable domain (`jcrew.com`), so every subdomain of one registrable domain shares its days.
     *
     * @param string|null $sendingDomain
     *
     * @return self
     */
    public function setSendingDomain(?string $sendingDomain): self
    {
        $this->initialized['sendingDomain'] = true;
        $this->sendingDomain = $sendingDomain;
        return $this;
    }
    /**
     * A sender's from address, such as `news@e.jcrew.com`. Case in its domain part is ignored. The day limit counts the registrable domain of its domain part (`jcrew.com`).
     * 
     *
     * @return string|null
     */
    public function getFromAddress(): ?string
    {
        return $this->fromAddress;
    }
    /**
     * A sender's from address, such as `news@e.jcrew.com`. Case in its domain part is ignored. The day limit counts the registrable domain of its domain part (`jcrew.com`).
     *
     * @param string|null $fromAddress
     *
     * @return self
     */
    public function setFromAddress(?string $fromAddress): self
    {
        $this->initialized['fromAddress'] = true;
        $this->fromAddress = $fromAddress;
        return $this;
    }
    /**
     * Identifier of an industry in the panel's catalog. It is a string for the same reason a brand id is: the values are wide enough that a client storing every number as a floating point value would round them.
     * 
     *
     * @return string|null
     */
    public function getIndustryId(): ?string
    {
        return $this->industryId;
    }
    /**
     * Identifier of an industry in the panel's catalog. It is a string for the same reason a brand id is: the values are wide enough that a client storing every number as a floating point value would round them.
     *
     * @param string|null $industryId
     *
     * @return self
     */
    public function setIndustryId(?string $industryId): self
    {
        $this->initialized['industryId'] = true;
        $this->industryId = $industryId;
        return $this;
    }
    /**
     * Identifier of an email service provider in the panel's catalog. It is a string for the same reason a brand id is: the values are wide enough that a client storing every number as a floating point value would round them.
     * 
     *
     * @return string|null
     */
    public function getEspId(): ?string
    {
        return $this->espId;
    }
    /**
     * Identifier of an email service provider in the panel's catalog. It is a string for the same reason a brand id is: the values are wide enough that a client storing every number as a floating point value would round them.
     *
     * @param string|null $espId
     *
     * @return self
     */
    public function setEspId(?string $espId): self
    {
        $this->initialized['espId'] = true;
        $this->espId = $espId;
        return $this;
    }
    /**
     * Whether a search would keep commercial email only.
     *
     * @return bool|null
     */
    public function getOnlyCommercial(): ?bool
    {
        return $this->onlyCommercial;
    }
    /**
     * Whether a search would keep commercial email only.
     *
     * @param bool|null $onlyCommercial
     *
     * @return self
     */
    public function setOnlyCommercial(?bool $onlyCommercial): self
    {
        $this->initialized['onlyCommercial'] = true;
        $this->onlyCommercial = $onlyCommercial;
        return $this;
    }
    /**
     * The domains `overlap` would compare `domain` with. Required for `overlap`.
     *
     * @return list<string>|null
     */
    public function getWith(): ?array
    {
        return $this->with;
    }
    /**
     * The domains `overlap` would compare `domain` with. Required for `overlap`.
     *
     * @param list<string>|null $with
     *
     * @return self
     */
    public function setWith(?array $with): self
    {
        $this->initialized['with'] = true;
        $this->with = $with;
        return $this;
    }
    /**
     * The domains `domain_research` would research. Required for `domain_research`.
     *
     * @return list<string>|null
     */
    public function getDomains(): ?array
    {
        return $this->domains;
    }
    /**
     * The domains `domain_research` would research. Required for `domain_research`.
     *
     * @param list<string>|null $domains
     *
     * @return self
     */
    public function setDomains(?array $domains): self
    {
        $this->initialized['domains'] = true;
        $this->domains = $domains;
        return $this;
    }
}
