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
class EmailCompetitiveExploreResearchRequestNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \MessageBird\Wire\Model\EmailCompetitiveExploreResearchRequest::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \MessageBird\Wire\Model\EmailCompetitiveExploreResearchRequest::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \MessageBird\Wire\Model\EmailCompetitiveExploreResearchRequest();
        if (null === $data || false === \is_array($data)) {
            return $object;
        }
        if (isset($data['$ref']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('refresh', $data) && \is_int($data['refresh'])) {
            $data['refresh'] = (bool) $data['refresh'];
        }
        if (\array_key_exists('domains', $data) && $data['domains'] !== null) {
            $values = [];
            foreach ($data['domains'] as $value) {
                $values[] = $value;
            }
            $object->setDomains($values);
        }
        elseif (\array_key_exists('domains', $data) && $data['domains'] === null) {
            $object->setDomains(null);
        }
        if (\array_key_exists('refresh', $data) && $data['refresh'] !== null) {
            $object->setRefresh($data['refresh']);
        }
        elseif (\array_key_exists('refresh', $data) && $data['refresh'] === null) {
            $object->setRefresh(null);
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        if (!$data->isInitialized('domains')) {
            throw new \MessageBird\Exception\RequestValidationException('required field EmailCompetitiveExploreResearchRequest.domains missing');
        }
        $values = [];
        foreach ($data->getDomains() as $value) {
            $values[] = $value;
        }
        $dataArray['domains'] = $values;
        if ($data->isInitialized('refresh') && null !== $data->getRefresh()) {
            $dataArray['refresh'] = $data->getRefresh();
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\MessageBird\Wire\Model\EmailCompetitiveExploreResearchRequest::class => false];
    }
}
