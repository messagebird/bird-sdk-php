<?php

namespace MessageBird\Wire\Model;

/**
 * Replacement answers for an existing submission. Rejected, expired, or missing answers can
 * be supplied again; accepted answers normally cannot be changed. While the requirements
 * response reports `answers_editable` with a `submission_id`, you can change any answer on that
 * submission; send only the ones you change. With `submission_id` null, create a new submission instead.
 * 
 * When the requirements response marks an accepted answer as `editable_for_verifier_repair`,
 * you can replace it during an open correction and before its deadline, or update an
 * approved emergency service address. During verifier correction, include truthful values for
 * answers with `state: not_applicable` and `editable_for_verifier_repair: true`, even when unchanged.
 * Bird re-reviews values the provider requires and ignores other unchanged entries. At least one
 * answer must change or need that fresh approval. Rejected, expired,
 * or missing answers follow the ordinary resupply rules, including same-value retries
 * after a grant is withdrawn. Supplied replacements are reviewed again.
 */
class ComplianceSubmissionResupply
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
     * @var list<ComplianceAnswer>|null
     */
    protected $answers;
    /**
     * @return list<ComplianceAnswer>|null
     */
    public function getAnswers(): ?array
    {
        return $this->answers;
    }
    /**
     * @param list<ComplianceAnswer>|null $answers
     *
     * @return self
     */
    public function setAnswers(?array $answers): self
    {
        $this->initialized['answers'] = true;
        $this->answers = $answers;
        return $this;
    }
}
