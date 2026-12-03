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
class NumberBulkCancelResultItemNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \MessageBird\Wire\Model\NumberBulkCancelResultItem::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \MessageBird\Wire\Model\NumberBulkCancelResultItem::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \MessageBird\Wire\Model\NumberBulkCancelResultItem();
        if (null === $data || false === \is_array($data)) {
            return $object;
        }
        if (isset($data['$ref']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('number_id', $data) && $data['number_id'] !== null) {
            $object->setNumberId($data['number_id']);
        }
        elseif (\array_key_exists('number_id', $data) && $data['number_id'] === null) {
            $object->setNumberId(null);
        }
        if (\array_key_exists('outcome', $data) && $data['outcome'] !== null) {
            $object->setOutcome($data['outcome']);
        }
        elseif (\array_key_exists('outcome', $data) && $data['outcome'] === null) {
            $object->setOutcome(null);
        }
        if (\array_key_exists('releases_at', $data) && $data['releases_at'] !== null) {
            $object->setReleasesAt(new \DateTime($data['releases_at']));
        }
        elseif (\array_key_exists('releases_at', $data) && $data['releases_at'] === null) {
            $object->setReleasesAt(null);
        }
        if (\array_key_exists('released_at', $data) && $data['released_at'] !== null) {
            $object->setReleasedAt(new \DateTime($data['released_at']));
        }
        elseif (\array_key_exists('released_at', $data) && $data['released_at'] === null) {
            $object->setReleasedAt(null);
        }
        if (\array_key_exists('error', $data) && $data['error'] !== null) {
            $object->setError($this->denormalizer->denormalize($data['error'], \MessageBird\Wire\Model\BulkRowError::class, 'json', $context));
        }
        elseif (\array_key_exists('error', $data) && $data['error'] === null) {
            $object->setError(null);
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        if (!$data->isInitialized('numberId')) {
            throw new \MessageBird\Exception\RequestValidationException('required field NumberBulkCancelResultItem.number_id missing');
        }
        $dataArray['number_id'] = $data->getNumberId();
        if (!$data->isInitialized('outcome')) {
            throw new \MessageBird\Exception\RequestValidationException('required field NumberBulkCancelResultItem.outcome missing');
        }
        $dataArray['outcome'] = $data->getOutcome();
        if ($data->isInitialized('releasesAt') && null !== $data->getReleasesAt()) {
            $dataArray['releases_at'] = $data->getReleasesAt()->format('Y-m-d\TH:i:sP');
        }
        if ($data->isInitialized('releasedAt') && null !== $data->getReleasedAt()) {
            $dataArray['released_at'] = $data->getReleasedAt()->format('Y-m-d\TH:i:sP');
        }
        if ($data->isInitialized('error') && null !== $data->getError()) {
            $dataArray['error'] = $this->normalizer->normalize($data->getError(), 'json', $context);
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\MessageBird\Wire\Model\NumberBulkCancelResultItem::class => false];
    }
}
