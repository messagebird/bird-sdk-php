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
class EmailCompetitiveExploreResearchBrandNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \MessageBird\Wire\Model\EmailCompetitiveExploreResearchBrand::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \MessageBird\Wire\Model\EmailCompetitiveExploreResearchBrand::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \MessageBird\Wire\Model\EmailCompetitiveExploreResearchBrand();
        if (null === $data || false === \is_array($data)) {
            return $object;
        }
        if (isset($data['$ref']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('brand_id', $data) && $data['brand_id'] !== null) {
            $object->setBrandId($data['brand_id']);
        }
        elseif (\array_key_exists('brand_id', $data) && $data['brand_id'] === null) {
            $object->setBrandId(null);
        }
        if (\array_key_exists('name', $data) && $data['name'] !== null) {
            $object->setName($data['name']);
        }
        elseif (\array_key_exists('name', $data) && $data['name'] === null) {
            $object->setName(null);
        }
        if (\array_key_exists('projected_volume_average', $data) && $data['projected_volume_average'] !== null) {
            $object->setProjectedVolumeAverage($data['projected_volume_average']);
        }
        elseif (\array_key_exists('projected_volume_average', $data) && $data['projected_volume_average'] === null) {
            $object->setProjectedVolumeAverage(null);
        }
        if (\array_key_exists('esps', $data) && $data['esps'] !== null) {
            $values = [];
            foreach ($data['esps'] as $value) {
                $values[] = $this->denormalizer->denormalize($value, \MessageBird\Wire\Model\EmailCompetitiveExploreEspRef::class, 'json', $context);
            }
            $object->setEsps($values);
        }
        elseif (\array_key_exists('esps', $data) && $data['esps'] === null) {
            $object->setEsps(null);
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        if (!$data->isInitialized('brandId')) {
            throw new \MessageBird\Exception\RequestValidationException('required field EmailCompetitiveExploreResearchBrand.brand_id missing');
        }
        $dataArray['brand_id'] = $data->getBrandId();
        if (!$data->isInitialized('name')) {
            throw new \MessageBird\Exception\RequestValidationException('required field EmailCompetitiveExploreResearchBrand.name missing');
        }
        $dataArray['name'] = $data->getName();
        if (!$data->isInitialized('projectedVolumeAverage')) {
            throw new \MessageBird\Exception\RequestValidationException('required field EmailCompetitiveExploreResearchBrand.projected_volume_average missing');
        }
        $dataArray['projected_volume_average'] = $data->getProjectedVolumeAverage();
        if (!$data->isInitialized('esps')) {
            throw new \MessageBird\Exception\RequestValidationException('required field EmailCompetitiveExploreResearchBrand.esps missing');
        }
        $values = [];
        foreach ($data->getEsps() as $value) {
            $values[] = $this->normalizer->normalize($value, 'json', $context);
        }
        $dataArray['esps'] = $values;
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\MessageBird\Wire\Model\EmailCompetitiveExploreResearchBrand::class => false];
    }
}
