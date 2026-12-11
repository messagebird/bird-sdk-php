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
class EmailCompetitiveDeclarationSuggestionNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \MessageBird\Wire\Model\EmailCompetitiveDeclarationSuggestion::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \MessageBird\Wire\Model\EmailCompetitiveDeclarationSuggestion::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \MessageBird\Wire\Model\EmailCompetitiveDeclarationSuggestion();
        if (null === $data || false === \is_array($data)) {
            return $object;
        }
        if (isset($data['$ref']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('company_id', $data) && $data['company_id'] !== null) {
            $object->setCompanyId($data['company_id']);
        }
        elseif (\array_key_exists('company_id', $data) && $data['company_id'] === null) {
            $object->setCompanyId(null);
        }
        if (\array_key_exists('company_name', $data) && $data['company_name'] !== null) {
            $object->setCompanyName($data['company_name']);
        }
        elseif (\array_key_exists('company_name', $data) && $data['company_name'] === null) {
            $object->setCompanyName(null);
        }
        if (\array_key_exists('anchor_domains', $data) && $data['anchor_domains'] !== null) {
            $values = [];
            foreach ($data['anchor_domains'] as $value) {
                $values[] = $value;
            }
            $object->setAnchorDomains($values);
        }
        elseif (\array_key_exists('anchor_domains', $data) && $data['anchor_domains'] === null) {
            $object->setAnchorDomains(null);
        }
        if (\array_key_exists('brands', $data) && $data['brands'] !== null) {
            $values_1 = [];
            foreach ($data['brands'] as $value_1) {
                $values_1[] = $this->denormalizer->denormalize($value_1, \MessageBird\Wire\Model\EmailCompetitiveCompanyBrand::class, 'json', $context);
            }
            $object->setBrands($values_1);
        }
        elseif (\array_key_exists('brands', $data) && $data['brands'] === null) {
            $object->setBrands(null);
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        if (!$data->isInitialized('companyId')) {
            throw new \MessageBird\Exception\RequestValidationException('required field EmailCompetitiveDeclarationSuggestion.company_id missing');
        }
        $dataArray['company_id'] = $data->getCompanyId();
        if (!$data->isInitialized('companyName')) {
            throw new \MessageBird\Exception\RequestValidationException('required field EmailCompetitiveDeclarationSuggestion.company_name missing');
        }
        $dataArray['company_name'] = $data->getCompanyName();
        if (!$data->isInitialized('anchorDomains')) {
            throw new \MessageBird\Exception\RequestValidationException('required field EmailCompetitiveDeclarationSuggestion.anchor_domains missing');
        }
        $values = [];
        foreach ($data->getAnchorDomains() as $value) {
            $values[] = $value;
        }
        $dataArray['anchor_domains'] = $values;
        if (!$data->isInitialized('brands')) {
            throw new \MessageBird\Exception\RequestValidationException('required field EmailCompetitiveDeclarationSuggestion.brands missing');
        }
        $values_1 = [];
        foreach ($data->getBrands() as $value_1) {
            $values_1[] = $this->normalizer->normalize($value_1, 'json', $context);
        }
        $dataArray['brands'] = $values_1;
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\MessageBird\Wire\Model\EmailCompetitiveDeclarationSuggestion::class => false];
    }
}
