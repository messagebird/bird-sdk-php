<?php

namespace MessageBird\Wire\Model;

/**
 * The image or video the ad or post showed. The links are WhatsApp's own and expire, so copy the media if you need to keep it.
 */
class WhatsAppReferralMedia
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
     * Whether the ad or post showed an image or a video.
     *
     * @var string|null
     */
    protected $type;
    /**
     * Link to the image or video.
     *
     * @var string|null
     */
    protected $url;
    /**
     * Link to a still frame of the video. Absent for an image.
     *
     * @var string|null
     */
    protected $thumbnailUrl;
    /**
     * Whether the ad or post showed an image or a video.
     *
     * @return string|null
     */
    public function getType(): ?string
    {
        return $this->type;
    }
    /**
     * Whether the ad or post showed an image or a video.
     *
     * @param string|null $type
     *
     * @return self
     */
    public function setType(?string $type): self
    {
        $this->initialized['type'] = true;
        $this->type = $type;
        return $this;
    }
    /**
     * Link to the image or video.
     *
     * @return string|null
     */
    public function getUrl(): ?string
    {
        return $this->url;
    }
    /**
     * Link to the image or video.
     *
     * @param string|null $url
     *
     * @return self
     */
    public function setUrl(?string $url): self
    {
        $this->initialized['url'] = true;
        $this->url = $url;
        return $this;
    }
    /**
     * Link to a still frame of the video. Absent for an image.
     *
     * @return string|null
     */
    public function getThumbnailUrl(): ?string
    {
        return $this->thumbnailUrl;
    }
    /**
     * Link to a still frame of the video. Absent for an image.
     *
     * @param string|null $thumbnailUrl
     *
     * @return self
     */
    public function setThumbnailUrl(?string $thumbnailUrl): self
    {
        $this->initialized['thumbnailUrl'] = true;
        $this->thumbnailUrl = $thumbnailUrl;
        return $this;
    }
}
