<?php

namespace MessageBird\Wire\Model;

/**
 * Contact details the customer confirmed on the Apple Pay sheet. Holds only the fields the payment asked for that Apple returned.
 */
class AMBPaymentShippingContact extends \ArrayObject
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
     * @var string|null
     */
    protected $givenName;
    /**
     * @var string|null
     */
    protected $familyName;
    /**
     * @var string|null
     */
    protected $phoneticGivenName;
    /**
     * @var string|null
     */
    protected $phoneticFamilyName;
    /**
     * @var string|null
     */
    protected $email;
    /**
     * @var string|null
     */
    protected $phoneNumber;
    /**
     * @var AMBPaymentAddress|null
     */
    protected $address;
    /**
     * @return string|null
     */
    public function getGivenName(): ?string
    {
        return $this->givenName;
    }
    /**
     * @param string|null $givenName
     *
     * @return self
     */
    public function setGivenName(?string $givenName): self
    {
        $this->initialized['givenName'] = true;
        $this->givenName = $givenName;
        return $this;
    }
    /**
     * @return string|null
     */
    public function getFamilyName(): ?string
    {
        return $this->familyName;
    }
    /**
     * @param string|null $familyName
     *
     * @return self
     */
    public function setFamilyName(?string $familyName): self
    {
        $this->initialized['familyName'] = true;
        $this->familyName = $familyName;
        return $this;
    }
    /**
     * @return string|null
     */
    public function getPhoneticGivenName(): ?string
    {
        return $this->phoneticGivenName;
    }
    /**
     * @param string|null $phoneticGivenName
     *
     * @return self
     */
    public function setPhoneticGivenName(?string $phoneticGivenName): self
    {
        $this->initialized['phoneticGivenName'] = true;
        $this->phoneticGivenName = $phoneticGivenName;
        return $this;
    }
    /**
     * @return string|null
     */
    public function getPhoneticFamilyName(): ?string
    {
        return $this->phoneticFamilyName;
    }
    /**
     * @param string|null $phoneticFamilyName
     *
     * @return self
     */
    public function setPhoneticFamilyName(?string $phoneticFamilyName): self
    {
        $this->initialized['phoneticFamilyName'] = true;
        $this->phoneticFamilyName = $phoneticFamilyName;
        return $this;
    }
    /**
     * @return string|null
     */
    public function getEmail(): ?string
    {
        return $this->email;
    }
    /**
     * @param string|null $email
     *
     * @return self
     */
    public function setEmail(?string $email): self
    {
        $this->initialized['email'] = true;
        $this->email = $email;
        return $this;
    }
    /**
     * @return string|null
     */
    public function getPhoneNumber(): ?string
    {
        return $this->phoneNumber;
    }
    /**
     * @param string|null $phoneNumber
     *
     * @return self
     */
    public function setPhoneNumber(?string $phoneNumber): self
    {
        $this->initialized['phoneNumber'] = true;
        $this->phoneNumber = $phoneNumber;
        return $this;
    }
    /**
     * @return AMBPaymentAddress|null
     */
    public function getAddress(): ?AMBPaymentAddress
    {
        return $this->address;
    }
    /**
     * @param AMBPaymentAddress|null $address
     *
     * @return self
     */
    public function setAddress(?AMBPaymentAddress $address): self
    {
        $this->initialized['address'] = true;
        $this->address = $address;
        return $this;
    }
}
