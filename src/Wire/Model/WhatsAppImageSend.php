<?php

namespace MessageBird\Wire\Model;

/**
 * A free-form image to send, with an optional caption. Deliverable only inside an open 24-hour customer service window; outside one, send a template instead.
 */
class WhatsAppImageSend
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
     * Public HTTPS URL fetched at send time. JPEG/PNG, up to 5 MB. Give this or `file_id`, not both.
     *
     * @var string|null
     */
    protected $url;
    /**
     * A file you uploaded with `POST /v1/whatsapp/files`, a JPEG or PNG image of at most 5 MB, sent from the number it was uploaded with: this message's `from` must match the file's. Supply this in place of a URL.
     *
     * @var string|null
     */
    protected $fileId;
    /**
     * Text shown beneath the image.
     *
     * @var string|null
     */
    protected $caption;
    /**
     * Public HTTPS URL fetched at send time. JPEG/PNG, up to 5 MB. Give this or `file_id`, not both.
     *
     * @return string|null
     */
    public function getUrl(): ?string
    {
        return $this->url;
    }
    /**
     * Public HTTPS URL fetched at send time. JPEG/PNG, up to 5 MB. Give this or `file_id`, not both.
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
     * A file you uploaded with `POST /v1/whatsapp/files`, a JPEG or PNG image of at most 5 MB, sent from the number it was uploaded with: this message's `from` must match the file's. Supply this in place of a URL.
     *
     * @return string|null
     */
    public function getFileId(): ?string
    {
        return $this->fileId;
    }
    /**
     * A file you uploaded with `POST /v1/whatsapp/files`, a JPEG or PNG image of at most 5 MB, sent from the number it was uploaded with: this message's `from` must match the file's. Supply this in place of a URL.
     *
     * @param string|null $fileId
     *
     * @return self
     */
    public function setFileId(?string $fileId): self
    {
        $this->initialized['fileId'] = true;
        $this->fileId = $fileId;
        return $this;
    }
    /**
     * Text shown beneath the image.
     *
     * @return string|null
     */
    public function getCaption(): ?string
    {
        return $this->caption;
    }
    /**
     * Text shown beneath the image.
     *
     * @param string|null $caption
     *
     * @return self
     */
    public function setCaption(?string $caption): self
    {
        $this->initialized['caption'] = true;
        $this->caption = $caption;
        return $this;
    }
}
