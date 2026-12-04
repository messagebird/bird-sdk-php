<?php

namespace MessageBird\Wire\Model;

/**
 * What your organization pays for one US 10DLC registration fee. Carrier fees on messages and the fees of other sender registrations are not on this card.
 */
class BillingSMS10DLCRate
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
     * What a US 10DLC registration rate is for:
     * - `brand_registration`: Registering a brand, charged once for each registration submitted. Priced by the brand's `entity_type`.
     * - `campaign`: Keeping a campaign registered, charged per `recurring_period` from the campaign's registration. Priced by the campaign's `use_case`.
     * - `campaign_vetting`: The review of a campaign, charged once for each submission of the campaign.
     *
     * @var string|null
     */
    protected $item;
    /**
     * The brand entity type a `brand_registration` rate applies to. `null` on other items. A sole proprietor is not listed, because a sole proprietor brand cannot be registered yet.
     * 
     *
     * @var string|null
     */
    protected $entityType;
    /**
     * The campaign use case a `campaign` rate applies to. `null` on other items.
     *
     * @var string|null
     */
    protected $useCase;
    /**
     * What one fee pays for.
     *
     * @var string|null
     */
    protected $unit;
    /**
     * The fee of one `unit`, net of tax, in your organization's billing currency, after your agreed prices are applied, in the shape the SMS sender rates use. A `brand_registration` or `campaign_vetting` fee is the `setup_price` and a `campaign` fee the `recurring_price`; the other price is `null`.
     * 
     *
     * @var BillingSMS10DLCRatePricing|null
     */
    protected $pricing;
    /**
     * What a US 10DLC registration rate is for:
     * - `brand_registration`: Registering a brand, charged once for each registration submitted. Priced by the brand's `entity_type`.
     * - `campaign`: Keeping a campaign registered, charged per `recurring_period` from the campaign's registration. Priced by the campaign's `use_case`.
     * - `campaign_vetting`: The review of a campaign, charged once for each submission of the campaign.
     *
     * @return string|null
     */
    public function getItem(): ?string
    {
        return $this->item;
    }
    /**
    * What a US 10DLC registration rate is for:
    - `brand_registration`: Registering a brand, charged once for each registration submitted. Priced by the brand's `entity_type`.
    - `campaign`: Keeping a campaign registered, charged per `recurring_period` from the campaign's registration. Priced by the campaign's `use_case`.
    - `campaign_vetting`: The review of a campaign, charged once for each submission of the campaign.
    *
    * @param string|null $item
    *
    * @return self
    */
    public function setItem(?string $item): self
    {
        $this->initialized['item'] = true;
        $this->item = $item;
        return $this;
    }
    /**
     * The brand entity type a `brand_registration` rate applies to. `null` on other items. A sole proprietor is not listed, because a sole proprietor brand cannot be registered yet.
     * 
     *
     * @return string|null
     */
    public function getEntityType(): ?string
    {
        return $this->entityType;
    }
    /**
     * The brand entity type a `brand_registration` rate applies to. `null` on other items. A sole proprietor is not listed, because a sole proprietor brand cannot be registered yet.
     *
     * @param string|null $entityType
     *
     * @return self
     */
    public function setEntityType(?string $entityType): self
    {
        $this->initialized['entityType'] = true;
        $this->entityType = $entityType;
        return $this;
    }
    /**
     * The campaign use case a `campaign` rate applies to. `null` on other items.
     *
     * @return string|null
     */
    public function getUseCase(): ?string
    {
        return $this->useCase;
    }
    /**
     * The campaign use case a `campaign` rate applies to. `null` on other items.
     *
     * @param string|null $useCase
     *
     * @return self
     */
    public function setUseCase(?string $useCase): self
    {
        $this->initialized['useCase'] = true;
        $this->useCase = $useCase;
        return $this;
    }
    /**
     * What one fee pays for.
     *
     * @return string|null
     */
    public function getUnit(): ?string
    {
        return $this->unit;
    }
    /**
     * What one fee pays for.
     *
     * @param string|null $unit
     *
     * @return self
     */
    public function setUnit(?string $unit): self
    {
        $this->initialized['unit'] = true;
        $this->unit = $unit;
        return $this;
    }
    /**
     * The fee of one `unit`, net of tax, in your organization's billing currency, after your agreed prices are applied, in the shape the SMS sender rates use. A `brand_registration` or `campaign_vetting` fee is the `setup_price` and a `campaign` fee the `recurring_price`; the other price is `null`.
     * 
     *
     * @return BillingSMS10DLCRatePricing|null
     */
    public function getPricing(): ?BillingSMS10DLCRatePricing
    {
        return $this->pricing;
    }
    /**
     * The fee of one `unit`, net of tax, in your organization's billing currency, after your agreed prices are applied, in the shape the SMS sender rates use. A `brand_registration` or `campaign_vetting` fee is the `setup_price` and a `campaign` fee the `recurring_price`; the other price is `null`.
     *
     * @param BillingSMS10DLCRatePricing|null $pricing
     *
     * @return self
     */
    public function setPricing(?BillingSMS10DLCRatePricing $pricing): self
    {
        $this->initialized['pricing'] = true;
        $this->pricing = $pricing;
        return $this;
    }
}
