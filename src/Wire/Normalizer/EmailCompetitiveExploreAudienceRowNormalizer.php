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
class EmailCompetitiveExploreAudienceRowNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \MessageBird\Wire\Model\EmailCompetitiveExploreAudienceRow::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \MessageBird\Wire\Model\EmailCompetitiveExploreAudienceRow::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \MessageBird\Wire\Model\EmailCompetitiveExploreAudienceRow();
        if (null === $data || false === \is_array($data)) {
            return $object;
        }
        if (isset($data['$ref']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('overlap_rate', $data) && \is_int($data['overlap_rate'])) {
            $data['overlap_rate'] = (float) $data['overlap_rate'];
        }
        if (\array_key_exists('read_rate', $data) && \is_int($data['read_rate'])) {
            $data['read_rate'] = (float) $data['read_rate'];
        }
        if (\array_key_exists('domain', $data) && $data['domain'] !== null) {
            $object->setDomain($data['domain']);
        }
        elseif (\array_key_exists('domain', $data) && $data['domain'] === null) {
            $object->setDomain(null);
        }
        if (\array_key_exists('overlap_rate', $data) && $data['overlap_rate'] !== null) {
            $object->setOverlapRate($data['overlap_rate']);
        }
        elseif (\array_key_exists('overlap_rate', $data) && $data['overlap_rate'] === null) {
            $object->setOverlapRate(null);
        }
        if (\array_key_exists('recipient_count', $data) && $data['recipient_count'] !== null) {
            $object->setRecipientCount($data['recipient_count']);
        }
        elseif (\array_key_exists('recipient_count', $data) && $data['recipient_count'] === null) {
            $object->setRecipientCount(null);
        }
        if (\array_key_exists('read_rate', $data) && $data['read_rate'] !== null) {
            $object->setReadRate($data['read_rate']);
        }
        elseif (\array_key_exists('read_rate', $data) && $data['read_rate'] === null) {
            $object->setReadRate(null);
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        if (!$data->isInitialized('domain')) {
            throw new \MessageBird\Exception\RequestValidationException('required field EmailCompetitiveExploreAudienceRow.domain missing');
        }
        $dataArray['domain'] = $data->getDomain();
        if (!$data->isInitialized('overlapRate')) {
            throw new \MessageBird\Exception\RequestValidationException('required field EmailCompetitiveExploreAudienceRow.overlap_rate missing');
        }
        $dataArray['overlap_rate'] = $data->getOverlapRate();
        if (!$data->isInitialized('recipientCount')) {
            throw new \MessageBird\Exception\RequestValidationException('required field EmailCompetitiveExploreAudienceRow.recipient_count missing');
        }
        $dataArray['recipient_count'] = $data->getRecipientCount();
        if (!$data->isInitialized('readRate')) {
            throw new \MessageBird\Exception\RequestValidationException('required field EmailCompetitiveExploreAudienceRow.read_rate missing');
        }
        $dataArray['read_rate'] = $data->getReadRate();
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\MessageBird\Wire\Model\EmailCompetitiveExploreAudienceRow::class => false];
    }
}
