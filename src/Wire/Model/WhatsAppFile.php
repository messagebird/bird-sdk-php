<?php

namespace MessageBird\Wire\Model;

/**
 * A file stored for your WhatsApp messages and already handed to WhatsApp for the number in `from`. Send it by passing `id` as `file_id` on a free-form media send or a template's media header from that number. It is kept for 30 days after it is uploaded.
 */
class WhatsAppFile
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
     * ID of the stored file, which a free-form media send or a template's media header accepts as `file_id`.
     *
     * @var string|null
     */
    protected $id;
    /**
     * The E.164 number the file was uploaded to WhatsApp with; only a message from this number can send it.
     *
     * @var string|null
     */
    protected $from;
    /**
     * Display filename.
     *
     * @var string|null
     */
    protected $name;
    /**
     * Media type of the file.
     *
     * @var string|null
     */
    protected $mimeType;
    /**
     * File size in bytes.
     *
     * @var int|null
     */
    protected $size;
    /**
     * When the file was stored.
     *
     * @var \DateTime|null
     */
    protected $createdAt;
    /**
     * When the file is removed, 30 days after it was stored. A send within 24 hours of this time is refused.
     *
     * @var \DateTime|null
     */
    protected $expiresAt;
    /**
     * ID of the stored file, which a free-form media send or a template's media header accepts as `file_id`.
     *
     * @return string|null
     */
    public function getId(): ?string
    {
        return $this->id;
    }
    /**
     * ID of the stored file, which a free-form media send or a template's media header accepts as `file_id`.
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
     * The E.164 number the file was uploaded to WhatsApp with; only a message from this number can send it.
     *
     * @return string|null
     */
    public function getFrom(): ?string
    {
        return $this->from;
    }
    /**
     * The E.164 number the file was uploaded to WhatsApp with; only a message from this number can send it.
     *
     * @param string|null $from
     *
     * @return self
     */
    public function setFrom(?string $from): self
    {
        $this->initialized['from'] = true;
        $this->from = $from;
        return $this;
    }
    /**
     * Display filename.
     *
     * @return string|null
     */
    public function getName(): ?string
    {
        return $this->name;
    }
    /**
     * Display filename.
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
     * Media type of the file.
     *
     * @return string|null
     */
    public function getMimeType(): ?string
    {
        return $this->mimeType;
    }
    /**
     * Media type of the file.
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
     * File size in bytes.
     *
     * @return int|null
     */
    public function getSize(): ?int
    {
        return $this->size;
    }
    /**
     * File size in bytes.
     *
     * @param int|null $size
     *
     * @return self
     */
    public function setSize(?int $size): self
    {
        $this->initialized['size'] = true;
        $this->size = $size;
        return $this;
    }
    /**
     * When the file was stored.
     *
     * @return \DateTime|null
     */
    public function getCreatedAt(): ?\DateTime
    {
        return $this->createdAt;
    }
    /**
     * When the file was stored.
     *
     * @param \DateTime|null $createdAt
     *
     * @return self
     */
    public function setCreatedAt(?\DateTime $createdAt): self
    {
        $this->initialized['createdAt'] = true;
        $this->createdAt = $createdAt;
        return $this;
    }
    /**
     * When the file is removed, 30 days after it was stored. A send within 24 hours of this time is refused.
     *
     * @return \DateTime|null
     */
    public function getExpiresAt(): ?\DateTime
    {
        return $this->expiresAt;
    }
    /**
     * When the file is removed, 30 days after it was stored. A send within 24 hours of this time is refused.
     *
     * @param \DateTime|null $expiresAt
     *
     * @return self
     */
    public function setExpiresAt(?\DateTime $expiresAt): self
    {
        $this->initialized['expiresAt'] = true;
        $this->expiresAt = $expiresAt;
        return $this;
    }
}
