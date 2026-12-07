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
class WhatsAppInboundPostStatsPointNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \MessageBird\Wire\Model\WhatsAppInboundPostStatsPoint::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \MessageBird\Wire\Model\WhatsAppInboundPostStatsPoint::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \MessageBird\Wire\Model\WhatsAppInboundPostStatsPoint();
        if (null === $data || false === \is_array($data)) {
            return $object;
        }
        if (isset($data['$ref']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('post_id', $data) && $data['post_id'] !== null) {
            $object->setPostId($data['post_id']);
        }
        elseif (\array_key_exists('post_id', $data) && $data['post_id'] === null) {
            $object->setPostId(null);
        }
        if (\array_key_exists('headline', $data) && $data['headline'] !== null) {
            $object->setHeadline($data['headline']);
        }
        elseif (\array_key_exists('headline', $data) && $data['headline'] === null) {
            $object->setHeadline(null);
        }
        if (\array_key_exists('received', $data) && $data['received'] !== null) {
            $object->setReceived($data['received']);
        }
        elseif (\array_key_exists('received', $data) && $data['received'] === null) {
            $object->setReceived(null);
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        if (!$data->isInitialized('postId')) {
            throw new \MessageBird\Exception\RequestValidationException('required field WhatsAppInboundPostStatsPoint.post_id missing');
        }
        $dataArray['post_id'] = $data->getPostId();
        if ($data->isInitialized('headline') && null !== $data->getHeadline()) {
            $dataArray['headline'] = $data->getHeadline();
        }
        if (!$data->isInitialized('received')) {
            throw new \MessageBird\Exception\RequestValidationException('required field WhatsAppInboundPostStatsPoint.received missing');
        }
        $dataArray['received'] = $data->getReceived();
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\MessageBird\Wire\Model\WhatsAppInboundPostStatsPoint::class => false];
    }
}
