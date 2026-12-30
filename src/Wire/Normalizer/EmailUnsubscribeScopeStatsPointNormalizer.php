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
class EmailUnsubscribeScopeStatsPointNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \MessageBird\Wire\Model\EmailUnsubscribeScopeStatsPoint::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \MessageBird\Wire\Model\EmailUnsubscribeScopeStatsPoint::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \MessageBird\Wire\Model\EmailUnsubscribeScopeStatsPoint();
        if (null === $data || false === \is_array($data)) {
            return $object;
        }
        if (isset($data['$ref']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('topic_archived', $data) && \is_int($data['topic_archived'])) {
            $data['topic_archived'] = (bool) $data['topic_archived'];
        }
        if (\array_key_exists('topic_id', $data) && $data['topic_id'] !== null) {
            $object->setTopicId($data['topic_id']);
        }
        elseif (\array_key_exists('topic_id', $data) && $data['topic_id'] === null) {
            $object->setTopicId(null);
        }
        if (\array_key_exists('topic_name', $data) && $data['topic_name'] !== null) {
            $object->setTopicName($data['topic_name']);
        }
        elseif (\array_key_exists('topic_name', $data) && $data['topic_name'] === null) {
            $object->setTopicName(null);
        }
        if (\array_key_exists('topic_archived', $data) && $data['topic_archived'] !== null) {
            $object->setTopicArchived($data['topic_archived']);
        }
        elseif (\array_key_exists('topic_archived', $data) && $data['topic_archived'] === null) {
            $object->setTopicArchived(null);
        }
        if (\array_key_exists('unsubscribes', $data) && $data['unsubscribes'] !== null) {
            $object->setUnsubscribes($data['unsubscribes']);
        }
        elseif (\array_key_exists('unsubscribes', $data) && $data['unsubscribes'] === null) {
            $object->setUnsubscribes(null);
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\MessageBird\Wire\Model\EmailUnsubscribeScopeStatsPoint::class => false];
    }
}
