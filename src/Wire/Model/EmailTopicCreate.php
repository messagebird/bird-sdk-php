<?php

namespace MessageBird\Wire\Model;

/**
 * Create a workspace email topic.
 */
class EmailTopicCreate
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
     * Topic name shown to recipients. Trimmed; unique case-insensitively among active topics in this workspace.
     *
     * @var string|null
     */
    protected $name;
    /**
     * Optional description shown to recipients on the hosted unsubscribe page.
     *
     * @var string|null
     */
    protected $description;
    /**
     * Who receives marketing emails naming this topic when they have not recorded a choice for it:
     * 
     * - `subscribed`: Everyone receives the topic until they opt out.
     * - `unsubscribed`: Only people who have explicitly opted in for this topic and Brand receive it.
     * 
     * Fixed at creation and cannot be changed later.
     * 
     *
     * @var string|null
     */
    protected $default;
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
    protected $visibility = 'public';
    /**
     * Topic name shown to recipients. Trimmed; unique case-insensitively among active topics in this workspace.
     *
     * @return string|null
     */
    public function getName(): ?string
    {
        return $this->name;
    }
    /**
     * Topic name shown to recipients. Trimmed; unique case-insensitively among active topics in this workspace.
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
     * Optional description shown to recipients on the hosted unsubscribe page.
     *
     * @return string|null
     */
    public function getDescription(): ?string
    {
        return $this->description;
    }
    /**
     * Optional description shown to recipients on the hosted unsubscribe page.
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
     * Who receives marketing emails naming this topic when they have not recorded a choice for it:
     * 
     * - `subscribed`: Everyone receives the topic until they opt out.
     * - `unsubscribed`: Only people who have explicitly opted in for this topic and Brand receive it.
     * 
     * Fixed at creation and cannot be changed later.
     * 
     *
     * @return string|null
     */
    public function getDefault(): ?string
    {
        return $this->default;
    }
    /**
    * Who receives marketing emails naming this topic when they have not recorded a choice for it:
    
    - `subscribed`: Everyone receives the topic until they opt out.
    - `unsubscribed`: Only people who have explicitly opted in for this topic and Brand receive it.
    
    Fixed at creation and cannot be changed later.
    
    *
    * @param string|null $default
    *
    * @return self
    */
    public function setDefault(?string $default): self
    {
        $this->initialized['default'] = true;
        $this->default = $default;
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
