<?php

namespace MessageBird\Wire\Model;

class Number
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
     * The name you gave this number in your workspace. Null when no name is set.
     *
     * @var string|null
     */
    protected $name;
    /**
     * Your own reference for this number in your workspace. Null when no reference is set.
     *
     * @var string|null
     */
    protected $reference;
    /**
     * Identifier of this allocated number. Pass it as `number_id` to read this number, or to cancel or release it when kind is dedicated.
     *
     * @var string|null
     */
    protected $id;
    /**
     * How this number is allocated. `dedicated` belongs to your workspace and is billed as a subscription. `shared` is provided through Bird-managed shared infrastructure and is not owned or billed as a workspace subscription.
     *
     * @var string|null
     */
    protected $kind;
    /**
     * Phone number in E.164 format.
     *
     * @var string|null
     */
    protected $number;
    /**
     * Country the number belongs to, as an ISO 3166-1 alpha-2 code. A `uifn` number belongs to no country and carries `XX`.
     *
     * @var string|null
     */
    protected $countryCode;
    /**
     * Physical type of this phone number. A `uifn` number receives voice calls only.
     *
     * @var string|null
     */
    protected $numberType;
    /**
     * Capabilities supported by this number.
     *
     * @var list<string>|null
     */
    protected $capabilities;
    /**
     * The allocation and ownership-approval status of this number.
     * 
     * - `active` means this number is allocated to your workspace and usable.
     * - `pending_ownership_registration` means this number is allocated to your workspace and billed,
     *   but outbound SMS and both inbound and outbound voice calls are blocked until ownership registration
     *   is approved and activation completes, or the ownership requirement is withdrawn.
     *   This ownership status does not gate inbound SMS or WhatsApp.
     *   Read `ownership.status` and `ownership.next` for the current decision and remaining work.
     * - `released` means this number is no longer allocated to your workspace.
     * 
     * An allocated number is not always enough to send from it: some destination
     * countries also require an approved registration for the sender.
     * 
     *
     * @var string|null
     */
    protected $status;
    /**
     * When this number was allocated to your workspace.
     *
     * @var \DateTime|null
     */
    protected $allocatedAt;
    /**
     * When a scheduled release of this number takes effect, at the end of its current billing period. The number stays allocated, with its current `status`, until then. `null` when no release is scheduled.
     *
     * @var \DateTime|null
     */
    protected $releasesAt;
    /**
     * When this number was released. `null` while it is still allocated to your workspace.
     *
     * @var \DateTime|null
     */
    protected $releasedAt;
    /**
     * Ownership paperwork and activation progress. `null` when no ownership requirements, recorded block, or recorded decision apply, or when requirements or progress cannot be read and no ownership block or decision has been recorded. A recorded block still returns an ownership object with `status: unknown` when progress cannot be read; retry the read. We manage the paperwork for shared short codes, so this field is always `null` for them. Other sending requirements can apply even when ownership registration is complete.
     * 
     *
     * @var NumberOwnership|null
     */
    protected $ownership;
    /**
     * What your organization pays for this number. `null` for a `shared` number, and, when the price was read, for a number with no live subscription. Otherwise its prices are `null` when no price applies. When the price could not be read, every dedicated number carries this object with `error` set, whether or not it has a live subscription.
     *
     * @var NumberPricing|null
     */
    protected $pricing;
    /**
     * The name you gave this number in your workspace. Null when no name is set.
     *
     * @return string|null
     */
    public function getName(): ?string
    {
        return $this->name;
    }
    /**
     * The name you gave this number in your workspace. Null when no name is set.
     *
     * @param string|null $name
     *
     * @return self
     */
    public function setName(?string $name): self
    {
        $this->initialized['name'] = true;
        $this->name = $name;
        return $this;
    }
    /**
     * Your own reference for this number in your workspace. Null when no reference is set.
     *
     * @return string|null
     */
    public function getReference(): ?string
    {
        return $this->reference;
    }
    /**
     * Your own reference for this number in your workspace. Null when no reference is set.
     *
     * @param string|null $reference
     *
     * @return self
     */
    public function setReference(?string $reference): self
    {
        $this->initialized['reference'] = true;
        $this->reference = $reference;
        return $this;
    }
    /**
     * Identifier of this allocated number. Pass it as `number_id` to read this number, or to cancel or release it when kind is dedicated.
     *
     * @return string|null
     */
    public function getId(): ?string
    {
        return $this->id;
    }
    /**
     * Identifier of this allocated number. Pass it as `number_id` to read this number, or to cancel or release it when kind is dedicated.
     *
     * @param string|null $id
     *
     * @return self
     */
    public function setId(?string $id): self
    {
        $this->initialized['id'] = true;
        $this->id = $id;
        return $this;
    }
    /**
     * How this number is allocated. `dedicated` belongs to your workspace and is billed as a subscription. `shared` is provided through Bird-managed shared infrastructure and is not owned or billed as a workspace subscription.
     *
     * @return string|null
     */
    public function getKind(): ?string
    {
        return $this->kind;
    }
    /**
     * How this number is allocated. `dedicated` belongs to your workspace and is billed as a subscription. `shared` is provided through Bird-managed shared infrastructure and is not owned or billed as a workspace subscription.
     *
     * @param string|null $kind
     *
     * @return self
     */
    public function setKind(?string $kind): self
    {
        $this->initialized['kind'] = true;
        $this->kind = $kind;
        return $this;
    }
    /**
     * Phone number in E.164 format.
     *
     * @return string|null
     */
    public function getNumber(): ?string
    {
        return $this->number;
    }
    /**
     * Phone number in E.164 format.
     *
     * @param string|null $number
     *
     * @return self
     */
    public function setNumber(?string $number): self
    {
        $this->initialized['number'] = true;
        $this->number = $number;
        return $this;
    }
    /**
     * Country the number belongs to, as an ISO 3166-1 alpha-2 code. A `uifn` number belongs to no country and carries `XX`.
     *
     * @return string|null
     */
    public function getCountryCode(): ?string
    {
        return $this->countryCode;
    }
    /**
     * Country the number belongs to, as an ISO 3166-1 alpha-2 code. A `uifn` number belongs to no country and carries `XX`.
     *
     * @param string|null $countryCode
     *
     * @return self
     */
    public function setCountryCode(?string $countryCode): self
    {
        $this->initialized['countryCode'] = true;
        $this->countryCode = $countryCode;
        return $this;
    }
    /**
     * Physical type of this phone number. A `uifn` number receives voice calls only.
     *
     * @return string|null
     */
    public function getNumberType(): ?string
    {
        return $this->numberType;
    }
    /**
     * Physical type of this phone number. A `uifn` number receives voice calls only.
     *
     * @param string|null $numberType
     *
     * @return self
     */
    public function setNumberType(?string $numberType): self
    {
        $this->initialized['numberType'] = true;
        $this->numberType = $numberType;
        return $this;
    }
    /**
     * Capabilities supported by this number.
     *
     * @return list<string>|null
     */
    public function getCapabilities(): ?array
    {
        return $this->capabilities;
    }
    /**
     * Capabilities supported by this number.
     *
     * @param list<string>|null $capabilities
     *
     * @return self
     */
    public function setCapabilities(?array $capabilities): self
    {
        $this->initialized['capabilities'] = true;
        $this->capabilities = $capabilities;
        return $this;
    }
    /**
     * The allocation and ownership-approval status of this number.
     * 
     * - `active` means this number is allocated to your workspace and usable.
     * - `pending_ownership_registration` means this number is allocated to your workspace and billed,
     *   but outbound SMS and both inbound and outbound voice calls are blocked until ownership registration
     *   is approved and activation completes, or the ownership requirement is withdrawn.
     *   This ownership status does not gate inbound SMS or WhatsApp.
     *   Read `ownership.status` and `ownership.next` for the current decision and remaining work.
     * - `released` means this number is no longer allocated to your workspace.
     * 
     * An allocated number is not always enough to send from it: some destination
     * countries also require an approved registration for the sender.
     * 
     *
     * @return string|null
     */
    public function getStatus(): ?string
    {
        return $this->status;
    }
    /**
    * The allocation and ownership-approval status of this number.
    
    - `active` means this number is allocated to your workspace and usable.
    - `pending_ownership_registration` means this number is allocated to your workspace and billed,
     but outbound SMS and both inbound and outbound voice calls are blocked until ownership registration
     is approved and activation completes, or the ownership requirement is withdrawn.
     This ownership status does not gate inbound SMS or WhatsApp.
     Read `ownership.status` and `ownership.next` for the current decision and remaining work.
    - `released` means this number is no longer allocated to your workspace.
    
    An allocated number is not always enough to send from it: some destination
    countries also require an approved registration for the sender.
    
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
     * When this number was allocated to your workspace.
     *
     * @return \DateTime|null
     */
    public function getAllocatedAt(): ?\DateTime
    {
        return $this->allocatedAt;
    }
    /**
     * When this number was allocated to your workspace.
     *
     * @param \DateTime|null $allocatedAt
     *
     * @return self
     */
    public function setAllocatedAt(?\DateTime $allocatedAt): self
    {
        $this->initialized['allocatedAt'] = true;
        $this->allocatedAt = $allocatedAt;
        return $this;
    }
    /**
     * When a scheduled release of this number takes effect, at the end of its current billing period. The number stays allocated, with its current `status`, until then. `null` when no release is scheduled.
     *
     * @return \DateTime|null
     */
    public function getReleasesAt(): ?\DateTime
    {
        return $this->releasesAt;
    }
    /**
     * When a scheduled release of this number takes effect, at the end of its current billing period. The number stays allocated, with its current `status`, until then. `null` when no release is scheduled.
     *
     * @param \DateTime|null $releasesAt
     *
     * @return self
     */
    public function setReleasesAt(?\DateTime $releasesAt): self
    {
        $this->initialized['releasesAt'] = true;
        $this->releasesAt = $releasesAt;
        return $this;
    }
    /**
     * When this number was released. `null` while it is still allocated to your workspace.
     *
     * @return \DateTime|null
     */
    public function getReleasedAt(): ?\DateTime
    {
        return $this->releasedAt;
    }
    /**
     * When this number was released. `null` while it is still allocated to your workspace.
     *
     * @param \DateTime|null $releasedAt
     *
     * @return self
     */
    public function setReleasedAt(?\DateTime $releasedAt): self
    {
        $this->initialized['releasedAt'] = true;
        $this->releasedAt = $releasedAt;
        return $this;
    }
    /**
     * Ownership paperwork and activation progress. `null` when no ownership requirements, recorded block, or recorded decision apply, or when requirements or progress cannot be read and no ownership block or decision has been recorded. A recorded block still returns an ownership object with `status: unknown` when progress cannot be read; retry the read. We manage the paperwork for shared short codes, so this field is always `null` for them. Other sending requirements can apply even when ownership registration is complete.
     * 
     *
     * @return NumberOwnership|null
     */
    public function getOwnership(): ?NumberOwnership
    {
        return $this->ownership;
    }
    /**
     * Ownership paperwork and activation progress. `null` when no ownership requirements, recorded block, or recorded decision apply, or when requirements or progress cannot be read and no ownership block or decision has been recorded. A recorded block still returns an ownership object with `status: unknown` when progress cannot be read; retry the read. We manage the paperwork for shared short codes, so this field is always `null` for them. Other sending requirements can apply even when ownership registration is complete.
     *
     * @param NumberOwnership|null $ownership
     *
     * @return self
     */
    public function setOwnership(?NumberOwnership $ownership): self
    {
        $this->initialized['ownership'] = true;
        $this->ownership = $ownership;
        return $this;
    }
    /**
     * What your organization pays for this number. `null` for a `shared` number, and, when the price was read, for a number with no live subscription. Otherwise its prices are `null` when no price applies. When the price could not be read, every dedicated number carries this object with `error` set, whether or not it has a live subscription.
     *
     * @return NumberPricing|null
     */
    public function getPricing(): ?NumberPricing
    {
        return $this->pricing;
    }
    /**
     * What your organization pays for this number. `null` for a `shared` number, and, when the price was read, for a number with no live subscription. Otherwise its prices are `null` when no price applies. When the price could not be read, every dedicated number carries this object with `error` set, whether or not it has a live subscription.
     *
     * @param NumberPricing|null $pricing
     *
     * @return self
     */
    public function setPricing(?NumberPricing $pricing): self
    {
        $this->initialized['pricing'] = true;
        $this->pricing = $pricing;
        return $this;
    }
}
