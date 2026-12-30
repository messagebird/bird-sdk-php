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
class WhatsAppNumberCallingUpdateNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \MessageBird\Wire\Model\WhatsAppNumberCallingUpdate::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \MessageBird\Wire\Model\WhatsAppNumberCallingUpdate::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \MessageBird\Wire\Model\WhatsAppNumberCallingUpdate();
        if (null === $data || false === \is_array($data)) {
            return $object;
        }
        if (isset($data['$ref']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('enabled', $data) && \is_int($data['enabled'])) {
            $data['enabled'] = (bool) $data['enabled'];
        }
        if (\array_key_exists('callback_permission_prompt', $data) && \is_int($data['callback_permission_prompt'])) {
            $data['callback_permission_prompt'] = (bool) $data['callback_permission_prompt'];
        }
        if (\array_key_exists('enabled', $data) && $data['enabled'] !== null) {
            $object->setEnabled($data['enabled']);
        }
        elseif (\array_key_exists('enabled', $data) && $data['enabled'] === null) {
            $object->setEnabled(null);
        }
        if (\array_key_exists('call_button', $data) && $data['call_button'] !== null) {
            $object->setCallButton($this->denormalizer->denormalize($data['call_button'], \MessageBird\Wire\Model\WhatsAppNumberCallingUpdateCallButton::class, 'json', $context));
        }
        elseif (\array_key_exists('call_button', $data) && $data['call_button'] === null) {
            $object->setCallButton(null);
        }
        if (\array_key_exists('callback_permission_prompt', $data) && $data['callback_permission_prompt'] !== null) {
            $object->setCallbackPermissionPrompt($data['callback_permission_prompt']);
        }
        elseif (\array_key_exists('callback_permission_prompt', $data) && $data['callback_permission_prompt'] === null) {
            $object->setCallbackPermissionPrompt(null);
        }
        if (\array_key_exists('call_hours', $data) && $data['call_hours'] !== null) {
            $object->setCallHours($this->denormalizer->denormalize($data['call_hours'], \MessageBird\Wire\Model\WhatsAppNumberCallingUpdateCallHours::class, 'json', $context));
        }
        elseif (\array_key_exists('call_hours', $data) && $data['call_hours'] === null) {
            $object->setCallHours(null);
        }
        if (\array_key_exists('permission_mode', $data) && $data['permission_mode'] !== null) {
            $object->setPermissionMode($data['permission_mode']);
        }
        elseif (\array_key_exists('permission_mode', $data) && $data['permission_mode'] === null) {
            $object->setPermissionMode(null);
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        if ($data->isInitialized('enabled') && null !== $data->getEnabled()) {
            $dataArray['enabled'] = $data->getEnabled();
        }
        if ($data->isInitialized('callButton') && null !== $data->getCallButton()) {
            $dataArray['call_button'] = $this->normalizer->normalize($data->getCallButton(), 'json', $context);
        }
        if ($data->isInitialized('callbackPermissionPrompt') && null !== $data->getCallbackPermissionPrompt()) {
            $dataArray['callback_permission_prompt'] = $data->getCallbackPermissionPrompt();
        }
        if ($data->isInitialized('callHours')) {
            $dataArray['call_hours'] = $this->normalizer->normalize($data->getCallHours(), 'json', $context);
        }
        if ($data->isInitialized('permissionMode') && null !== $data->getPermissionMode()) {
            $dataArray['permission_mode'] = $data->getPermissionMode();
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\MessageBird\Wire\Model\WhatsAppNumberCallingUpdate::class => false];
    }
}
