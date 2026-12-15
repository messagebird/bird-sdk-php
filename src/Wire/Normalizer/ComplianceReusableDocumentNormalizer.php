<?php

namespace MessageBird\Wire\Normalizer;

use Jane\Component\JsonSchemaRuntime\Reference;
use MessageBird\Wire\Runtime\Normalizer\CheckArray;
use MessageBird\Wire\Runtime\Normalizer\ValidatorTrait;
use Symfony\Component\Serializer\Normalizer\DenormalizerAwareInterface;
use Symfony\Component\Serializer\Normalizer\DenormalizerAwareTrait;
use Symfony\Component\Serializer\Normalizer\DenormalizerInterface;
use Symfony\Component\Serializer\Normalizer\NormalizerAwareInterface;
use Symfony\Component\Serializer\Normalizer\NormalizerAwareTrait;
use Symfony\Component\Serializer\Normalizer\NormalizerInterface;
class ComplianceReusableDocumentNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \MessageBird\Wire\Model\ComplianceReusableDocument::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \MessageBird\Wire\Model\ComplianceReusableDocument::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \MessageBird\Wire\Model\ComplianceReusableDocument();
        if (null === $data || false === \is_array($data)) {
            return $object;
        }
        if (isset($data['$ref']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('submission_id', $data) && $data['submission_id'] !== null) {
            $object->setSubmissionId($data['submission_id']);
        }
        elseif (\array_key_exists('submission_id', $data) && $data['submission_id'] === null) {
            $object->setSubmissionId(null);
        }
        if (\array_key_exists('attachment_ids', $data) && $data['attachment_ids'] !== null) {
            $values = [];
            foreach ($data['attachment_ids'] as $value) {
                $values[] = $value;
            }
            $object->setAttachmentIds($values);
        }
        elseif (\array_key_exists('attachment_ids', $data) && $data['attachment_ids'] === null) {
            $object->setAttachmentIds(null);
        }
        if (\array_key_exists('submitted_at', $data) && $data['submitted_at'] !== null) {
            $object->setSubmittedAt(new \DateTime($data['submitted_at']));
        }
        elseif (\array_key_exists('submitted_at', $data) && $data['submitted_at'] === null) {
            $object->setSubmittedAt(null);
        }
        if (\array_key_exists('expires_at', $data) && $data['expires_at'] !== null) {
            $object->setExpiresAt(new \DateTime($data['expires_at']));
        }
        elseif (\array_key_exists('expires_at', $data) && $data['expires_at'] === null) {
            $object->setExpiresAt(null);
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        if (!$data->isInitialized('submissionId')) {
            throw new \MessageBird\Exception\RequestValidationException('required field ComplianceReusableDocument.submission_id missing');
        }
        $dataArray['submission_id'] = $data->getSubmissionId();
        if (!$data->isInitialized('attachmentIds')) {
            throw new \MessageBird\Exception\RequestValidationException('required field ComplianceReusableDocument.attachment_ids missing');
        }
        $values = [];
        foreach ($data->getAttachmentIds() as $value) {
            $values[] = $value;
        }
        $dataArray['attachment_ids'] = $values;
        if (!$data->isInitialized('submittedAt')) {
            throw new \MessageBird\Exception\RequestValidationException('required field ComplianceReusableDocument.submitted_at missing');
        }
        $dataArray['submitted_at'] = $data->getSubmittedAt()->format('Y-m-d\TH:i:sP');
        if (!$data->isInitialized('expiresAt')) {
            throw new \MessageBird\Exception\RequestValidationException('required field ComplianceReusableDocument.expires_at missing');
        }
        $dataArray['expires_at'] = $data->getExpiresAt()?->format('Y-m-d\TH:i:sP');
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\MessageBird\Wire\Model\ComplianceReusableDocument::class => false];
    }
}
