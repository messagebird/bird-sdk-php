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
class EmailCompetitiveExploreDomainResearchNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \MessageBird\Wire\Model\EmailCompetitiveExploreDomainResearch::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \MessageBird\Wire\Model\EmailCompetitiveExploreDomainResearch::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \MessageBird\Wire\Model\EmailCompetitiveExploreDomainResearch();
        if (null === $data || false === \is_array($data)) {
            return $object;
        }
        if (isset($data['$ref']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('own_results_excluded', $data) && \is_int($data['own_results_excluded'])) {
            $data['own_results_excluded'] = (bool) $data['own_results_excluded'];
        }
        if (\array_key_exists('replayed', $data) && \is_int($data['replayed'])) {
            $data['replayed'] = (bool) $data['replayed'];
        }
        if (\array_key_exists('period', $data) && $data['period'] !== null) {
            $object->setPeriod($this->denormalizer->denormalize($data['period'], \MessageBird\Wire\Model\EmailCompetitiveExplorePeriod::class, 'json', $context));
            unset($data['period']);
        }
        elseif (\array_key_exists('period', $data) && $data['period'] === null) {
            $object->setPeriod(null);
        }
        if (\array_key_exists('data', $data) && $data['data'] !== null) {
            $values = [];
            foreach ($data['data'] as $value) {
                $values[] = $this->denormalizer->denormalize($value, \MessageBird\Wire\Model\EmailCompetitiveExploreResearchRow::class, 'json', $context);
            }
            $object->setData($values);
            unset($data['data']);
        }
        elseif (\array_key_exists('data', $data) && $data['data'] === null) {
            $object->setData(null);
        }
        if (\array_key_exists('own_results_excluded', $data) && $data['own_results_excluded'] !== null) {
            $object->setOwnResultsExcluded($data['own_results_excluded']);
            unset($data['own_results_excluded']);
        }
        elseif (\array_key_exists('own_results_excluded', $data) && $data['own_results_excluded'] === null) {
            $object->setOwnResultsExcluded(null);
        }
        if (\array_key_exists('fetched_at', $data) && $data['fetched_at'] !== null) {
            $object->setFetchedAt(new \DateTime($data['fetched_at']));
            unset($data['fetched_at']);
        }
        elseif (\array_key_exists('fetched_at', $data) && $data['fetched_at'] === null) {
            $object->setFetchedAt(null);
        }
        if (\array_key_exists('replayed', $data) && $data['replayed'] !== null) {
            $object->setReplayed($data['replayed']);
            unset($data['replayed']);
        }
        elseif (\array_key_exists('replayed', $data) && $data['replayed'] === null) {
            $object->setReplayed(null);
        }
        if (\array_key_exists('cost', $data) && $data['cost'] !== null) {
            $object->setCost($this->denormalizer->denormalize($data['cost'], \MessageBird\Wire\Model\EmailCompetitiveCost::class, 'json', $context));
            unset($data['cost']);
        }
        elseif (\array_key_exists('cost', $data) && $data['cost'] === null) {
            $object->setCost(null);
        }
        foreach ($data as $key => $value_1) {
            if (preg_match('/.*/', (string) $key)) {
                $object[$key] = $value_1;
            }
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        if (!$data->isInitialized('data')) {
            throw new \MessageBird\Exception\RequestValidationException('required field EmailCompetitiveExploreDomainResearch.data missing');
        }
        $values = [];
        foreach ($data->getData() as $value) {
            $values[] = $this->normalizer->normalize($value, 'json', $context);
        }
        $dataArray['data'] = $values;
        if (!$data->isInitialized('ownResultsExcluded')) {
            throw new \MessageBird\Exception\RequestValidationException('required field EmailCompetitiveExploreDomainResearch.own_results_excluded missing');
        }
        $dataArray['own_results_excluded'] = $data->getOwnResultsExcluded();
        if (!$data->isInitialized('cost')) {
            throw new \MessageBird\Exception\RequestValidationException('required field EmailCompetitiveExploreDomainResearch.cost missing');
        }
        $dataArray['cost'] = $this->normalizer->normalize($data->getCost(), 'json', $context);
        foreach ($data as $key => $value_1) {
            if (preg_match('/.*/', (string) $key)) {
                $dataArray[$key] = $value_1;
            }
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\MessageBird\Wire\Model\EmailCompetitiveExploreDomainResearch::class => false];
    }
}
