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
class EmailInboxInsightsSeedTestCoverageNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \MessageBird\Wire\Model\EmailInboxInsightsSeedTestCoverage::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \MessageBird\Wire\Model\EmailInboxInsightsSeedTestCoverage::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \MessageBird\Wire\Model\EmailInboxInsightsSeedTestCoverage();
        if (null === $data || false === \is_array($data)) {
            return $object;
        }
        if (isset($data['$ref']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('resource', $data) && $data['resource'] !== null) {
            $object->setResource($data['resource']);
        }
        elseif (\array_key_exists('resource', $data) && $data['resource'] === null) {
            $object->setResource(null);
        }
        if (\array_key_exists('domain', $data) && $data['domain'] !== null) {
            $object->setDomain($data['domain']);
        }
        elseif (\array_key_exists('domain', $data) && $data['domain'] === null) {
            $object->setDomain(null);
        }
        if (\array_key_exists('seed_count', $data) && $data['seed_count'] !== null) {
            $object->setSeedCount($data['seed_count']);
        }
        elseif (\array_key_exists('seed_count', $data) && $data['seed_count'] === null) {
            $object->setSeedCount(null);
        }
        if (\array_key_exists('providers', $data) && $data['providers'] !== null) {
            $values = [];
            foreach ($data['providers'] as $value) {
                $values[] = $this->denormalizer->denormalize($value, \MessageBird\Wire\Model\EmailInboxInsightsSeedProviderCoverage::class, 'json', $context);
            }
            $object->setProviders($values);
        }
        elseif (\array_key_exists('providers', $data) && $data['providers'] === null) {
            $object->setProviders(null);
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        if (!$data->isInitialized('resource')) {
            throw new \MessageBird\Exception\RequestValidationException('required field EmailInboxInsightsSeedTestCoverage.resource missing');
        }
        $dataArray['resource'] = $data->getResource();
        if (!$data->isInitialized('domain')) {
            throw new \MessageBird\Exception\RequestValidationException('required field EmailInboxInsightsSeedTestCoverage.domain missing');
        }
        $dataArray['domain'] = $data->getDomain();
        if (!$data->isInitialized('seedCount')) {
            throw new \MessageBird\Exception\RequestValidationException('required field EmailInboxInsightsSeedTestCoverage.seed_count missing');
        }
        $dataArray['seed_count'] = $data->getSeedCount();
        if (!$data->isInitialized('providers')) {
            throw new \MessageBird\Exception\RequestValidationException('required field EmailInboxInsightsSeedTestCoverage.providers missing');
        }
        $values = [];
        foreach ($data->getProviders() as $value) {
            $values[] = $this->normalizer->normalize($value, 'json', $context);
        }
        $dataArray['providers'] = $values;
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\MessageBird\Wire\Model\EmailInboxInsightsSeedTestCoverage::class => false];
    }
}
