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
class EmailCompetitiveExplorationTargetNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \MessageBird\Wire\Model\EmailCompetitiveExplorationTarget::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \MessageBird\Wire\Model\EmailCompetitiveExplorationTarget::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \MessageBird\Wire\Model\EmailCompetitiveExplorationTarget();
        if (null === $data || false === \is_array($data)) {
            return $object;
        }
        if (isset($data['$ref']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('counts_new_day', $data) && \is_int($data['counts_new_day'])) {
            $data['counts_new_day'] = (bool) $data['counts_new_day'];
        }
        if (\array_key_exists('blocked', $data) && \is_int($data['blocked'])) {
            $data['blocked'] = (bool) $data['blocked'];
        }
        if (\array_key_exists('target', $data) && $data['target'] !== null) {
            $object->setTarget($data['target']);
        }
        elseif (\array_key_exists('target', $data) && $data['target'] === null) {
            $object->setTarget(null);
        }
        if (\array_key_exists('days_used', $data) && $data['days_used'] !== null) {
            $object->setDaysUsed($data['days_used']);
        }
        elseif (\array_key_exists('days_used', $data) && $data['days_used'] === null) {
            $object->setDaysUsed(null);
        }
        if (\array_key_exists('counts_new_day', $data) && $data['counts_new_day'] !== null) {
            $object->setCountsNewDay($data['counts_new_day']);
        }
        elseif (\array_key_exists('counts_new_day', $data) && $data['counts_new_day'] === null) {
            $object->setCountsNewDay(null);
        }
        if (\array_key_exists('blocked', $data) && $data['blocked'] !== null) {
            $object->setBlocked($data['blocked']);
        }
        elseif (\array_key_exists('blocked', $data) && $data['blocked'] === null) {
            $object->setBlocked(null);
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        if (!$data->isInitialized('target')) {
            throw new \MessageBird\Exception\RequestValidationException('required field EmailCompetitiveExplorationTarget.target missing');
        }
        $dataArray['target'] = $data->getTarget();
        if (!$data->isInitialized('daysUsed')) {
            throw new \MessageBird\Exception\RequestValidationException('required field EmailCompetitiveExplorationTarget.days_used missing');
        }
        $dataArray['days_used'] = $data->getDaysUsed();
        if (!$data->isInitialized('countsNewDay')) {
            throw new \MessageBird\Exception\RequestValidationException('required field EmailCompetitiveExplorationTarget.counts_new_day missing');
        }
        $dataArray['counts_new_day'] = $data->getCountsNewDay();
        if (!$data->isInitialized('blocked')) {
            throw new \MessageBird\Exception\RequestValidationException('required field EmailCompetitiveExplorationTarget.blocked missing');
        }
        $dataArray['blocked'] = $data->getBlocked();
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\MessageBird\Wire\Model\EmailCompetitiveExplorationTarget::class => false];
    }
}
