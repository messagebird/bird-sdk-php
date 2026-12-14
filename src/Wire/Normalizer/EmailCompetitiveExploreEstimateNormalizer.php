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
class EmailCompetitiveExploreEstimateNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \MessageBird\Wire\Model\EmailCompetitiveExploreEstimate::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \MessageBird\Wire\Model\EmailCompetitiveExploreEstimate::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \MessageBird\Wire\Model\EmailCompetitiveExploreEstimate();
        if (null === $data || false === \is_array($data)) {
            return $object;
        }
        if (isset($data['$ref']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('operation', $data) && $data['operation'] !== null) {
            $object->setOperation($data['operation']);
        }
        elseif (\array_key_exists('operation', $data) && $data['operation'] === null) {
            $object->setOperation(null);
        }
        if (\array_key_exists('product', $data) && $data['product'] !== null) {
            $object->setProduct($data['product']);
        }
        elseif (\array_key_exists('product', $data) && $data['product'] === null) {
            $object->setProduct(null);
        }
        if (\array_key_exists('dimensions', $data) && $data['dimensions'] !== null) {
            $values = new \ArrayObject([], \ArrayObject::ARRAY_AS_PROPS);
            foreach ($data['dimensions'] as $key => $value) {
                $values[$key] = $value;
            }
            $object->setDimensions($values);
        }
        elseif (\array_key_exists('dimensions', $data) && $data['dimensions'] === null) {
            $object->setDimensions(null);
        }
        if (\array_key_exists('units', $data) && $data['units'] !== null) {
            $object->setUnits($data['units']);
        }
        elseif (\array_key_exists('units', $data) && $data['units'] === null) {
            $object->setUnits(null);
        }
        if (\array_key_exists('status', $data) && $data['status'] !== null) {
            $object->setStatus($data['status']);
        }
        elseif (\array_key_exists('status', $data) && $data['status'] === null) {
            $object->setStatus(null);
        }
        if (\array_key_exists('price', $data) && $data['price'] !== null) {
            $object->setPrice($this->denormalizer->denormalize($data['price'], \MessageBird\Wire\Model\EmailCompetitivePricingEstimatePrice::class, 'json', $context));
        }
        elseif (\array_key_exists('price', $data) && $data['price'] === null) {
            $object->setPrice(null);
        }
        if (\array_key_exists('blocked_by', $data) && $data['blocked_by'] !== null) {
            $object->setBlockedBy($data['blocked_by']);
        }
        elseif (\array_key_exists('blocked_by', $data) && $data['blocked_by'] === null) {
            $object->setBlockedBy(null);
        }
        if (\array_key_exists('exploration', $data) && $data['exploration'] !== null) {
            $object->setExploration($this->denormalizer->denormalize($data['exploration'], \MessageBird\Wire\Model\EmailCompetitiveExploration::class, 'json', $context));
        }
        elseif (\array_key_exists('exploration', $data) && $data['exploration'] === null) {
            $object->setExploration(null);
        }
        if (\array_key_exists('as_of', $data) && $data['as_of'] !== null) {
            $object->setAsOf(new \DateTime($data['as_of']));
        }
        elseif (\array_key_exists('as_of', $data) && $data['as_of'] === null) {
            $object->setAsOf(null);
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        if (!$data->isInitialized('operation')) {
            throw new \MessageBird\Exception\RequestValidationException('required field EmailCompetitiveExploreEstimate.operation missing');
        }
        $dataArray['operation'] = $data->getOperation();
        if (!$data->isInitialized('status')) {
            throw new \MessageBird\Exception\RequestValidationException('required field EmailCompetitiveExploreEstimate.status missing');
        }
        $dataArray['status'] = $data->getStatus();
        if ($data->isInitialized('price') && null !== $data->getPrice()) {
            $dataArray['price'] = $this->normalizer->normalize($data->getPrice(), 'json', $context);
        }
        if (!$data->isInitialized('blockedBy')) {
            throw new \MessageBird\Exception\RequestValidationException('required field EmailCompetitiveExploreEstimate.blocked_by missing');
        }
        $dataArray['blocked_by'] = $data->getBlockedBy();
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\MessageBird\Wire\Model\EmailCompetitiveExploreEstimate::class => false];
    }
}
