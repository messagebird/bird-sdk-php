<?php

namespace MessageBird\Wire\Model;

/**
 * What your organization pays for one unit of an Apple Messages for Business fee.
 */
class BillingAMBRate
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
     * What an Apple Messages for Business rate is for:
     * - `monthly_active_contact`: One contact of one business in one workspace, charged at your first message to it in a calendar month, counted in UTC. The same person messaged by two businesses is two contacts.
     * - `invitation`: One invitation, charged once before it is sent. The fee stays when the send then fails.
     *
     * @var string|null
     */
    protected $item;
    /**
     * What one `rate` pays for.
     *
     * @var string|null
     */
    protected $unit;
    /**
     * The price of one unit on a rate card, net of tax, in `currency_code`. Every amount is a decimal string. Where the rate is made of our own fee and a third-party fee we pass on, the two are stated as well, under the names they have in `cost` on a message; a fee that does not apply is left out.
     * 
     *
     * @var BillingRate|null
     */
    protected $rate;
    /**
     * What an Apple Messages for Business rate is for:
     * - `monthly_active_contact`: One contact of one business in one workspace, charged at your first message to it in a calendar month, counted in UTC. The same person messaged by two businesses is two contacts.
     * - `invitation`: One invitation, charged once before it is sent. The fee stays when the send then fails.
     *
     * @return string|null
     */
    public function getItem(): ?string
    {
        return $this->item;
    }
    /**
    * What an Apple Messages for Business rate is for:
    - `monthly_active_contact`: One contact of one business in one workspace, charged at your first message to it in a calendar month, counted in UTC. The same person messaged by two businesses is two contacts.
    - `invitation`: One invitation, charged once before it is sent. The fee stays when the send then fails.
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
     * What one `rate` pays for.
     *
     * @return string|null
     */
    public function getUnit(): ?string
    {
        return $this->unit;
    }
    /**
     * What one `rate` pays for.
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
     * The price of one unit on a rate card, net of tax, in `currency_code`. Every amount is a decimal string. Where the rate is made of our own fee and a third-party fee we pass on, the two are stated as well, under the names they have in `cost` on a message; a fee that does not apply is left out.
     * 
     *
     * @return BillingRate|null
     */
    public function getRate(): ?BillingRate
    {
        return $this->rate;
    }
    /**
     * The price of one unit on a rate card, net of tax, in `currency_code`. Every amount is a decimal string. Where the rate is made of our own fee and a third-party fee we pass on, the two are stated as well, under the names they have in `cost` on a message; a fee that does not apply is left out.
     *
     * @param BillingRate|null $rate
     *
     * @return self
     */
    public function setRate(?BillingRate $rate): self
    {
        $this->initialized['rate'] = true;
        $this->rate = $rate;
        return $this;
    }
}
