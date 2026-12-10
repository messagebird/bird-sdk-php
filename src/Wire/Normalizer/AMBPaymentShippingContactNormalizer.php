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
class AMBPaymentShippingContactNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \MessageBird\Wire\Model\AMBPaymentShippingContact::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \MessageBird\Wire\Model\AMBPaymentShippingContact::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \MessageBird\Wire\Model\AMBPaymentShippingContact();
        if (null === $data || false === \is_array($data)) {
            return $object;
        }
        if (isset($data['$ref']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('given_name', $data) && $data['given_name'] !== null) {
            $object->setGivenName($data['given_name']);
            unset($data['given_name']);
        }
        elseif (\array_key_exists('given_name', $data) && $data['given_name'] === null) {
            $object->setGivenName(null);
        }
        if (\array_key_exists('family_name', $data) && $data['family_name'] !== null) {
            $object->setFamilyName($data['family_name']);
            unset($data['family_name']);
        }
        elseif (\array_key_exists('family_name', $data) && $data['family_name'] === null) {
            $object->setFamilyName(null);
        }
        if (\array_key_exists('phonetic_given_name', $data) && $data['phonetic_given_name'] !== null) {
            $object->setPhoneticGivenName($data['phonetic_given_name']);
            unset($data['phonetic_given_name']);
        }
        elseif (\array_key_exists('phonetic_given_name', $data) && $data['phonetic_given_name'] === null) {
            $object->setPhoneticGivenName(null);
        }
        if (\array_key_exists('phonetic_family_name', $data) && $data['phonetic_family_name'] !== null) {
            $object->setPhoneticFamilyName($data['phonetic_family_name']);
            unset($data['phonetic_family_name']);
        }
        elseif (\array_key_exists('phonetic_family_name', $data) && $data['phonetic_family_name'] === null) {
            $object->setPhoneticFamilyName(null);
        }
        if (\array_key_exists('email', $data) && $data['email'] !== null) {
            $object->setEmail($data['email']);
            unset($data['email']);
        }
        elseif (\array_key_exists('email', $data) && $data['email'] === null) {
            $object->setEmail(null);
        }
        if (\array_key_exists('phone_number', $data) && $data['phone_number'] !== null) {
            $object->setPhoneNumber($data['phone_number']);
            unset($data['phone_number']);
        }
        elseif (\array_key_exists('phone_number', $data) && $data['phone_number'] === null) {
            $object->setPhoneNumber(null);
        }
        if (\array_key_exists('address', $data) && $data['address'] !== null) {
            $object->setAddress($this->denormalizer->denormalize($data['address'], \MessageBird\Wire\Model\AMBPaymentAddress::class, 'json', $context));
            unset($data['address']);
        }
        elseif (\array_key_exists('address', $data) && $data['address'] === null) {
            $object->setAddress(null);
        }
        foreach ($data as $key => $value) {
            if (preg_match('/.*/', (string) $key)) {
                $object[$key] = $value;
            }
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        if ($data->isInitialized('givenName') && null !== $data->getGivenName()) {
            $dataArray['given_name'] = $data->getGivenName();
        }
        if ($data->isInitialized('familyName') && null !== $data->getFamilyName()) {
            $dataArray['family_name'] = $data->getFamilyName();
        }
        if ($data->isInitialized('phoneticGivenName') && null !== $data->getPhoneticGivenName()) {
            $dataArray['phonetic_given_name'] = $data->getPhoneticGivenName();
        }
        if ($data->isInitialized('phoneticFamilyName') && null !== $data->getPhoneticFamilyName()) {
            $dataArray['phonetic_family_name'] = $data->getPhoneticFamilyName();
        }
        if ($data->isInitialized('email') && null !== $data->getEmail()) {
            $dataArray['email'] = $data->getEmail();
        }
        if ($data->isInitialized('phoneNumber') && null !== $data->getPhoneNumber()) {
            $dataArray['phone_number'] = $data->getPhoneNumber();
        }
        if ($data->isInitialized('address') && null !== $data->getAddress()) {
            $dataArray['address'] = $this->normalizer->normalize($data->getAddress(), 'json', $context);
        }
        foreach ($data as $key => $value) {
            if (preg_match('/.*/', (string) $key)) {
                $dataArray[$key] = $value;
            }
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\MessageBird\Wire\Model\AMBPaymentShippingContact::class => false];
    }
}
