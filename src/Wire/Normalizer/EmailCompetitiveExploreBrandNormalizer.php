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
class EmailCompetitiveExploreBrandNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \MessageBird\Wire\Model\EmailCompetitiveExploreBrand::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \MessageBird\Wire\Model\EmailCompetitiveExploreBrand::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \MessageBird\Wire\Model\EmailCompetitiveExploreBrand();
        if (null === $data || false === \is_array($data)) {
            return $object;
        }
        if (isset($data['$ref']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('truncated', $data) && \is_int($data['truncated'])) {
            $data['truncated'] = (bool) $data['truncated'];
        }
        if (\array_key_exists('own_results_excluded', $data) && \is_int($data['own_results_excluded'])) {
            $data['own_results_excluded'] = (bool) $data['own_results_excluded'];
        }
        if (\array_key_exists('brand_id', $data) && $data['brand_id'] !== null) {
            $object->setBrandId($data['brand_id']);
        }
        elseif (\array_key_exists('brand_id', $data) && $data['brand_id'] === null) {
            $object->setBrandId(null);
        }
        if (\array_key_exists('domains', $data) && $data['domains'] !== null) {
            $values = [];
            foreach ($data['domains'] as $value) {
                $values[] = $this->denormalizer->denormalize($value, \MessageBird\Wire\Model\EmailCompetitiveExploreBrandDomain::class, 'json', $context);
            }
            $object->setDomains($values);
        }
        elseif (\array_key_exists('domains', $data) && $data['domains'] === null) {
            $object->setDomains(null);
        }
        if (\array_key_exists('truncated', $data) && $data['truncated'] !== null) {
            $object->setTruncated($data['truncated']);
        }
        elseif (\array_key_exists('truncated', $data) && $data['truncated'] === null) {
            $object->setTruncated(null);
        }
        if (\array_key_exists('own_results_excluded', $data) && $data['own_results_excluded'] !== null) {
            $object->setOwnResultsExcluded($data['own_results_excluded']);
        }
        elseif (\array_key_exists('own_results_excluded', $data) && $data['own_results_excluded'] === null) {
            $object->setOwnResultsExcluded(null);
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        if (!$data->isInitialized('brandId')) {
            throw new \MessageBird\Exception\RequestValidationException('required field EmailCompetitiveExploreBrand.brand_id missing');
        }
        $dataArray['brand_id'] = $data->getBrandId();
        if (!$data->isInitialized('domains')) {
            throw new \MessageBird\Exception\RequestValidationException('required field EmailCompetitiveExploreBrand.domains missing');
        }
        $values = [];
        foreach ($data->getDomains() as $value) {
            $values[] = $this->normalizer->normalize($value, 'json', $context);
        }
        $dataArray['domains'] = $values;
        if (!$data->isInitialized('truncated')) {
            throw new \MessageBird\Exception\RequestValidationException('required field EmailCompetitiveExploreBrand.truncated missing');
        }
        $dataArray['truncated'] = $data->getTruncated();
        if (!$data->isInitialized('ownResultsExcluded')) {
            throw new \MessageBird\Exception\RequestValidationException('required field EmailCompetitiveExploreBrand.own_results_excluded missing');
        }
        $dataArray['own_results_excluded'] = $data->getOwnResultsExcluded();
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\MessageBird\Wire\Model\EmailCompetitiveExploreBrand::class => false];
    }
}
