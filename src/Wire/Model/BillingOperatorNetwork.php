<?php

namespace MessageBird\Wire\Model;

/**
 * The operator one mobile network is grouped under when the network rows of the SMS and MMS rate cards are shown by operator.
 */
class BillingOperatorNetwork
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
     * The mobile network, as its MCC and MNC digits, the same as on the SMS and MMS rate rows.
     *
     * @var string|null
     */
    protected $mccMnc;
    /**
     * The slug of the operator the network is grouped under.
     *
     * @var string|null
     */
    protected $operator;
    /**
     * The operator's display name. Every network of one operator carries the same name.
     *
     * @var string|null
     */
    protected $name;
    /**
     * The mobile network, as its MCC and MNC digits, the same as on the SMS and MMS rate rows.
     *
     * @return string|null
     */
    public function getMccMnc(): ?string
    {
        return $this->mccMnc;
    }
    /**
     * The mobile network, as its MCC and MNC digits, the same as on the SMS and MMS rate rows.
     *
     * @param string|null $mccMnc
     *
     * @return self
     */
    public function setMccMnc(?string $mccMnc): self
    {
        $this->initialized['mccMnc'] = true;
        $this->mccMnc = $mccMnc;
        return $this;
    }
    /**
     * The slug of the operator the network is grouped under.
     *
     * @return string|null
     */
    public function getOperator(): ?string
    {
        return $this->operator;
    }
    /**
     * The slug of the operator the network is grouped under.
     *
     * @param string|null $operator
     *
     * @return self
     */
    public function setOperator(?string $operator): self
    {
        $this->initialized['operator'] = true;
        $this->operator = $operator;
        return $this;
    }
    /**
     * The operator's display name. Every network of one operator carries the same name.
     *
     * @return string|null
     */
    public function getName(): ?string
    {
        return $this->name;
    }
    /**
     * The operator's display name. Every network of one operator carries the same name.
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
}
