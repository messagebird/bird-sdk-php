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
class EmailCompetitiveExploreEntitiesNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \MessageBird\Wire\Model\EmailCompetitiveExploreEntities::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \MessageBird\Wire\Model\EmailCompetitiveExploreEntities::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \MessageBird\Wire\Model\EmailCompetitiveExploreEntities();
        if (null === $data || false === \is_array($data)) {
            return $object;
        }
        if (isset($data['$ref']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('brands', $data) && $data['brands'] !== null) {
            $values = [];
            foreach ($data['brands'] as $value) {
                $values[] = $this->denormalizer->denormalize($value, \MessageBird\Wire\Model\EmailCompetitiveExploreBrandRef::class, 'json', $context);
            }
            $object->setBrands($values);
        }
        elseif (\array_key_exists('brands', $data) && $data['brands'] === null) {
            $object->setBrands(null);
        }
        if (\array_key_exists('companies', $data) && $data['companies'] !== null) {
            $values_1 = [];
            foreach ($data['companies'] as $value_1) {
                $values_1[] = $this->denormalizer->denormalize($value_1, \MessageBird\Wire\Model\EmailCompetitiveExploreCompanyRef::class, 'json', $context);
            }
            $object->setCompanies($values_1);
        }
        elseif (\array_key_exists('companies', $data) && $data['companies'] === null) {
            $object->setCompanies(null);
        }
        if (\array_key_exists('esps', $data) && $data['esps'] !== null) {
            $values_2 = [];
            foreach ($data['esps'] as $value_2) {
                $values_2[] = $this->denormalizer->denormalize($value_2, \MessageBird\Wire\Model\EmailCompetitiveExploreEspRef::class, 'json', $context);
            }
            $object->setEsps($values_2);
        }
        elseif (\array_key_exists('esps', $data) && $data['esps'] === null) {
            $object->setEsps(null);
        }
        if (\array_key_exists('industries', $data) && $data['industries'] !== null) {
            $values_3 = [];
            foreach ($data['industries'] as $value_3) {
                $values_3[] = $this->denormalizer->denormalize($value_3, \MessageBird\Wire\Model\EmailCompetitiveExploreIndustryRef::class, 'json', $context);
            }
            $object->setIndustries($values_3);
        }
        elseif (\array_key_exists('industries', $data) && $data['industries'] === null) {
            $object->setIndustries(null);
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        if (!$data->isInitialized('brands')) {
            throw new \MessageBird\Exception\RequestValidationException('required field EmailCompetitiveExploreEntities.brands missing');
        }
        $values = [];
        foreach ($data->getBrands() as $value) {
            $values[] = $this->normalizer->normalize($value, 'json', $context);
        }
        $dataArray['brands'] = $values;
        if (!$data->isInitialized('companies')) {
            throw new \MessageBird\Exception\RequestValidationException('required field EmailCompetitiveExploreEntities.companies missing');
        }
        $values_1 = [];
        foreach ($data->getCompanies() as $value_1) {
            $values_1[] = $this->normalizer->normalize($value_1, 'json', $context);
        }
        $dataArray['companies'] = $values_1;
        if (!$data->isInitialized('esps')) {
            throw new \MessageBird\Exception\RequestValidationException('required field EmailCompetitiveExploreEntities.esps missing');
        }
        $values_2 = [];
        foreach ($data->getEsps() as $value_2) {
            $values_2[] = $this->normalizer->normalize($value_2, 'json', $context);
        }
        $dataArray['esps'] = $values_2;
        if (!$data->isInitialized('industries')) {
            throw new \MessageBird\Exception\RequestValidationException('required field EmailCompetitiveExploreEntities.industries missing');
        }
        $values_3 = [];
        foreach ($data->getIndustries() as $value_3) {
            $values_3[] = $this->normalizer->normalize($value_3, 'json', $context);
        }
        $dataArray['industries'] = $values_3;
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\MessageBird\Wire\Model\EmailCompetitiveExploreEntities::class => false];
    }
}
