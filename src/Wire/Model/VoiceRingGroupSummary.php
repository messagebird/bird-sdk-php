<?php

namespace MessageBird\Wire\Model;

/**
 * A ring group's ID, name and online member count.
 */
class VoiceRingGroupSummary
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
    protected $id;
    /**
     * The ring group's name.
     *
     * @var string|null
     */
    protected $name;
    /**
     * How many of the group's members are connected to the browser phone and accepting calls, read live, as the ring group's own `online_member_count` counts them.
     *
     * @var int|null
     */
    protected $onlineMemberCount;
    /**
     * @return string|null
     */
    public function getId(): ?string
    {
        return $this->id;
    }
    /**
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
     * The ring group's name.
     *
     * @return string|null
     */
    public function getName(): ?string
    {
        return $this->name;
    }
    /**
     * The ring group's name.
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
     * How many of the group's members are connected to the browser phone and accepting calls, read live, as the ring group's own `online_member_count` counts them.
     *
     * @return int|null
     */
    public function getOnlineMemberCount(): ?int
    {
        return $this->onlineMemberCount;
    }
    /**
     * How many of the group's members are connected to the browser phone and accepting calls, read live, as the ring group's own `online_member_count` counts them.
     *
     * @param int|null $onlineMemberCount
     *
     * @return self
     */
    public function setOnlineMemberCount(?int $onlineMemberCount): self
    {
        $this->initialized['onlineMemberCount'] = true;
        $this->onlineMemberCount = $onlineMemberCount;
        return $this;
    }
}
