<?php

namespace MessageBird\Wire\Model;

/**
 * A multipart upload. Send `from`, `name` and `mime_type` before `file`.
 */
class WhatsAppFileUpload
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
     * Connected E.164 number owned by this workspace that the file is uploaded to WhatsApp with. Only a message sent from this number can send the file.
     *
     * @var string|null
     */
    protected $from;
    /**
     * Display filename. Defaults to the uploaded filename.
     *
     * @var string|null
     */
    protected $name;
    /**
     * Media type of the file. Defaults to the type we detect from the contents; send it for a type detection cannot tell apart, such as an Office document or AAC, AMR, M4A or 3GPP media.
     *
     * @var string|null
     */
    protected $mimeType;
    /**
     * The file, at most 100 MB, as the last part of the form. Its filename becomes the file's name unless `name` is given.
     *
     * @var string|null
     */
    protected $file;
    /**
     * Connected E.164 number owned by this workspace that the file is uploaded to WhatsApp with. Only a message sent from this number can send the file.
     *
     * @return string|null
     */
    public function getFrom(): ?string
    {
        return $this->from;
    }
    /**
     * Connected E.164 number owned by this workspace that the file is uploaded to WhatsApp with. Only a message sent from this number can send the file.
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
     * Display filename. Defaults to the uploaded filename.
     *
     * @return string|null
     */
    public function getName(): ?string
    {
        return $this->name;
    }
    /**
     * Display filename. Defaults to the uploaded filename.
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
     * Media type of the file. Defaults to the type we detect from the contents; send it for a type detection cannot tell apart, such as an Office document or AAC, AMR, M4A or 3GPP media.
     *
     * @return string|null
     */
    public function getMimeType(): ?string
    {
        return $this->mimeType;
    }
    /**
     * Media type of the file. Defaults to the type we detect from the contents; send it for a type detection cannot tell apart, such as an Office document or AAC, AMR, M4A or 3GPP media.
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
     * The file, at most 100 MB, as the last part of the form. Its filename becomes the file's name unless `name` is given.
     *
     * @return string|null
     */
    public function getFile(): ?string
    {
        return $this->file;
    }
    /**
     * The file, at most 100 MB, as the last part of the form. Its filename becomes the file's name unless `name` is given.
     *
     * @param string|null $file
     *
     * @return self
     */
    public function setFile(?string $file): self
    {
        $this->initialized['file'] = true;
        $this->file = $file;
        return $this;
    }
}
