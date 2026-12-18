<?php

namespace MessageBird\Wire\Model;

/**
 * Values your trunk's routing rules read as `caller.data.<key>` for calls this SIP user makes.
 * 
 * Up to 20 keys of 1 to 32 lowercase letters, digits and underscores, starting
 * with a letter. Each value is a string, a number or a boolean. A string is 1 to
 * 64 SIP user characters: letters, digits and `-_.!~*'()&=+$,;?/%#`. A number
 * lies between -(2^53-1) and 2^53-1.
 */
class VoiceSIPUserUpdateRoutingData extends \ArrayObject
{
    /**
     * @var array
     */
    protected $initialized = [];
    public function isInitialized($property): bool
    {
        return array_key_exists($property, $this->initialized);
    }
}
