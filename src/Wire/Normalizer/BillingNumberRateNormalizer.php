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
class BillingNumberRateNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \MessageBird\Wire\Model\BillingNumberRate::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \MessageBird\Wire\Model\BillingNumberRate::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \MessageBird\Wire\Model\BillingNumberRate();
        if (null === $data || false === \is_array($data)) {
            return $object;
        }
        if (isset($data['$ref']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('country_code', $data) && $data['country_code'] !== null) {
            $object->setCountryCode($data['country_code']);
        }
        elseif (\array_key_exists('country_code', $data) && $data['country_code'] === null) {
            $object->setCountryCode(null);
        }
        if (\array_key_exists('number_type', $data) && $data['number_type'] !== null) {
            $object->setNumberType($data['number_type']);
        }
        elseif (\array_key_exists('number_type', $data) && $data['number_type'] === null) {
            $object->setNumberType(null);
        }
        if (\array_key_exists('pricing', $data) && $data['pricing'] !== null) {
            $object->setPricing($this->denormalizer->denormalize($data['pricing'], \MessageBird\Wire\Model\BillingNumberRatePricing::class, 'json', $context));
        }
        elseif (\array_key_exists('pricing', $data) && $data['pricing'] === null) {
            $object->setPricing(null);
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        if (!$data->isInitialized('countryCode')) {
            throw new \MessageBird\Exception\RequestValidationException('required field BillingNumberRate.country_code missing');
        }
        $dataArray['country_code'] = $data->getCountryCode();
        if (!$data->isInitialized('numberType')) {
            throw new \MessageBird\Exception\RequestValidationException('required field BillingNumberRate.number_type missing');
        }
        $dataArray['number_type'] = $data->getNumberType();
        if (!$data->isInitialized('pricing')) {
            throw new \MessageBird\Exception\RequestValidationException('required field BillingNumberRate.pricing missing');
        }
        $dataArray['pricing'] = $this->normalizer->normalize($data->getPricing(), 'json', $context);
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\MessageBird\Wire\Model\BillingNumberRate::class => false];
    }
}
