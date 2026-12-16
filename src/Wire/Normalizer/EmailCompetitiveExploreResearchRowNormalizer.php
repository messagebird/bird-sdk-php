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
class EmailCompetitiveExploreResearchRowNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \MessageBird\Wire\Model\EmailCompetitiveExploreResearchRow::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \MessageBird\Wire\Model\EmailCompetitiveExploreResearchRow::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \MessageBird\Wire\Model\EmailCompetitiveExploreResearchRow();
        if (null === $data || false === \is_array($data)) {
            return $object;
        }
        if (isset($data['$ref']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('in_panel', $data) && \is_int($data['in_panel'])) {
            $data['in_panel'] = (bool) $data['in_panel'];
        }
        if (\array_key_exists('domain', $data) && $data['domain'] !== null) {
            $object->setDomain($data['domain']);
        }
        elseif (\array_key_exists('domain', $data) && $data['domain'] === null) {
            $object->setDomain(null);
        }
        if (\array_key_exists('in_panel', $data) && $data['in_panel'] !== null) {
            $object->setInPanel($data['in_panel']);
        }
        elseif (\array_key_exists('in_panel', $data) && $data['in_panel'] === null) {
            $object->setInPanel(null);
        }
        if (\array_key_exists('brands', $data) && $data['brands'] !== null) {
            $values = [];
            foreach ($data['brands'] as $value) {
                $values[] = $this->denormalizer->denormalize($value, \MessageBird\Wire\Model\EmailCompetitiveExploreResearchBrand::class, 'json', $context);
            }
            $object->setBrands($values);
        }
        elseif (\array_key_exists('brands', $data) && $data['brands'] === null) {
            $object->setBrands(null);
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        if (!$data->isInitialized('domain')) {
            throw new \MessageBird\Exception\RequestValidationException('required field EmailCompetitiveExploreResearchRow.domain missing');
        }
        $dataArray['domain'] = $data->getDomain();
        if (!$data->isInitialized('inPanel')) {
            throw new \MessageBird\Exception\RequestValidationException('required field EmailCompetitiveExploreResearchRow.in_panel missing');
        }
        $dataArray['in_panel'] = $data->getInPanel();
        if (!$data->isInitialized('brands')) {
            throw new \MessageBird\Exception\RequestValidationException('required field EmailCompetitiveExploreResearchRow.brands missing');
        }
        $values = [];
        foreach ($data->getBrands() as $value) {
            $values[] = $this->normalizer->normalize($value, 'json', $context);
        }
        $dataArray['brands'] = $values;
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\MessageBird\Wire\Model\EmailCompetitiveExploreResearchRow::class => false];
    }
}
