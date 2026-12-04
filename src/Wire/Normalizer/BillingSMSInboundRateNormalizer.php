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
class BillingSMSInboundRateNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \MessageBird\Wire\Model\BillingSMSInboundRate::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \MessageBird\Wire\Model\BillingSMSInboundRate::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \MessageBird\Wire\Model\BillingSMSInboundRate();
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
        if (\array_key_exists('mcc_mnc', $data) && $data['mcc_mnc'] !== null) {
            $object->setMccMnc($data['mcc_mnc']);
        }
        elseif (\array_key_exists('mcc_mnc', $data) && $data['mcc_mnc'] === null) {
            $object->setMccMnc(null);
        }
        if (\array_key_exists('sender_type', $data) && $data['sender_type'] !== null) {
            $object->setSenderType($data['sender_type']);
        }
        elseif (\array_key_exists('sender_type', $data) && $data['sender_type'] === null) {
            $object->setSenderType(null);
        }
        if (\array_key_exists('unit', $data) && $data['unit'] !== null) {
            $object->setUnit($data['unit']);
        }
        elseif (\array_key_exists('unit', $data) && $data['unit'] === null) {
            $object->setUnit(null);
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
            throw new \MessageBird\Exception\RequestValidationException('required field BillingSMSInboundRate.country_code missing');
        }
        $dataArray['country_code'] = $data->getCountryCode();
        if (!$data->isInitialized('mccMnc')) {
            throw new \MessageBird\Exception\RequestValidationException('required field BillingSMSInboundRate.mcc_mnc missing');
        }
        $dataArray['mcc_mnc'] = $data->getMccMnc();
        if (!$data->isInitialized('senderType')) {
            throw new \MessageBird\Exception\RequestValidationException('required field BillingSMSInboundRate.sender_type missing');
        }
        $dataArray['sender_type'] = $data->getSenderType();
        if (!$data->isInitialized('unit')) {
            throw new \MessageBird\Exception\RequestValidationException('required field BillingSMSInboundRate.unit missing');
        }
        $dataArray['unit'] = $data->getUnit();
        if (!$data->isInitialized('rate')) {
            throw new \MessageBird\Exception\RequestValidationException('required field BillingSMSInboundRate.rate missing');
        }
        $dataArray['rate'] = $this->normalizer->normalize($data->getRate(), 'json', $context);
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\MessageBird\Wire\Model\BillingSMSInboundRate::class => false];
    }
}
