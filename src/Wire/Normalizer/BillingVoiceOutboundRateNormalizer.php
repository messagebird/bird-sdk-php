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
class BillingVoiceOutboundRateNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \MessageBird\Wire\Model\BillingVoiceOutboundRate::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \MessageBird\Wire\Model\BillingVoiceOutboundRate::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \MessageBird\Wire\Model\BillingVoiceOutboundRate();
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
        if (\array_key_exists('breakout_code', $data) && $data['breakout_code'] !== null) {
            $object->setBreakoutCode($data['breakout_code']);
        }
        elseif (\array_key_exists('breakout_code', $data) && $data['breakout_code'] === null) {
            $object->setBreakoutCode(null);
        }
        if (\array_key_exists('line_type', $data) && $data['line_type'] !== null) {
            $object->setLineType($data['line_type']);
        }
        elseif (\array_key_exists('line_type', $data) && $data['line_type'] === null) {
            $object->setLineType(null);
        }
        if (\array_key_exists('call_zone', $data) && $data['call_zone'] !== null) {
            $object->setCallZone($data['call_zone']);
        }
        elseif (\array_key_exists('call_zone', $data) && $data['call_zone'] === null) {
            $object->setCallZone(null);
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
        if (\array_key_exists('breakout_codes_version', $data) && $data['breakout_codes_version'] !== null) {
            $object->setBreakoutCodesVersion($data['breakout_codes_version']);
        }
        elseif (\array_key_exists('breakout_codes_version', $data) && $data['breakout_codes_version'] === null) {
            $object->setBreakoutCodesVersion(null);
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        if (!$data->isInitialized('countryCode')) {
            throw new \MessageBird\Exception\RequestValidationException('required field BillingVoiceOutboundRate.country_code missing');
        }
        $dataArray['country_code'] = $data->getCountryCode();
        if (!$data->isInitialized('breakoutCode')) {
            throw new \MessageBird\Exception\RequestValidationException('required field BillingVoiceOutboundRate.breakout_code missing');
        }
        $dataArray['breakout_code'] = $data->getBreakoutCode();
        if (!$data->isInitialized('lineType')) {
            throw new \MessageBird\Exception\RequestValidationException('required field BillingVoiceOutboundRate.line_type missing');
        }
        $dataArray['line_type'] = $data->getLineType();
        if (!$data->isInitialized('callZone')) {
            throw new \MessageBird\Exception\RequestValidationException('required field BillingVoiceOutboundRate.call_zone missing');
        }
        $dataArray['call_zone'] = $data->getCallZone();
        if (!$data->isInitialized('unit')) {
            throw new \MessageBird\Exception\RequestValidationException('required field BillingVoiceOutboundRate.unit missing');
        }
        $dataArray['unit'] = $data->getUnit();
        if (!$data->isInitialized('increment')) {
            throw new \MessageBird\Exception\RequestValidationException('required field BillingVoiceOutboundRate.increment missing');
        }
        $dataArray['increment'] = $data->getIncrement();
        if (!$data->isInitialized('rate')) {
            throw new \MessageBird\Exception\RequestValidationException('required field BillingVoiceOutboundRate.rate missing');
        }
        $dataArray['rate'] = $this->normalizer->normalize($data->getRate(), 'json', $context);
        if (!$data->isInitialized('breakoutCodesVersion')) {
            throw new \MessageBird\Exception\RequestValidationException('required field BillingVoiceOutboundRate.breakout_codes_version missing');
        }
        $dataArray['breakout_codes_version'] = $data->getBreakoutCodesVersion();
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\MessageBird\Wire\Model\BillingVoiceOutboundRate::class => false];
    }
}
