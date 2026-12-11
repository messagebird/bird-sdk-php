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
class EmailCompetitiveDeclarationNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \MessageBird\Wire\Model\EmailCompetitiveDeclaration::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \MessageBird\Wire\Model\EmailCompetitiveDeclaration::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \MessageBird\Wire\Model\EmailCompetitiveDeclaration();
        if (null === $data || false === \is_array($data)) {
            return $object;
        }
        if (isset($data['$ref']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('status', $data) && $data['status'] !== null) {
            $object->setStatus($data['status']);
        }
        elseif (\array_key_exists('status', $data) && $data['status'] === null) {
            $object->setStatus(null);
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
        if (\array_key_exists('anchor_domain', $data) && $data['anchor_domain'] !== null) {
            $object->setAnchorDomain($data['anchor_domain']);
        }
        elseif (\array_key_exists('anchor_domain', $data) && $data['anchor_domain'] === null) {
            $object->setAnchorDomain(null);
        }
        if (\array_key_exists('declared_at', $data) && $data['declared_at'] !== null) {
            $object->setDeclaredAt(new \DateTime($data['declared_at']));
        }
        elseif (\array_key_exists('declared_at', $data) && $data['declared_at'] === null) {
            $object->setDeclaredAt(null);
        }
        if (\array_key_exists('refreshed_at', $data) && $data['refreshed_at'] !== null) {
            $object->setRefreshedAt(new \DateTime($data['refreshed_at']));
        }
        elseif (\array_key_exists('refreshed_at', $data) && $data['refreshed_at'] === null) {
            $object->setRefreshedAt(null);
        }
        if (\array_key_exists('refresh_issue', $data) && $data['refresh_issue'] !== null) {
            $object->setRefreshIssue($data['refresh_issue']);
        }
        elseif (\array_key_exists('refresh_issue', $data) && $data['refresh_issue'] === null) {
            $object->setRefreshIssue(null);
        }
        if (\array_key_exists('excluded_domains', $data) && $data['excluded_domains'] !== null) {
            $values = [];
            foreach ($data['excluded_domains'] as $value) {
                $values[] = $this->denormalizer->denormalize($value, \MessageBird\Wire\Model\EmailCompetitiveExcludedDomain::class, 'json', $context);
            }
            $object->setExcludedDomains($values);
        }
        elseif (\array_key_exists('excluded_domains', $data) && $data['excluded_domains'] === null) {
            $object->setExcludedDomains(null);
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
        if (!$data->isInitialized('status')) {
            throw new \MessageBird\Exception\RequestValidationException('required field EmailCompetitiveDeclaration.status missing');
        }
        $dataArray['status'] = $data->getStatus();
        if (!$data->isInitialized('companyId')) {
            throw new \MessageBird\Exception\RequestValidationException('required field EmailCompetitiveDeclaration.company_id missing');
        }
        $dataArray['company_id'] = $data->getCompanyId();
        if (!$data->isInitialized('companyName')) {
            throw new \MessageBird\Exception\RequestValidationException('required field EmailCompetitiveDeclaration.company_name missing');
        }
        $dataArray['company_name'] = $data->getCompanyName();
        if (!$data->isInitialized('anchorDomain')) {
            throw new \MessageBird\Exception\RequestValidationException('required field EmailCompetitiveDeclaration.anchor_domain missing');
        }
        $dataArray['anchor_domain'] = $data->getAnchorDomain();
        if (!$data->isInitialized('declaredAt')) {
            throw new \MessageBird\Exception\RequestValidationException('required field EmailCompetitiveDeclaration.declared_at missing');
        }
        $dataArray['declared_at'] = $data->getDeclaredAt()?->format('Y-m-d\TH:i:sP');
        if (!$data->isInitialized('refreshedAt')) {
            throw new \MessageBird\Exception\RequestValidationException('required field EmailCompetitiveDeclaration.refreshed_at missing');
        }
        $dataArray['refreshed_at'] = $data->getRefreshedAt()?->format('Y-m-d\TH:i:sP');
        if (!$data->isInitialized('refreshIssue')) {
            throw new \MessageBird\Exception\RequestValidationException('required field EmailCompetitiveDeclaration.refresh_issue missing');
        }
        $dataArray['refresh_issue'] = $data->getRefreshIssue();
        if (!$data->isInitialized('excludedDomains')) {
            throw new \MessageBird\Exception\RequestValidationException('required field EmailCompetitiveDeclaration.excluded_domains missing');
        }
        $values = [];
        foreach ($data->getExcludedDomains() as $value) {
            $values[] = $this->normalizer->normalize($value, 'json', $context);
        }
        $dataArray['excluded_domains'] = $values;
        if ($data->isInitialized('brands') && null !== $data->getBrands()) {
            $values_1 = [];
            foreach ($data->getBrands() as $value_1) {
                $values_1[] = $this->normalizer->normalize($value_1, 'json', $context);
            }
            $dataArray['brands'] = $values_1;
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\MessageBird\Wire\Model\EmailCompetitiveDeclaration::class => false];
    }
}
