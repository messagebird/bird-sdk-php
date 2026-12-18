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
class VoiceSIPUserCredentialIssueNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \MessageBird\Wire\Model\VoiceSIPUserCredentialIssue::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \MessageBird\Wire\Model\VoiceSIPUserCredentialIssue::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \MessageBird\Wire\Model\VoiceSIPUserCredentialIssue();
        if (null === $data || false === \is_array($data)) {
            return $object;
        }
        if (isset($data['$ref']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('type', $data) && $data['type'] !== null) {
            $object->setType($data['type']);
        }
        elseif (\array_key_exists('type', $data) && $data['type'] === null) {
            $object->setType(null);
        }
        if (\array_key_exists('trunk_id', $data) && $data['trunk_id'] !== null) {
            $object->setTrunkId($data['trunk_id']);
        }
        elseif (\array_key_exists('trunk_id', $data) && $data['trunk_id'] === null) {
            $object->setTrunkId(null);
        }
        if (\array_key_exists('signing_key_id', $data) && $data['signing_key_id'] !== null) {
            $object->setSigningKeyId($data['signing_key_id']);
        }
        elseif (\array_key_exists('signing_key_id', $data) && $data['signing_key_id'] === null) {
            $object->setSigningKeyId(null);
        }
        if (\array_key_exists('lifetime', $data) && $data['lifetime'] !== null) {
            $object->setLifetime($data['lifetime']);
        }
        elseif (\array_key_exists('lifetime', $data) && $data['lifetime'] === null) {
            $object->setLifetime(null);
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        if (!$data->isInitialized('type')) {
            throw new \MessageBird\Exception\RequestValidationException('required field VoiceSIPUserCredentialIssue.type missing');
        }
        $dataArray['type'] = $data->getType();
        if ($data->isInitialized('trunkId') && null !== $data->getTrunkId()) {
            $dataArray['trunk_id'] = $data->getTrunkId();
        }
        if ($data->isInitialized('signingKeyId') && null !== $data->getSigningKeyId()) {
            $dataArray['signing_key_id'] = $data->getSigningKeyId();
        }
        if ($data->isInitialized('lifetime') && null !== $data->getLifetime()) {
            $dataArray['lifetime'] = $data->getLifetime();
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\MessageBird\Wire\Model\VoiceSIPUserCredentialIssue::class => false];
    }
}
