<?php

namespace MessageBird\Wire\Model;

/**
 * A free-form sticker to send. Deliverable only inside an open 24-hour customer service window; outside one, send a template instead.
 */
class WhatsAppStickerSend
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
     * Public HTTPS URL fetched at send time. WebP, up to 100 KB static or 500 KB animated. Give this or `file_id`, not both.
     *
     * @var string|null
     */
    protected $url;
    /**
     * A file you uploaded with `POST /v1/whatsapp/files`, a WebP sticker, sent from the number it was uploaded with: this message's `from` must match the file's. Supply this in place of a URL.
     *
     * @var string|null
     */
    protected $fileId;
    /**
     * Public HTTPS URL fetched at send time. WebP, up to 100 KB static or 500 KB animated. Give this or `file_id`, not both.
     *
     * @return string|null
     */
    public function getUrl(): ?string
    {
        return $this->url;
    }
    /**
     * Public HTTPS URL fetched at send time. WebP, up to 100 KB static or 500 KB animated. Give this or `file_id`, not both.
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
     * A file you uploaded with `POST /v1/whatsapp/files`, a WebP sticker, sent from the number it was uploaded with: this message's `from` must match the file's. Supply this in place of a URL.
     *
     * @return string|null
     */
    public function getFileId(): ?string
    {
        return $this->fileId;
    }
    /**
     * A file you uploaded with `POST /v1/whatsapp/files`, a WebP sticker, sent from the number it was uploaded with: this message's `from` must match the file's. Supply this in place of a URL.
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
}
