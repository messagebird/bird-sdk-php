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
class BillingWhatsAppCallingOutboundRateNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \MessageBird\Wire\Model\BillingWhatsAppCallingOutboundRate::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \MessageBird\Wire\Model\BillingWhatsAppCallingOutboundRate::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \MessageBird\Wire\Model\BillingWhatsAppCallingOutboundRate();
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
        if (\array_key_exists('unit', $data) && $data['unit'] !== null) {
            $object->setUnit($data['unit']);
        }
        elseif (\array_key_exists('unit', $data) && $data['unit'] === null) {
            $object->setUnit(null);
        }
        if (\array_key_exists('increment', $data) && $data['increment'] !== null) {
            $object->setIncrement($data['increment']);
        }
        elseif (\array_key_exists('increment', $data) && $data['increment'] === null) {
            $object->setIncrement(null);
        }
        if (\array_key_exists('rate', $data) && $data['rate'] !== null) {
            $object->setRate($this->denormalizer->denormalize($data['rate'], \MessageBird\Wire\Model\BillingRate::class, 'json', $context));
        }
        elseif (\array_key_exists('rate', $data) && $data['rate'] === null) {
            $object->setRate(null);
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        if (!$data->isInitialized('countryCode')) {
            throw new \MessageBird\Exception\RequestValidationException('required field BillingWhatsAppCallingOutboundRate.country_code missing');
        }
        $dataArray['country_code'] = $data->getCountryCode();
        if (!$data->isInitialized('unit')) {
            throw new \MessageBird\Exception\RequestValidationException('required field BillingWhatsAppCallingOutboundRate.unit missing');
        }
        $dataArray['unit'] = $data->getUnit();
        if (!$data->isInitialized('increment')) {
            throw new \MessageBird\Exception\RequestValidationException('required field BillingWhatsAppCallingOutboundRate.increment missing');
        }
        $dataArray['increment'] = $data->getIncrement();
        if (!$data->isInitialized('rate')) {
            throw new \MessageBird\Exception\RequestValidationException('required field BillingWhatsAppCallingOutboundRate.rate missing');
        }
        $dataArray['rate'] = $this->normalizer->normalize($data->getRate(), 'json', $context);
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\MessageBird\Wire\Model\BillingWhatsAppCallingOutboundRate::class => false];
    }
}
