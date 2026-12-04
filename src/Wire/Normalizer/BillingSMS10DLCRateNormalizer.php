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
class BillingSMS10DLCRateNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \MessageBird\Wire\Model\BillingSMS10DLCRate::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \MessageBird\Wire\Model\BillingSMS10DLCRate::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \MessageBird\Wire\Model\BillingSMS10DLCRate();
        if (null === $data || false === \is_array($data)) {
            return $object;
        }
        if (isset($data['$ref']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('item', $data) && $data['item'] !== null) {
            $object->setItem($data['item']);
        }
        elseif (\array_key_exists('item', $data) && $data['item'] === null) {
            $object->setItem(null);
        }
        if (\array_key_exists('entity_type', $data) && $data['entity_type'] !== null) {
            $object->setEntityType($data['entity_type']);
        }
        elseif (\array_key_exists('entity_type', $data) && $data['entity_type'] === null) {
            $object->setEntityType(null);
        }
        if (\array_key_exists('use_case', $data) && $data['use_case'] !== null) {
            $object->setUseCase($data['use_case']);
        }
        elseif (\array_key_exists('use_case', $data) && $data['use_case'] === null) {
            $object->setUseCase(null);
        }
        if (\array_key_exists('unit', $data) && $data['unit'] !== null) {
            $object->setUnit($data['unit']);
        }
        elseif (\array_key_exists('unit', $data) && $data['unit'] === null) {
            $object->setUnit(null);
        }
        if (\array_key_exists('pricing', $data) && $data['pricing'] !== null) {
            $object->setPricing($this->denormalizer->denormalize($data['pricing'], \MessageBird\Wire\Model\BillingSMS10DLCRatePricing::class, 'json', $context));
        }
        elseif (\array_key_exists('pricing', $data) && $data['pricing'] === null) {
            $object->setPricing(null);
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        if (!$data->isInitialized('item')) {
            throw new \MessageBird\Exception\RequestValidationException('required field BillingSMS10DLCRate.item missing');
        }
        $dataArray['item'] = $data->getItem();
        if (!$data->isInitialized('entityType')) {
            throw new \MessageBird\Exception\RequestValidationException('required field BillingSMS10DLCRate.entity_type missing');
        }
        $dataArray['entity_type'] = $data->getEntityType();
        if (!$data->isInitialized('useCase')) {
            throw new \MessageBird\Exception\RequestValidationException('required field BillingSMS10DLCRate.use_case missing');
        }
        $dataArray['use_case'] = $data->getUseCase();
        if (!$data->isInitialized('unit')) {
            throw new \MessageBird\Exception\RequestValidationException('required field BillingSMS10DLCRate.unit missing');
        }
        $dataArray['unit'] = $data->getUnit();
        if (!$data->isInitialized('pricing')) {
            throw new \MessageBird\Exception\RequestValidationException('required field BillingSMS10DLCRate.pricing missing');
        }
        $dataArray['pricing'] = $this->normalizer->normalize($data->getPricing(), 'json', $context);
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\MessageBird\Wire\Model\BillingSMS10DLCRate::class => false];
    }
}
