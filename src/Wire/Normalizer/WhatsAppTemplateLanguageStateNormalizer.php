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
class WhatsAppTemplateLanguageStateNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \MessageBird\Wire\Model\WhatsAppTemplateLanguageState::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \MessageBird\Wire\Model\WhatsAppTemplateLanguageState::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \MessageBird\Wire\Model\WhatsAppTemplateLanguageState();
        if (null === $data || false === \is_array($data)) {
            return $object;
        }
        if (isset($data['$ref']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('status', $data) && $data['status'] !== null) {
            $object->setStatus($data['status']);
        }
        elseif (\array_key_exists('status', $data) && $data['status'] === null) {
            $object->setStatus(null);
        }
        if (\array_key_exists('quality', $data) && $data['quality'] !== null) {
            $object->setQuality($this->denormalizer->denormalize($data['quality'], \MessageBird\Wire\Model\WhatsAppTemplateQuality::class, 'json', $context));
        }
        elseif (\array_key_exists('quality', $data) && $data['quality'] === null) {
            $object->setQuality(null);
        }
        if (\array_key_exists('submitted_at', $data) && $data['submitted_at'] !== null) {
            $object->setSubmittedAt(new \DateTime($data['submitted_at']));
        }
        elseif (\array_key_exists('submitted_at', $data) && $data['submitted_at'] === null) {
            $object->setSubmittedAt(null);
        }
        if (\array_key_exists('editable_at', $data) && $data['editable_at'] !== null) {
            $object->setEditableAt(new \DateTime($data['editable_at']));
        }
        elseif (\array_key_exists('editable_at', $data) && $data['editable_at'] === null) {
            $object->setEditableAt(null);
        }
        if (\array_key_exists('whatsapp_manager_url', $data) && $data['whatsapp_manager_url'] !== null) {
            $object->setWhatsappManagerUrl($data['whatsapp_manager_url']);
        }
        elseif (\array_key_exists('whatsapp_manager_url', $data) && $data['whatsapp_manager_url'] === null) {
            $object->setWhatsappManagerUrl(null);
        }
        if (\array_key_exists('rejection', $data) && $data['rejection'] !== null) {
            $object->setRejection($this->denormalizer->denormalize($data['rejection'], \MessageBird\Wire\Model\WhatsAppTemplateLanguageStateRejection::class, 'json', $context));
        }
        elseif (\array_key_exists('rejection', $data) && $data['rejection'] === null) {
            $object->setRejection(null);
        }
        if (\array_key_exists('error', $data) && $data['error'] !== null) {
            $object->setError($this->denormalizer->denormalize($data['error'], \MessageBird\Wire\Model\WhatsAppTemplateLanguageStateError::class, 'json', $context));
        }
        elseif (\array_key_exists('error', $data) && $data['error'] === null) {
            $object->setError(null);
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        if ($data->isInitialized('status') && null !== $data->getStatus()) {
            $dataArray['status'] = $data->getStatus();
        }
        if ($data->isInitialized('quality') && null !== $data->getQuality()) {
            $dataArray['quality'] = $this->normalizer->normalize($data->getQuality(), 'json', $context);
        }
        if ($data->isInitialized('rejection') && null !== $data->getRejection()) {
            $dataArray['rejection'] = $this->normalizer->normalize($data->getRejection(), 'json', $context);
        }
        if ($data->isInitialized('error') && null !== $data->getError()) {
            $dataArray['error'] = $this->normalizer->normalize($data->getError(), 'json', $context);
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\MessageBird\Wire\Model\WhatsAppTemplateLanguageState::class => false];
    }
}
