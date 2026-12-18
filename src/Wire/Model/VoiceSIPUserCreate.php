<?php

namespace MessageBird\Wire\Model;

class VoiceSIPUserCreate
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
     * Your own reference for this user, used as the user part of its SIP address: 1 to 64 lowercase letters, digits, dots, hyphens or underscores, starting with a letter or digit. It cannot be an emergency number, such as `112`, because a call to it would reach the emergency number instead. It cannot have the form of a Bird ID, a prefix, `_` and a 26-character suffix such as a `vsu_` ID, which is reserved for Bird's own IDs. It is unique in the workspace and cannot be changed later.
     * 
     *
     * @var string|null
     */
    protected $externalId;
    /**
     * The name shown for this user. Leading and trailing whitespace is removed; a blank name is stored as absent. A device's REGISTER that adds or refreshes its registration with a non-empty `From` display name replaces it.
     * 
     *
     * @var string|null
     */
    protected $displayName;
    /**
     * Values your trunk's routing rules read as `caller.data.<key>` for calls this SIP user makes.
     * 
     * Up to 20 keys of 1 to 32 lowercase letters, digits and underscores, starting
     * with a letter. Each value is a string, a number or a boolean. A string is 1 to
     * 64 SIP user characters: letters, digits and `-_.!~*'()&=+$,;?/%#`. A number
     * lies between -(2^53-1) and 2^53-1.
     * 
     *
     * @var array<string, mixed>|null
     */
    protected $routingData;
    /**
     * Your own reference for this user, used as the user part of its SIP address: 1 to 64 lowercase letters, digits, dots, hyphens or underscores, starting with a letter or digit. It cannot be an emergency number, such as `112`, because a call to it would reach the emergency number instead. It cannot have the form of a Bird ID, a prefix, `_` and a 26-character suffix such as a `vsu_` ID, which is reserved for Bird's own IDs. It is unique in the workspace and cannot be changed later.
     * 
     *
     * @return string|null
     */
    public function getExternalId(): ?string
    {
        return $this->externalId;
    }
    /**
     * Your own reference for this user, used as the user part of its SIP address: 1 to 64 lowercase letters, digits, dots, hyphens or underscores, starting with a letter or digit. It cannot be an emergency number, such as `112`, because a call to it would reach the emergency number instead. It cannot have the form of a Bird ID, a prefix, `_` and a 26-character suffix such as a `vsu_` ID, which is reserved for Bird's own IDs. It is unique in the workspace and cannot be changed later.
     *
     * @param string|null $externalId
     *
     * @return self
     */
    public function setExternalId(?string $externalId): self
    {
        $this->initialized['externalId'] = true;
        $this->externalId = $externalId;
        return $this;
    }
    /**
     * The name shown for this user. Leading and trailing whitespace is removed; a blank name is stored as absent. A device's REGISTER that adds or refreshes its registration with a non-empty `From` display name replaces it.
     * 
     *
     * @return string|null
     */
    public function getDisplayName(): ?string
    {
        return $this->displayName;
    }
    /**
     * The name shown for this user. Leading and trailing whitespace is removed; a blank name is stored as absent. A device's REGISTER that adds or refreshes its registration with a non-empty `From` display name replaces it.
     *
     * @param string|null $displayName
     *
     * @return self
     */
    public function setDisplayName(?string $displayName): self
    {
        $this->initialized['displayName'] = true;
        $this->displayName = $displayName;
        return $this;
    }
    /**
     * Values your trunk's routing rules read as `caller.data.<key>` for calls this SIP user makes.
     * 
     * Up to 20 keys of 1 to 32 lowercase letters, digits and underscores, starting
     * with a letter. Each value is a string, a number or a boolean. A string is 1 to
     * 64 SIP user characters: letters, digits and `-_.!~*'()&=+$,;?/%#`. A number
     * lies between -(2^53-1) and 2^53-1.
     * 
     *
     * @return array<string, mixed>|null
     */
    public function getRoutingData(): ?iterable
    {
        return $this->routingData;
    }
    /**
    * Values your trunk's routing rules read as `caller.data.<key>` for calls this SIP user makes.
    
    Up to 20 keys of 1 to 32 lowercase letters, digits and underscores, starting
    with a letter. Each value is a string, a number or a boolean. A string is 1 to
    64 SIP user characters: letters, digits and `-_.!~*'()&=+$,;?/%#`. A number
    lies between -(2^53-1) and 2^53-1.
    
    *
    * @param array<string, mixed>|null $routingData
    *
    * @return self
    */
    public function setRoutingData(?iterable $routingData): self
    {
        $this->initialized['routingData'] = true;
        $this->routingData = $routingData;
        return $this;
    }
}
