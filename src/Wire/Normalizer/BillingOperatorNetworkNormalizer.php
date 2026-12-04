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
class BillingOperatorNetworkNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \MessageBird\Wire\Model\BillingOperatorNetwork::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \MessageBird\Wire\Model\BillingOperatorNetwork::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \MessageBird\Wire\Model\BillingOperatorNetwork();
        if (null === $data || false === \is_array($data)) {
            return $object;
        }
        if (isset($data['$ref']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('mcc_mnc', $data) && $data['mcc_mnc'] !== null) {
            $object->setMccMnc($data['mcc_mnc']);
        }
        elseif (\array_key_exists('mcc_mnc', $data) && $data['mcc_mnc'] === null) {
            $object->setMccMnc(null);
        }
        if (\array_key_exists('operator', $data) && $data['operator'] !== null) {
            $object->setOperator($data['operator']);
        }
        elseif (\array_key_exists('operator', $data) && $data['operator'] === null) {
            $object->setOperator(null);
        }
        if (\array_key_exists('name', $data) && $data['name'] !== null) {
            $object->setName($data['name']);
        }
        elseif (\array_key_exists('name', $data) && $data['name'] === null) {
            $object->setName(null);
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        if (!$data->isInitialized('mccMnc')) {
            throw new \MessageBird\Exception\RequestValidationException('required field BillingOperatorNetwork.mcc_mnc missing');
        }
        $dataArray['mcc_mnc'] = $data->getMccMnc();
        if (!$data->isInitialized('operator')) {
            throw new \MessageBird\Exception\RequestValidationException('required field BillingOperatorNetwork.operator missing');
        }
        $dataArray['operator'] = $data->getOperator();
        if (!$data->isInitialized('name')) {
            throw new \MessageBird\Exception\RequestValidationException('required field BillingOperatorNetwork.name missing');
        }
        $dataArray['name'] = $data->getName();
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\MessageBird\Wire\Model\BillingOperatorNetwork::class => false];
    }
}
