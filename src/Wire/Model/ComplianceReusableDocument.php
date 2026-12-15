<?php

namespace MessageBird\Wire\Model;

/**
 * Documents previously supplied for this business that can be offered for this requirement. Selecting them supplies an answer when you submit; it does not approve the new registration. Attachment availability is checked when you submit or replace an answer. Creating a submission also checks whether approval can be inherited; replacing an answer sends it back for review.
 */
class ComplianceReusableDocument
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
     * The submission where these documents were supplied.
     *
     * @var string|null
     */
    protected $submissionId;
    /**
     * The existing documents in their original order. Use the one ID as attachment_id for a single-document requirement, or this list as attachment_ids for a requirement that takes several documents.
     *
     * @var list<string>|null
     */
    protected $attachmentIds;
    /**
     * When the source submission was created.
     *
     * @var \DateTime|null
     */
    protected $submittedAt;
    /**
     * When the source answer expires, or null when it has no expiry.
     *
     * @var \DateTime|null
     */
    protected $expiresAt;
    /**
     * The submission where these documents were supplied.
     *
     * @return string|null
     */
    public function getSubmissionId(): ?string
    {
        return $this->submissionId;
    }
    /**
     * The submission where these documents were supplied.
     *
     * @param string|null $submissionId
     *
     * @return self
     */
    public function setSubmissionId(?string $submissionId): self
    {
        $this->initialized['submissionId'] = true;
        $this->submissionId = $submissionId;
        return $this;
    }
    /**
     * The existing documents in their original order. Use the one ID as attachment_id for a single-document requirement, or this list as attachment_ids for a requirement that takes several documents.
     *
     * @return list<string>|null
     */
    public function getAttachmentIds(): ?array
    {
        return $this->attachmentIds;
    }
    /**
     * The existing documents in their original order. Use the one ID as attachment_id for a single-document requirement, or this list as attachment_ids for a requirement that takes several documents.
     *
     * @param list<string>|null $attachmentIds
     *
     * @return self
     */
    public function setAttachmentIds(?array $attachmentIds): self
    {
        $this->initialized['attachmentIds'] = true;
        $this->attachmentIds = $attachmentIds;
        return $this;
    }
    /**
     * When the source submission was created.
     *
     * @return \DateTime|null
     */
    public function getSubmittedAt(): ?\DateTime
    {
        return $this->submittedAt;
    }
    /**
     * When the source submission was created.
     *
     * @param \DateTime|null $submittedAt
     *
     * @return self
     */
    public function setSubmittedAt(?\DateTime $submittedAt): self
    {
        $this->initialized['submittedAt'] = true;
        $this->submittedAt = $submittedAt;
        return $this;
    }
    /**
     * When the source answer expires, or null when it has no expiry.
     *
     * @return \DateTime|null
     */
    public function getExpiresAt(): ?\DateTime
    {
        return $this->expiresAt;
    }
    /**
     * When the source answer expires, or null when it has no expiry.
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
