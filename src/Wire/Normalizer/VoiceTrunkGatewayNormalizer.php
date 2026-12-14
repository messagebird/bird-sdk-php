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
class VoiceTrunkGatewayNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \MessageBird\Wire\Model\VoiceTrunkGateway::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \MessageBird\Wire\Model\VoiceTrunkGateway::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \MessageBird\Wire\Model\VoiceTrunkGateway();
        if (null === $data || false === \is_array($data)) {
            return $object;
        }
        if (isset($data['$ref']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('id', $data) && $data['id'] !== null) {
            $object->setId($data['id']);
            unset($data['id']);
        }
        elseif (\array_key_exists('id', $data) && $data['id'] === null) {
            $object->setId(null);
        }
        if (\array_key_exists('trunk_id', $data) && $data['trunk_id'] !== null) {
            $object->setTrunkId($data['trunk_id']);
            unset($data['trunk_id']);
        }
        elseif (\array_key_exists('trunk_id', $data) && $data['trunk_id'] === null) {
            $object->setTrunkId(null);
        }
        if (\array_key_exists('sip_uri', $data) && $data['sip_uri'] !== null) {
            $object->setSipUri($data['sip_uri']);
            unset($data['sip_uri']);
        }
        elseif (\array_key_exists('sip_uri', $data) && $data['sip_uri'] === null) {
            $object->setSipUri(null);
        }
        if (\array_key_exists('priority', $data) && $data['priority'] !== null) {
            $object->setPriority($data['priority']);
            unset($data['priority']);
        }
        elseif (\array_key_exists('priority', $data) && $data['priority'] === null) {
            $object->setPriority(null);
        }
        if (\array_key_exists('origination_format', $data) && $data['origination_format'] !== null) {
            $object->setOriginationFormat($data['origination_format']);
            unset($data['origination_format']);
        }
        elseif (\array_key_exists('origination_format', $data) && $data['origination_format'] === null) {
            $object->setOriginationFormat(null);
        }
        if (\array_key_exists('destination_format', $data) && $data['destination_format'] !== null) {
            $object->setDestinationFormat($data['destination_format']);
            unset($data['destination_format']);
        }
        elseif (\array_key_exists('destination_format', $data) && $data['destination_format'] === null) {
            $object->setDestinationFormat(null);
        }
        if (\array_key_exists('name', $data) && $data['name'] !== null) {
            $object->setName($data['name']);
            unset($data['name']);
        }
        elseif (\array_key_exists('name', $data) && $data['name'] === null) {
            $object->setName(null);
        }
        if (\array_key_exists('created_at', $data) && $data['created_at'] !== null) {
            $object->setCreatedAt(new \DateTime($data['created_at']));
            unset($data['created_at']);
        }
        elseif (\array_key_exists('created_at', $data) && $data['created_at'] === null) {
            $object->setCreatedAt(null);
        }
        if (\array_key_exists('updated_at', $data) && $data['updated_at'] !== null) {
            $object->setUpdatedAt(new \DateTime($data['updated_at']));
            unset($data['updated_at']);
        }
        elseif (\array_key_exists('updated_at', $data) && $data['updated_at'] === null) {
            $object->setUpdatedAt(null);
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
        if (!$data->isInitialized('id')) {
            throw new \MessageBird\Exception\RequestValidationException('required field VoiceTrunkGateway.id missing');
        }
        $dataArray['id'] = $data->getId();
        if (!$data->isInitialized('trunkId')) {
            throw new \MessageBird\Exception\RequestValidationException('required field VoiceTrunkGateway.trunk_id missing');
        }
        $dataArray['trunk_id'] = $data->getTrunkId();
        if (!$data->isInitialized('sipUri')) {
            throw new \MessageBird\Exception\RequestValidationException('required field VoiceTrunkGateway.sip_uri missing');
        }
        $dataArray['sip_uri'] = $data->getSipUri();
        if (!$data->isInitialized('priority')) {
            throw new \MessageBird\Exception\RequestValidationException('required field VoiceTrunkGateway.priority missing');
        }
        $dataArray['priority'] = $data->getPriority();
        if (!$data->isInitialized('originationFormat')) {
            throw new \MessageBird\Exception\RequestValidationException('required field VoiceTrunkGateway.origination_format missing');
        }
        $dataArray['origination_format'] = $data->getOriginationFormat();
        if (!$data->isInitialized('destinationFormat')) {
            throw new \MessageBird\Exception\RequestValidationException('required field VoiceTrunkGateway.destination_format missing');
        }
        $dataArray['destination_format'] = $data->getDestinationFormat();
        if ($data->isInitialized('name')) {
            $dataArray['name'] = $data->getName();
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
        return [\MessageBird\Wire\Model\VoiceTrunkGateway::class => false];
    }
}
