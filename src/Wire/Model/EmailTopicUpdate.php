<?php

namespace MessageBird\Wire\Model;

/**
 * Update an active email topic. Omitted fields stay unchanged. The `default` rule is fixed at creation and cannot be changed.
 */
class EmailTopicUpdate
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
     * New topic name shown to recipients. Trimmed; unique case-insensitively among active topics in this workspace.
     *
     * @var string|null
     */
    protected $name;
    /**
     * Updated description shown to recipients. Send `null` or an empty string to clear it.
     *
     * @var string|null
     */
    protected $description;
    /**
     * What the mailbox one-click Unsubscribe button stops for an email sent under this topic:
     * 
     * - `topic`: Stops only this topic for the sending Brand.
     * - `all_marketing`: Stops all marketing email from the sending Brand.
     * 
     * Required when creating a topic, with no default. Updating this setting applies to emails sent afterward; links already sent keep the scope recorded when they were sent.
     * 
     *
     * @var string|null
     */
    protected $oneClick;
    /**
     * Which recipient unsubscribe pages list this topic as a switch:
     * 
     * - `public`: Listed on every recipient page for this workspace.
     * - `private`: Listed only when the page was opened from an email of this topic.
     * 
     *
     * @var string|null
     */
    protected $visibility;
    /**
     * New topic name shown to recipients. Trimmed; unique case-insensitively among active topics in this workspace.
     *
     * @return string|null
     */
    public function getName(): ?string
    {
        return $this->name;
    }
    /**
     * New topic name shown to recipients. Trimmed; unique case-insensitively among active topics in this workspace.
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
     * Updated description shown to recipients. Send `null` or an empty string to clear it.
     *
     * @return string|null
     */
    public function getDescription(): ?string
    {
        return $this->description;
    }
    /**
     * Updated description shown to recipients. Send `null` or an empty string to clear it.
     *
     * @param string|null $description
     *
     * @return self
     */
    public function setDescription(?string $description): self
    {
        $this->initialized['description'] = true;
        $this->description = $description;
        return $this;
    }
    /**
     * What the mailbox one-click Unsubscribe button stops for an email sent under this topic:
     * 
     * - `topic`: Stops only this topic for the sending Brand.
     * - `all_marketing`: Stops all marketing email from the sending Brand.
     * 
     * Required when creating a topic, with no default. Updating this setting applies to emails sent afterward; links already sent keep the scope recorded when they were sent.
     * 
     *
     * @return string|null
     */
    public function getOneClick(): ?string
    {
        return $this->oneClick;
    }
    /**
    * What the mailbox one-click Unsubscribe button stops for an email sent under this topic:
    
    - `topic`: Stops only this topic for the sending Brand.
    - `all_marketing`: Stops all marketing email from the sending Brand.
    
    Required when creating a topic, with no default. Updating this setting applies to emails sent afterward; links already sent keep the scope recorded when they were sent.
    
    *
    * @param string|null $oneClick
    *
    * @return self
    */
    public function setOneClick(?string $oneClick): self
    {
        $this->initialized['oneClick'] = true;
        $this->oneClick = $oneClick;
        return $this;
    }
    /**
     * Which recipient unsubscribe pages list this topic as a switch:
     * 
     * - `public`: Listed on every recipient page for this workspace.
     * - `private`: Listed only when the page was opened from an email of this topic.
     * 
     *
     * @return string|null
     */
    public function getVisibility(): ?string
    {
        return $this->visibility;
    }
    /**
    * Which recipient unsubscribe pages list this topic as a switch:
    
    - `public`: Listed on every recipient page for this workspace.
    - `private`: Listed only when the page was opened from an email of this topic.
    
    *
    * @param string|null $visibility
    *
    * @return self
    */
    public function setVisibility(?string $visibility): self
    {
        $this->initialized['visibility'] = true;
        $this->visibility = $visibility;
        return $this;
    }
}
