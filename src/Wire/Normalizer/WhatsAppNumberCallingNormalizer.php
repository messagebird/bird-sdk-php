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
class WhatsAppNumberCallingNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \MessageBird\Wire\Model\WhatsAppNumberCalling::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \MessageBird\Wire\Model\WhatsAppNumberCalling::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \MessageBird\Wire\Model\WhatsAppNumberCalling();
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
            $object->setCallButton($this->denormalizer->denormalize($data['call_button'], \MessageBird\Wire\Model\WhatsAppNumberCallButton::class, 'json', $context));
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
            $object->setCallHours($this->denormalizer->denormalize($data['call_hours'], \MessageBird\Wire\Model\WhatsAppNumberCallingCallHours::class, 'json', $context));
        }
        elseif (\array_key_exists('call_hours', $data) && $data['call_hours'] === null) {
            $object->setCallHours(null);
        }
        if (\array_key_exists('voice_number_id', $data) && $data['voice_number_id'] !== null) {
            $object->setVoiceNumberId($data['voice_number_id']);
        }
        elseif (\array_key_exists('voice_number_id', $data) && $data['voice_number_id'] === null) {
            $object->setVoiceNumberId(null);
        }
        if (\array_key_exists('restrictions', $data) && $data['restrictions'] !== null) {
            $values = [];
            foreach ($data['restrictions'] as $value) {
                $values[] = $this->denormalizer->denormalize($value, \MessageBird\Wire\Model\WhatsAppNumberCallingRestriction::class, 'json', $context);
            }
            $object->setRestrictions($values);
        }
        elseif (\array_key_exists('restrictions', $data) && $data['restrictions'] === null) {
            $object->setRestrictions(null);
        }
        if (\array_key_exists('permission_mode', $data) && $data['permission_mode'] !== null) {
            $object->setPermissionMode($data['permission_mode']);
        }
        elseif (\array_key_exists('permission_mode', $data) && $data['permission_mode'] === null) {
            $object->setPermissionMode(null);
        }
        if (\array_key_exists('call_quality_rating', $data) && $data['call_quality_rating'] !== null) {
            $object->setCallQualityRating($data['call_quality_rating']);
        }
        elseif (\array_key_exists('call_quality_rating', $data) && $data['call_quality_rating'] === null) {
            $object->setCallQualityRating(null);
        }
        if (\array_key_exists('call_limit', $data) && $data['call_limit'] !== null) {
            $object->setCallLimit($data['call_limit']);
        }
        elseif (\array_key_exists('call_limit', $data) && $data['call_limit'] === null) {
            $object->setCallLimit(null);
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        if (!$data->isInitialized('enabled')) {
            throw new \MessageBird\Exception\RequestValidationException('required field WhatsAppNumberCalling.enabled missing');
        }
        $dataArray['enabled'] = $data->getEnabled();
        if (!$data->isInitialized('callButton')) {
            throw new \MessageBird\Exception\RequestValidationException('required field WhatsAppNumberCalling.call_button missing');
        }
        $dataArray['call_button'] = $this->normalizer->normalize($data->getCallButton(), 'json', $context);
        if (!$data->isInitialized('callbackPermissionPrompt')) {
            throw new \MessageBird\Exception\RequestValidationException('required field WhatsAppNumberCalling.callback_permission_prompt missing');
        }
        $dataArray['callback_permission_prompt'] = $data->getCallbackPermissionPrompt();
        if (!$data->isInitialized('callHours')) {
            throw new \MessageBird\Exception\RequestValidationException('required field WhatsAppNumberCalling.call_hours missing');
        }
        $dataArray['call_hours'] = $this->normalizer->normalize($data->getCallHours(), 'json', $context);
        if (!$data->isInitialized('voiceNumberId')) {
            throw new \MessageBird\Exception\RequestValidationException('required field WhatsAppNumberCalling.voice_number_id missing');
        }
        $dataArray['voice_number_id'] = $data->getVoiceNumberId();
        if (!$data->isInitialized('restrictions')) {
            throw new \MessageBird\Exception\RequestValidationException('required field WhatsAppNumberCalling.restrictions missing');
        }
        $values = [];
        foreach ($data->getRestrictions() as $value) {
            $values[] = $this->normalizer->normalize($value, 'json', $context);
        }
        $dataArray['restrictions'] = $values;
        if (!$data->isInitialized('permissionMode')) {
            throw new \MessageBird\Exception\RequestValidationException('required field WhatsAppNumberCalling.permission_mode missing');
        }
        $dataArray['permission_mode'] = $data->getPermissionMode();
        if (!$data->isInitialized('callQualityRating')) {
            throw new \MessageBird\Exception\RequestValidationException('required field WhatsAppNumberCalling.call_quality_rating missing');
        }
        $dataArray['call_quality_rating'] = $data->getCallQualityRating();
        if (!$data->isInitialized('callLimit')) {
            throw new \MessageBird\Exception\RequestValidationException('required field WhatsAppNumberCalling.call_limit missing');
        }
        $dataArray['call_limit'] = $data->getCallLimit();
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\MessageBird\Wire\Model\WhatsAppNumberCalling::class => false];
    }
}
