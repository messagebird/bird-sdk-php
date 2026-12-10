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
class AMBPaymentAddressNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \MessageBird\Wire\Model\AMBPaymentAddress::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \MessageBird\Wire\Model\AMBPaymentAddress::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \MessageBird\Wire\Model\AMBPaymentAddress();
        if (null === $data || false === \is_array($data)) {
            return $object;
        }
        if (isset($data['$ref']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('lines', $data) && $data['lines'] !== null) {
            $values = [];
            foreach ($data['lines'] as $value) {
                $values[] = $value;
            }
            $object->setLines($values);
        }
        elseif (\array_key_exists('lines', $data) && $data['lines'] === null) {
            $object->setLines(null);
        }
        if (\array_key_exists('locality', $data) && $data['locality'] !== null) {
            $object->setLocality($data['locality']);
        }
        elseif (\array_key_exists('locality', $data) && $data['locality'] === null) {
            $object->setLocality(null);
        }
        if (\array_key_exists('sub_locality', $data) && $data['sub_locality'] !== null) {
            $object->setSubLocality($data['sub_locality']);
        }
        elseif (\array_key_exists('sub_locality', $data) && $data['sub_locality'] === null) {
            $object->setSubLocality(null);
        }
        if (\array_key_exists('administrative_area', $data) && $data['administrative_area'] !== null) {
            $object->setAdministrativeArea($data['administrative_area']);
        }
        elseif (\array_key_exists('administrative_area', $data) && $data['administrative_area'] === null) {
            $object->setAdministrativeArea(null);
        }
        if (\array_key_exists('sub_administrative_area', $data) && $data['sub_administrative_area'] !== null) {
            $object->setSubAdministrativeArea($data['sub_administrative_area']);
        }
        elseif (\array_key_exists('sub_administrative_area', $data) && $data['sub_administrative_area'] === null) {
            $object->setSubAdministrativeArea(null);
        }
        if (\array_key_exists('postal_code', $data) && $data['postal_code'] !== null) {
            $object->setPostalCode($data['postal_code']);
        }
        elseif (\array_key_exists('postal_code', $data) && $data['postal_code'] === null) {
            $object->setPostalCode(null);
        }
        if (\array_key_exists('country_code', $data) && $data['country_code'] !== null) {
            $object->setCountryCode($data['country_code']);
        }
        elseif (\array_key_exists('country_code', $data) && $data['country_code'] === null) {
            $object->setCountryCode(null);
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        if ($data->isInitialized('lines') && null !== $data->getLines()) {
            $values = [];
            foreach ($data->getLines() as $value) {
                $values[] = $value;
            }
            $dataArray['lines'] = $values;
        }
        if ($data->isInitialized('locality') && null !== $data->getLocality()) {
            $dataArray['locality'] = $data->getLocality();
        }
        if ($data->isInitialized('subLocality') && null !== $data->getSubLocality()) {
            $dataArray['sub_locality'] = $data->getSubLocality();
        }
        if ($data->isInitialized('administrativeArea') && null !== $data->getAdministrativeArea()) {
            $dataArray['administrative_area'] = $data->getAdministrativeArea();
        }
        if ($data->isInitialized('subAdministrativeArea') && null !== $data->getSubAdministrativeArea()) {
            $dataArray['sub_administrative_area'] = $data->getSubAdministrativeArea();
        }
        if ($data->isInitialized('postalCode') && null !== $data->getPostalCode()) {
            $dataArray['postal_code'] = $data->getPostalCode();
        }
        if ($data->isInitialized('countryCode') && null !== $data->getCountryCode()) {
            $dataArray['country_code'] = $data->getCountryCode();
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\MessageBird\Wire\Model\AMBPaymentAddress::class => false];
    }
}
