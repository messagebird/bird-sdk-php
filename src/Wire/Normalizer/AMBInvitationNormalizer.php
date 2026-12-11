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
class AMBInvitationNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \MessageBird\Wire\Model\AMBInvitation::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \MessageBird\Wire\Model\AMBInvitation::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \MessageBird\Wire\Model\AMBInvitation();
        if (null === $data || false === \is_array($data)) {
            return $object;
        }
        if (isset($data['$ref']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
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
        if (\array_key_exists('business_account_id', $data) && $data['business_account_id'] !== null) {
            $object->setBusinessAccountId($data['business_account_id']);
            unset($data['business_account_id']);
        }
        elseif (\array_key_exists('business_account_id', $data) && $data['business_account_id'] === null) {
            $object->setBusinessAccountId(null);
        }
        if (\array_key_exists('conversation_id', $data) && $data['conversation_id'] !== null) {
            $object->setConversationId($data['conversation_id']);
            unset($data['conversation_id']);
        }
        elseif (\array_key_exists('conversation_id', $data) && $data['conversation_id'] === null) {
            $object->setConversationId(null);
        }
        if (\array_key_exists('from', $data) && $data['from'] !== null) {
            $object->setFrom($data['from']);
            unset($data['from']);
        }
        elseif (\array_key_exists('from', $data) && $data['from'] === null) {
            $object->setFrom(null);
        }
        if (\array_key_exists('to', $data) && $data['to'] !== null) {
            $object->setTo($data['to']);
            unset($data['to']);
        }
        elseif (\array_key_exists('to', $data) && $data['to'] === null) {
            $object->setTo(null);
        }
        if (\array_key_exists('notification', $data) && $data['notification'] !== null) {
            $object->setNotification($this->denormalizer->denormalize($data['notification'], \MessageBird\Wire\Model\AMBInvitationNotification::class, 'json', $context));
            unset($data['notification']);
        }
        elseif (\array_key_exists('notification', $data) && $data['notification'] === null) {
            $object->setNotification(null);
        }
        if (\array_key_exists('request_identifier', $data) && $data['request_identifier'] !== null) {
            $object->setRequestIdentifier($data['request_identifier']);
            unset($data['request_identifier']);
        }
        elseif (\array_key_exists('request_identifier', $data) && $data['request_identifier'] === null) {
            $object->setRequestIdentifier(null);
        }
        if (\array_key_exists('group', $data) && $data['group'] !== null) {
            $object->setGroup($data['group']);
            unset($data['group']);
        }
        elseif (\array_key_exists('group', $data) && $data['group'] === null) {
            $object->setGroup(null);
        }
        if (\array_key_exists('intent', $data) && $data['intent'] !== null) {
            $object->setIntent($data['intent']);
            unset($data['intent']);
        }
        elseif (\array_key_exists('intent', $data) && $data['intent'] === null) {
            $object->setIntent(null);
        }
        if (\array_key_exists('status', $data) && $data['status'] !== null) {
            $object->setStatus($data['status']);
            unset($data['status']);
        }
        elseif (\array_key_exists('status', $data) && $data['status'] === null) {
            $object->setStatus(null);
        }
        if (\array_key_exists('response_status', $data) && $data['response_status'] !== null) {
            $object->setResponseStatus($data['response_status']);
            unset($data['response_status']);
        }
        elseif (\array_key_exists('response_status', $data) && $data['response_status'] === null) {
            $object->setResponseStatus(null);
        }
        if (\array_key_exists('responded_at', $data) && $data['responded_at'] !== null) {
            $object->setRespondedAt(new \DateTime($data['responded_at']));
            unset($data['responded_at']);
        }
        elseif (\array_key_exists('responded_at', $data) && $data['responded_at'] === null) {
            $object->setRespondedAt(null);
        }
        if (\array_key_exists('last_error', $data) && $data['last_error'] !== null) {
            $object->setLastError($this->denormalizer->denormalize($data['last_error'], \MessageBird\Wire\Model\AMBError::class, 'json', $context));
            unset($data['last_error']);
        }
        elseif (\array_key_exists('last_error', $data) && $data['last_error'] === null) {
            $object->setLastError(null);
        }
        if (\array_key_exists('cost', $data) && $data['cost'] !== null) {
            $object->setCost($this->denormalizer->denormalize($data['cost'], \MessageBird\Wire\Model\Money::class, 'json', $context));
            unset($data['cost']);
        }
        elseif (\array_key_exists('cost', $data) && $data['cost'] === null) {
            $object->setCost(null);
        }
        if (\array_key_exists('sent_at', $data) && $data['sent_at'] !== null) {
            $object->setSentAt(new \DateTime($data['sent_at']));
            unset($data['sent_at']);
        }
        elseif (\array_key_exists('sent_at', $data) && $data['sent_at'] === null) {
            $object->setSentAt(null);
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
            throw new \MessageBird\Exception\RequestValidationException('required field AMBInvitation.id missing');
        }
        $dataArray['id'] = $data->getId();
        if (!$data->isInitialized('businessAccountId')) {
            throw new \MessageBird\Exception\RequestValidationException('required field AMBInvitation.business_account_id missing');
        }
        $dataArray['business_account_id'] = $data->getBusinessAccountId();
        if ($data->isInitialized('conversationId') && null !== $data->getConversationId()) {
            $dataArray['conversation_id'] = $data->getConversationId();
        }
        if (!$data->isInitialized('from')) {
            throw new \MessageBird\Exception\RequestValidationException('required field AMBInvitation.from missing');
        }
        $dataArray['from'] = $data->getFrom();
        if (!$data->isInitialized('to')) {
            throw new \MessageBird\Exception\RequestValidationException('required field AMBInvitation.to missing');
        }
        $dataArray['to'] = $data->getTo();
        if (!$data->isInitialized('notification')) {
            throw new \MessageBird\Exception\RequestValidationException('required field AMBInvitation.notification missing');
        }
        $dataArray['notification'] = $this->normalizer->normalize($data->getNotification(), 'json', $context);
        if (!$data->isInitialized('requestIdentifier')) {
            throw new \MessageBird\Exception\RequestValidationException('required field AMBInvitation.request_identifier missing');
        }
        $dataArray['request_identifier'] = $data->getRequestIdentifier();
        if ($data->isInitialized('group') && null !== $data->getGroup()) {
            $dataArray['group'] = $data->getGroup();
        }
        if ($data->isInitialized('intent') && null !== $data->getIntent()) {
            $dataArray['intent'] = $data->getIntent();
        }
        if (!$data->isInitialized('status')) {
            throw new \MessageBird\Exception\RequestValidationException('required field AMBInvitation.status missing');
        }
        $dataArray['status'] = $data->getStatus();
        if ($data->isInitialized('responseStatus') && null !== $data->getResponseStatus()) {
            $dataArray['response_status'] = $data->getResponseStatus();
        }
        if ($data->isInitialized('respondedAt') && null !== $data->getRespondedAt()) {
            $dataArray['responded_at'] = $data->getRespondedAt()->format('Y-m-d\TH:i:sP');
        }
        if ($data->isInitialized('cost') && null !== $data->getCost()) {
            $dataArray['cost'] = $this->normalizer->normalize($data->getCost(), 'json', $context);
        }
        if ($data->isInitialized('sentAt') && null !== $data->getSentAt()) {
            $dataArray['sent_at'] = $data->getSentAt()->format('Y-m-d\TH:i:sP');
        }
        foreach ($data as $key => $value) {
            if (preg_match('/.*/', (string) $key)) {
                $dataArray[$key] = $value;
            }
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\MessageBird\Wire\Model\AMBInvitation::class => false];
    }
}
