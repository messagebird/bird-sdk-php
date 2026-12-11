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
class EmailCompetitiveCompanyBrandNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \MessageBird\Wire\Model\EmailCompetitiveCompanyBrand::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \MessageBird\Wire\Model\EmailCompetitiveCompanyBrand::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \MessageBird\Wire\Model\EmailCompetitiveCompanyBrand();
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
        if (\array_key_exists('sending_domains', $data) && $data['sending_domains'] !== null) {
            $values = [];
            foreach ($data['sending_domains'] as $value) {
                $values[] = $value;
            }
            $object->setSendingDomains($values);
        }
        elseif (\array_key_exists('sending_domains', $data) && $data['sending_domains'] === null) {
            $object->setSendingDomains(null);
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        if (!$data->isInitialized('brandId')) {
            throw new \MessageBird\Exception\RequestValidationException('required field EmailCompetitiveCompanyBrand.brand_id missing');
        }
        $dataArray['brand_id'] = $data->getBrandId();
        if (!$data->isInitialized('name')) {
            throw new \MessageBird\Exception\RequestValidationException('required field EmailCompetitiveCompanyBrand.name missing');
        }
        $dataArray['name'] = $data->getName();
        if (!$data->isInitialized('sendingDomains')) {
            throw new \MessageBird\Exception\RequestValidationException('required field EmailCompetitiveCompanyBrand.sending_domains missing');
        }
        $values = [];
        foreach ($data->getSendingDomains() as $value) {
            $values[] = $value;
        }
        $dataArray['sending_domains'] = $values;
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\MessageBird\Wire\Model\EmailCompetitiveCompanyBrand::class => false];
    }
}
