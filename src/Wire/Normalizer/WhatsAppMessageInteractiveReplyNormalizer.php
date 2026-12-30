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
class WhatsAppMessageInteractiveReplyNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \MessageBird\Wire\Model\WhatsAppMessageInteractiveReply::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \MessageBird\Wire\Model\WhatsAppMessageInteractiveReply::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \MessageBird\Wire\Model\WhatsAppMessageInteractiveReply();
        if (null === $data || false === \is_array($data)) {
            return $object;
        }
        if (isset($data['$ref']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('type', $data) && $data['type'] !== null) {
            $object->setType($data['type']);
        }
        elseif (\array_key_exists('type', $data) && $data['type'] === null) {
            $object->setType(null);
        }
        if (\array_key_exists('button', $data) && $data['button'] !== null) {
            $object->setButton($this->denormalizer->denormalize($data['button'], \MessageBird\Wire\Model\WhatsAppInteractiveReplyButton::class, 'json', $context));
        }
        elseif (\array_key_exists('button', $data) && $data['button'] === null) {
            $object->setButton(null);
        }
        if (\array_key_exists('list', $data) && $data['list'] !== null) {
            $object->setList($this->denormalizer->denormalize($data['list'], \MessageBird\Wire\Model\WhatsAppInteractiveReplyList::class, 'json', $context));
        }
        elseif (\array_key_exists('list', $data) && $data['list'] === null) {
            $object->setList(null);
        }
        if (\array_key_exists('call_permission', $data) && $data['call_permission'] !== null) {
            $object->setCallPermission($this->denormalizer->denormalize($data['call_permission'], \MessageBird\Wire\Model\WhatsAppInteractiveReplyCallPermission::class, 'json', $context));
        }
        elseif (\array_key_exists('call_permission', $data) && $data['call_permission'] === null) {
            $object->setCallPermission(null);
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        if (!$data->isInitialized('type')) {
            throw new \MessageBird\Exception\RequestValidationException('required field WhatsAppMessageInteractiveReply.type missing');
        }
        $dataArray['type'] = $data->getType();
        if ($data->isInitialized('button') && null !== $data->getButton()) {
            $dataArray['button'] = $this->normalizer->normalize($data->getButton(), 'json', $context);
        }
        if ($data->isInitialized('list') && null !== $data->getList()) {
            $dataArray['list'] = $this->normalizer->normalize($data->getList(), 'json', $context);
        }
        if ($data->isInitialized('callPermission') && null !== $data->getCallPermission()) {
            $dataArray['call_permission'] = $this->normalizer->normalize($data->getCallPermission(), 'json', $context);
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\MessageBird\Wire\Model\WhatsAppMessageInteractiveReply::class => false];
    }
}
