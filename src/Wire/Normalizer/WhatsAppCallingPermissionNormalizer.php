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
class WhatsAppCallingPermissionNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \MessageBird\Wire\Model\WhatsAppCallingPermission::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \MessageBird\Wire\Model\WhatsAppCallingPermission::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \MessageBird\Wire\Model\WhatsAppCallingPermission();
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
        if (\array_key_exists('created_at', $data) && $data['created_at'] !== null) {
            $object->setCreatedAt(new \DateTime($data['created_at']));
            unset($data['created_at']);
        }
        elseif (\array_key_exists('created_at', $data) && $data['created_at'] === null) {
            $object->setCreatedAt(null);
        }
        if (\array_key_exists('updated_at', $data) && $data['updated_at'] !== null) {
            $object->setUpdatedAt(new \DateTime($data['updated_at']));
            unset($data['updated_at']);
        }
        elseif (\array_key_exists('updated_at', $data) && $data['updated_at'] === null) {
            $object->setUpdatedAt(null);
        }
        if (\array_key_exists('id', $data) && $data['id'] !== null) {
            $object->setId($data['id']);
            unset($data['id']);
        }
        elseif (\array_key_exists('id', $data) && $data['id'] === null) {
            $object->setId(null);
        }
        if (\array_key_exists('from', $data) && $data['from'] !== null) {
            $object->setFrom($data['from']);
            unset($data['from']);
        }
        elseif (\array_key_exists('from', $data) && $data['from'] === null) {
            $object->setFrom(null);
        }
        if (\array_key_exists('to', $data) && $data['to'] !== null) {
            $object->setTo($this->denormalizer->denormalize($data['to'], \MessageBird\Wire\Model\WhatsAppCallingPermissionTo::class, 'json', $context));
            unset($data['to']);
        }
        elseif (\array_key_exists('to', $data) && $data['to'] === null) {
            $object->setTo(null);
        }
        if (\array_key_exists('is_permanent', $data) && $data['is_permanent'] !== null) {
            $object->setIsPermanent($data['is_permanent']);
            unset($data['is_permanent']);
        }
        elseif (\array_key_exists('is_permanent', $data) && $data['is_permanent'] === null) {
            $object->setIsPermanent(null);
        }
        if (\array_key_exists('expires_at', $data) && $data['expires_at'] !== null) {
            $object->setExpiresAt(new \DateTime($data['expires_at']));
            unset($data['expires_at']);
        }
        elseif (\array_key_exists('expires_at', $data) && $data['expires_at'] === null) {
            $object->setExpiresAt(null);
        }
        if (\array_key_exists('request_message_id', $data) && $data['request_message_id'] !== null) {
            $object->setRequestMessageId($data['request_message_id']);
            unset($data['request_message_id']);
        }
        elseif (\array_key_exists('request_message_id', $data) && $data['request_message_id'] === null) {
            $object->setRequestMessageId(null);
        }
        if (\array_key_exists('reply_message_id', $data) && $data['reply_message_id'] !== null) {
            $object->setReplyMessageId($data['reply_message_id']);
            unset($data['reply_message_id']);
        }
        elseif (\array_key_exists('reply_message_id', $data) && $data['reply_message_id'] === null) {
            $object->setReplyMessageId(null);
        }
        foreach ($data as $key => $value) {
            if (preg_match('/.*/', (string) $key)) {
                $object[$key] = $value;
            }
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        if (!$data->isInitialized('id')) {
            throw new \MessageBird\Exception\RequestValidationException('required field WhatsAppCallingPermission.id missing');
        }
        $dataArray['id'] = $data->getId();
        if (!$data->isInitialized('from')) {
            throw new \MessageBird\Exception\RequestValidationException('required field WhatsAppCallingPermission.from missing');
        }
        $dataArray['from'] = $data->getFrom();
        if (!$data->isInitialized('to')) {
            throw new \MessageBird\Exception\RequestValidationException('required field WhatsAppCallingPermission.to missing');
        }
        $dataArray['to'] = $this->normalizer->normalize($data->getTo(), 'json', $context);
        if (!$data->isInitialized('isPermanent')) {
            throw new \MessageBird\Exception\RequestValidationException('required field WhatsAppCallingPermission.is_permanent missing');
        }
        $dataArray['is_permanent'] = $data->getIsPermanent();
        if (!$data->isInitialized('expiresAt')) {
            throw new \MessageBird\Exception\RequestValidationException('required field WhatsAppCallingPermission.expires_at missing');
        }
        $dataArray['expires_at'] = $data->getExpiresAt()?->format('Y-m-d\TH:i:sP');
        if (!$data->isInitialized('requestMessageId')) {
            throw new \MessageBird\Exception\RequestValidationException('required field WhatsAppCallingPermission.request_message_id missing');
        }
        $dataArray['request_message_id'] = $data->getRequestMessageId();
        if (!$data->isInitialized('replyMessageId')) {
            throw new \MessageBird\Exception\RequestValidationException('required field WhatsAppCallingPermission.reply_message_id missing');
        }
        $dataArray['reply_message_id'] = $data->getReplyMessageId();
        foreach ($data as $key => $value) {
            if (preg_match('/.*/', (string) $key)) {
                $dataArray[$key] = $value;
            }
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\MessageBird\Wire\Model\WhatsAppCallingPermission::class => false];
    }
}
