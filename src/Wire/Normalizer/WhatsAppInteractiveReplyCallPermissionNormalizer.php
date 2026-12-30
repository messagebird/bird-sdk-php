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
class WhatsAppInteractiveReplyCallPermissionNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \MessageBird\Wire\Model\WhatsAppInteractiveReplyCallPermission::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \MessageBird\Wire\Model\WhatsAppInteractiveReplyCallPermission::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \MessageBird\Wire\Model\WhatsAppInteractiveReplyCallPermission();
        if (null === $data || false === \is_array($data)) {
            return $object;
        }
        if (isset($data['$ref']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('is_permanent', $data) && \is_int($data['is_permanent'])) {
            $data['is_permanent'] = (bool) $data['is_permanent'];
        }
        if (\array_key_exists('response', $data) && $data['response'] !== null) {
            $object->setResponse($data['response']);
        }
        elseif (\array_key_exists('response', $data) && $data['response'] === null) {
            $object->setResponse(null);
        }
        if (\array_key_exists('is_permanent', $data) && $data['is_permanent'] !== null) {
            $object->setIsPermanent($data['is_permanent']);
        }
        elseif (\array_key_exists('is_permanent', $data) && $data['is_permanent'] === null) {
            $object->setIsPermanent(null);
        }
        if (\array_key_exists('expires_at', $data) && $data['expires_at'] !== null) {
            $object->setExpiresAt(new \DateTime($data['expires_at']));
        }
        elseif (\array_key_exists('expires_at', $data) && $data['expires_at'] === null) {
            $object->setExpiresAt(null);
        }
        if (\array_key_exists('source', $data) && $data['source'] !== null) {
            $object->setSource($data['source']);
        }
        elseif (\array_key_exists('source', $data) && $data['source'] === null) {
            $object->setSource(null);
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        if (!$data->isInitialized('response')) {
            throw new \MessageBird\Exception\RequestValidationException('required field WhatsAppInteractiveReplyCallPermission.response missing');
        }
        $dataArray['response'] = $data->getResponse();
        if ($data->isInitialized('isPermanent') && null !== $data->getIsPermanent()) {
            $dataArray['is_permanent'] = $data->getIsPermanent();
        }
        if ($data->isInitialized('expiresAt') && null !== $data->getExpiresAt()) {
            $dataArray['expires_at'] = $data->getExpiresAt()->format('Y-m-d\TH:i:sP');
        }
        if (!$data->isInitialized('source')) {
            throw new \MessageBird\Exception\RequestValidationException('required field WhatsAppInteractiveReplyCallPermission.source missing');
        }
        $dataArray['source'] = $data->getSource();
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\MessageBird\Wire\Model\WhatsAppInteractiveReplyCallPermission::class => false];
    }
}
