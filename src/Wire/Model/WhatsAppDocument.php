<?php

namespace MessageBird\Wire\Model;

/**
 * Fields shared by every media content object on a WhatsApp message.
 */
class WhatsAppDocument extends \ArrayObject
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
     * ID of the stored file, to pass as `media_id` when fetching it. Present when Bird holds the file: on a received message, and on one Bird sent from a file stored with it. Absent on a message sent by `url`, whose file we never stored.
     * 
     *
     * @var string|null
     */
    protected $id;
    /**
     * Where to fetch the media. On an inbound message, or one from the WhatsApp Business app, this is a Bird URL you fetch with your API key. The file expires with the message, 30 days after it arrives, and the link returns `404` from then on. If the file is gone while the message is still readable, the link returns `410`. On a message Bird sent from a stored file it is the same Bird URL; that file expires 30 days after it was stored, which can be before the message does, and the link returns `410` from then on. On a message sent by `url` it is the URL the sender supplied, whose availability is the sender's to guarantee.
     * 
     *
     * @var string|null
     */
    protected $url;
    /**
     * Media type WhatsApp reported for the file, for example `image/jpeg`, or the stored type of a file Bird sent. Absent on messages sent by `url`.
     * 
     *
     * @var string|null
     */
    protected $mimeType;
    /**
     * Text shown beneath the document. Absent when the sender wrote none.
     *
     * @var string|null
     */
    protected $caption;
    /**
     * The sender's own name for the file.
     *
     * @var string|null
     */
    protected $filename;
    /**
     * ID of the stored file, to pass as `media_id` when fetching it. Present when Bird holds the file: on a received message, and on one Bird sent from a file stored with it. Absent on a message sent by `url`, whose file we never stored.
     * 
     *
     * @return string|null
     */
    public function getId(): ?string
    {
        return $this->id;
    }
    /**
     * ID of the stored file, to pass as `media_id` when fetching it. Present when Bird holds the file: on a received message, and on one Bird sent from a file stored with it. Absent on a message sent by `url`, whose file we never stored.
     *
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
     * Where to fetch the media. On an inbound message, or one from the WhatsApp Business app, this is a Bird URL you fetch with your API key. The file expires with the message, 30 days after it arrives, and the link returns `404` from then on. If the file is gone while the message is still readable, the link returns `410`. On a message Bird sent from a stored file it is the same Bird URL; that file expires 30 days after it was stored, which can be before the message does, and the link returns `410` from then on. On a message sent by `url` it is the URL the sender supplied, whose availability is the sender's to guarantee.
     * 
     *
     * @return string|null
     */
    public function getUrl(): ?string
    {
        return $this->url;
    }
    /**
     * Where to fetch the media. On an inbound message, or one from the WhatsApp Business app, this is a Bird URL you fetch with your API key. The file expires with the message, 30 days after it arrives, and the link returns `404` from then on. If the file is gone while the message is still readable, the link returns `410`. On a message Bird sent from a stored file it is the same Bird URL; that file expires 30 days after it was stored, which can be before the message does, and the link returns `410` from then on. On a message sent by `url` it is the URL the sender supplied, whose availability is the sender's to guarantee.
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
     * Media type WhatsApp reported for the file, for example `image/jpeg`, or the stored type of a file Bird sent. Absent on messages sent by `url`.
     * 
     *
     * @return string|null
     */
    public function getMimeType(): ?string
    {
        return $this->mimeType;
    }
    /**
     * Media type WhatsApp reported for the file, for example `image/jpeg`, or the stored type of a file Bird sent. Absent on messages sent by `url`.
     *
     * @param string|null $mimeType
     *
     * @return self
     */
    public function setMimeType(?string $mimeType): self
    {
        $this->initialized['mimeType'] = true;
        $this->mimeType = $mimeType;
        return $this;
    }
    /**
     * Text shown beneath the document. Absent when the sender wrote none.
     *
     * @return string|null
     */
    public function getCaption(): ?string
    {
        return $this->caption;
    }
    /**
     * Text shown beneath the document. Absent when the sender wrote none.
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
    /**
     * The sender's own name for the file.
     *
     * @return string|null
     */
    public function getFilename(): ?string
    {
        return $this->filename;
    }
    /**
     * The sender's own name for the file.
     *
     * @param string|null $filename
     *
     * @return self
     */
    public function setFilename(?string $filename): self
    {
        $this->initialized['filename'] = true;
        $this->filename = $filename;
        return $this;
    }
}
