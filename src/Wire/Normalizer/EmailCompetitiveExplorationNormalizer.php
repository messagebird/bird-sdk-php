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
class EmailCompetitiveExplorationNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \MessageBird\Wire\Model\EmailCompetitiveExploration::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \MessageBird\Wire\Model\EmailCompetitiveExploration::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \MessageBird\Wire\Model\EmailCompetitiveExploration();
        if (null === $data || false === \is_array($data)) {
            return $object;
        }
        if (isset($data['$ref']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('days_limit', $data) && $data['days_limit'] !== null) {
            $object->setDaysLimit($data['days_limit']);
        }
        elseif (\array_key_exists('days_limit', $data) && $data['days_limit'] === null) {
            $object->setDaysLimit(null);
        }
        if (\array_key_exists('history_days_max', $data) && $data['history_days_max'] !== null) {
            $object->setHistoryDaysMax($data['history_days_max']);
        }
        elseif (\array_key_exists('history_days_max', $data) && $data['history_days_max'] === null) {
            $object->setHistoryDaysMax(null);
        }
        if (\array_key_exists('targets', $data) && $data['targets'] !== null) {
            $values = [];
            foreach ($data['targets'] as $value) {
                $values[] = $this->denormalizer->denormalize($value, \MessageBird\Wire\Model\EmailCompetitiveExplorationTarget::class, 'json', $context);
            }
            $object->setTargets($values);
        }
        elseif (\array_key_exists('targets', $data) && $data['targets'] === null) {
            $object->setTargets(null);
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        if (!$data->isInitialized('daysLimit')) {
            throw new \MessageBird\Exception\RequestValidationException('required field EmailCompetitiveExploration.days_limit missing');
        }
        $dataArray['days_limit'] = $data->getDaysLimit();
        if (!$data->isInitialized('historyDaysMax')) {
            throw new \MessageBird\Exception\RequestValidationException('required field EmailCompetitiveExploration.history_days_max missing');
        }
        $dataArray['history_days_max'] = $data->getHistoryDaysMax();
        if (!$data->isInitialized('targets')) {
            throw new \MessageBird\Exception\RequestValidationException('required field EmailCompetitiveExploration.targets missing');
        }
        $values = [];
        foreach ($data->getTargets() as $value) {
            $values[] = $this->normalizer->normalize($value, 'json', $context);
        }
        $dataArray['targets'] = $values;
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\MessageBird\Wire\Model\EmailCompetitiveExploration::class => false];
    }
}
