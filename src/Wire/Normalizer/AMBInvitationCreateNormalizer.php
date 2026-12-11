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
class AMBInvitationCreateNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \MessageBird\Wire\Model\AMBInvitationCreate::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \MessageBird\Wire\Model\AMBInvitationCreate::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \MessageBird\Wire\Model\AMBInvitationCreate();
        if (null === $data || false === \is_array($data)) {
            return $object;
        }
        if (isset($data['$ref']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('from', $data) && $data['from'] !== null) {
            $object->setFrom($data['from']);
        }
        elseif (\array_key_exists('from', $data) && $data['from'] === null) {
            $object->setFrom(null);
        }
        if (\array_key_exists('to', $data) && $data['to'] !== null) {
            $object->setTo($data['to']);
        }
        elseif (\array_key_exists('to', $data) && $data['to'] === null) {
            $object->setTo(null);
        }
        if (\array_key_exists('notification', $data) && $data['notification'] !== null) {
            $object->setNotification($this->denormalizer->denormalize($data['notification'], \MessageBird\Wire\Model\AMBInvitationNotification::class, 'json', $context));
        }
        elseif (\array_key_exists('notification', $data) && $data['notification'] === null) {
            $object->setNotification(null);
        }
        if (\array_key_exists('request_identifier', $data) && $data['request_identifier'] !== null) {
            $object->setRequestIdentifier($data['request_identifier']);
        }
        elseif (\array_key_exists('request_identifier', $data) && $data['request_identifier'] === null) {
            $object->setRequestIdentifier(null);
        }
        if (\array_key_exists('group', $data) && $data['group'] !== null) {
            $object->setGroup($data['group']);
        }
        elseif (\array_key_exists('group', $data) && $data['group'] === null) {
            $object->setGroup(null);
        }
        if (\array_key_exists('intent', $data) && $data['intent'] !== null) {
            $object->setIntent($data['intent']);
        }
        elseif (\array_key_exists('intent', $data) && $data['intent'] === null) {
            $object->setIntent(null);
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        if (!$data->isInitialized('from')) {
            throw new \MessageBird\Exception\RequestValidationException('required field AMBInvitationCreate.from missing');
        }
        $dataArray['from'] = $data->getFrom();
        if (!$data->isInitialized('to')) {
            throw new \MessageBird\Exception\RequestValidationException('required field AMBInvitationCreate.to missing');
        }
        $dataArray['to'] = $data->getTo();
        if (!$data->isInitialized('notification')) {
            throw new \MessageBird\Exception\RequestValidationException('required field AMBInvitationCreate.notification missing');
        }
        $dataArray['notification'] = $this->normalizer->normalize($data->getNotification(), 'json', $context);
        if ($data->isInitialized('requestIdentifier') && null !== $data->getRequestIdentifier()) {
            $dataArray['request_identifier'] = $data->getRequestIdentifier();
        }
        if ($data->isInitialized('group') && null !== $data->getGroup()) {
            $dataArray['group'] = $data->getGroup();
        }
        if ($data->isInitialized('intent') && null !== $data->getIntent()) {
            $dataArray['intent'] = $data->getIntent();
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\MessageBird\Wire\Model\AMBInvitationCreate::class => false];
    }
}
