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
class EmailCompetitiveExploreMeasuresNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \MessageBird\Wire\Model\EmailCompetitiveExploreMeasures::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \MessageBird\Wire\Model\EmailCompetitiveExploreMeasures::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \MessageBird\Wire\Model\EmailCompetitiveExploreMeasures();
        if (null === $data || false === \is_array($data)) {
            return $object;
        }
        if (isset($data['$ref']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('replayed', $data) && \is_int($data['replayed'])) {
            $data['replayed'] = (bool) $data['replayed'];
        }
        if (\array_key_exists('domain', $data) && $data['domain'] !== null) {
            $object->setDomain($data['domain']);
        }
        elseif (\array_key_exists('domain', $data) && $data['domain'] === null) {
            $object->setDomain(null);
        }
        if (\array_key_exists('period', $data) && $data['period'] !== null) {
            $object->setPeriod($this->denormalizer->denormalize($data['period'], \MessageBird\Wire\Model\EmailCompetitiveExplorePeriod::class, 'json', $context));
        }
        elseif (\array_key_exists('period', $data) && $data['period'] === null) {
            $object->setPeriod(null);
        }
        if (\array_key_exists('volume', $data) && $data['volume'] !== null) {
            $object->setVolume($this->denormalizer->denormalize($data['volume'], \MessageBird\Wire\Model\EmailCompetitiveExploreVolume::class, 'json', $context));
        }
        elseif (\array_key_exists('volume', $data) && $data['volume'] === null) {
            $object->setVolume(null);
        }
        if (\array_key_exists('placement', $data) && $data['placement'] !== null) {
            $object->setPlacement($this->denormalizer->denormalize($data['placement'], \MessageBird\Wire\Model\EmailCompetitiveExplorePlacement::class, 'json', $context));
        }
        elseif (\array_key_exists('placement', $data) && $data['placement'] === null) {
            $object->setPlacement(null);
        }
        if (\array_key_exists('cadence', $data) && $data['cadence'] !== null) {
            $object->setCadence($this->denormalizer->denormalize($data['cadence'], \MessageBird\Wire\Model\EmailCompetitiveExploreCadence::class, 'json', $context));
        }
        elseif (\array_key_exists('cadence', $data) && $data['cadence'] === null) {
            $object->setCadence(null);
        }
        if (\array_key_exists('read_rate', $data) && $data['read_rate'] !== null) {
            $object->setReadRate($this->denormalizer->denormalize($data['read_rate'], \MessageBird\Wire\Model\EmailCompetitiveExploreReadRate::class, 'json', $context));
        }
        elseif (\array_key_exists('read_rate', $data) && $data['read_rate'] === null) {
            $object->setReadRate(null);
        }
        if (\array_key_exists('esp', $data) && $data['esp'] !== null) {
            $object->setEsp($this->denormalizer->denormalize($data['esp'], \MessageBird\Wire\Model\EmailCompetitiveExploreEsp::class, 'json', $context));
        }
        elseif (\array_key_exists('esp', $data) && $data['esp'] === null) {
            $object->setEsp(null);
        }
        if (\array_key_exists('fetched_at', $data) && $data['fetched_at'] !== null) {
            $object->setFetchedAt(new \DateTime($data['fetched_at']));
        }
        elseif (\array_key_exists('fetched_at', $data) && $data['fetched_at'] === null) {
            $object->setFetchedAt(null);
        }
        if (\array_key_exists('replayed', $data) && $data['replayed'] !== null) {
            $object->setReplayed($data['replayed']);
        }
        elseif (\array_key_exists('replayed', $data) && $data['replayed'] === null) {
            $object->setReplayed(null);
        }
        if (\array_key_exists('cost', $data) && $data['cost'] !== null) {
            $object->setCost($this->denormalizer->denormalize($data['cost'], \MessageBird\Wire\Model\EmailCompetitiveCost::class, 'json', $context));
        }
        elseif (\array_key_exists('cost', $data) && $data['cost'] === null) {
            $object->setCost(null);
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        if (!$data->isInitialized('cost')) {
            throw new \MessageBird\Exception\RequestValidationException('required field EmailCompetitiveExploreMeasures.cost missing');
        }
        $dataArray['cost'] = $this->normalizer->normalize($data->getCost(), 'json', $context);
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\MessageBird\Wire\Model\EmailCompetitiveExploreMeasures::class => false];
    }
}
