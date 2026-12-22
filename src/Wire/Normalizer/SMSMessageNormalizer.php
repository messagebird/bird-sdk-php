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
class SMSMessageNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \MessageBird\Wire\Model\SMSMessage::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \MessageBird\Wire\Model\SMSMessage::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \MessageBird\Wire\Model\SMSMessage();
        if (null === $data || false === \is_array($data)) {
            return $object;
        }
        if (isset($data['$ref']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('content_type', $data) && $data['content_type'] !== null) {
            $object->setContentType($data['content_type']);
        }
        elseif (\array_key_exists('content_type', $data) && $data['content_type'] === null) {
            $object->setContentType(null);
        }
        if (\array_key_exists('id', $data) && $data['id'] !== null) {
            $object->setId($data['id']);
        }
        elseif (\array_key_exists('id', $data) && $data['id'] === null) {
            $object->setId(null);
        }
        if (\array_key_exists('direction', $data) && $data['direction'] !== null) {
            $object->setDirection($data['direction']);
        }
        elseif (\array_key_exists('direction', $data) && $data['direction'] === null) {
            $object->setDirection(null);
        }
        if (\array_key_exists('status', $data) && $data['status'] !== null) {
            $object->setStatus($data['status']);
        }
        elseif (\array_key_exists('status', $data) && $data['status'] === null) {
            $object->setStatus(null);
        }
        if (\array_key_exists('to', $data) && $data['to'] !== null) {
            $object->setTo($data['to']);
        }
        elseif (\array_key_exists('to', $data) && $data['to'] === null) {
            $object->setTo(null);
        }
        if (\array_key_exists('from', $data) && $data['from'] !== null) {
            $object->setFrom($data['from']);
        }
        elseif (\array_key_exists('from', $data) && $data['from'] === null) {
            $object->setFrom(null);
        }
        if (\array_key_exists('text', $data) && $data['text'] !== null) {
            $object->setText($data['text']);
        }
        elseif (\array_key_exists('text', $data) && $data['text'] === null) {
            $object->setText(null);
        }
        if (\array_key_exists('binary', $data) && $data['binary'] !== null) {
            $object->setBinary($this->denormalizer->denormalize($data['binary'], \MessageBird\Wire\Model\SMSMessageBinary::class, 'json', $context));
        }
        elseif (\array_key_exists('binary', $data) && $data['binary'] === null) {
            $object->setBinary(null);
        }
        if (\array_key_exists('category', $data) && $data['category'] !== null) {
            $object->setCategory($data['category']);
        }
        elseif (\array_key_exists('category', $data) && $data['category'] === null) {
            $object->setCategory(null);
        }
        if (\array_key_exists('requested_language', $data) && $data['requested_language'] !== null) {
            $object->setRequestedLanguage($data['requested_language']);
        }
        elseif (\array_key_exists('requested_language', $data) && $data['requested_language'] === null) {
            $object->setRequestedLanguage(null);
        }
        if (\array_key_exists('resolved_language', $data) && $data['resolved_language'] !== null) {
            $object->setResolvedLanguage($data['resolved_language']);
        }
        elseif (\array_key_exists('resolved_language', $data) && $data['resolved_language'] === null) {
            $object->setResolvedLanguage(null);
        }
        if (\array_key_exists('template_id', $data) && $data['template_id'] !== null) {
            $object->setTemplateId($data['template_id']);
        }
        elseif (\array_key_exists('template_id', $data) && $data['template_id'] === null) {
            $object->setTemplateId(null);
        }
        if (\array_key_exists('template_version_id', $data) && $data['template_version_id'] !== null) {
            $object->setTemplateVersionId($data['template_version_id']);
        }
        elseif (\array_key_exists('template_version_id', $data) && $data['template_version_id'] === null) {
            $object->setTemplateVersionId(null);
        }
        if (\array_key_exists('template_content_hash', $data) && $data['template_content_hash'] !== null) {
            $object->setTemplateContentHash($data['template_content_hash']);
        }
        elseif (\array_key_exists('template_content_hash', $data) && $data['template_content_hash'] === null) {
            $object->setTemplateContentHash(null);
        }
        if (\array_key_exists('messaging_profile_id', $data) && $data['messaging_profile_id'] !== null) {
            $object->setMessagingProfileId($data['messaging_profile_id']);
        }
        elseif (\array_key_exists('messaging_profile_id', $data) && $data['messaging_profile_id'] === null) {
            $object->setMessagingProfileId(null);
        }
        if (\array_key_exists('segments', $data) && $data['segments'] !== null) {
            $object->setSegments($this->denormalizer->denormalize($data['segments'], \MessageBird\Wire\Model\SMSSegments::class, 'json', $context));
        }
        elseif (\array_key_exists('segments', $data) && $data['segments'] === null) {
            $object->setSegments(null);
        }
        if (\array_key_exists('cost', $data) && $data['cost'] !== null) {
            $object->setCost($this->denormalizer->denormalize($data['cost'], \MessageBird\Wire\Model\MessageCost::class, 'json', $context));
        }
        elseif (\array_key_exists('cost', $data) && $data['cost'] === null) {
            $object->setCost(null);
        }
        if (\array_key_exists('tags', $data) && $data['tags'] !== null) {
            $values = [];
            foreach ($data['tags'] as $value) {
                $values[] = $this->denormalizer->denormalize($value, \MessageBird\Wire\Model\Tag::class, 'json', $context);
            }
            $object->setTags($values);
        }
        elseif (\array_key_exists('tags', $data) && $data['tags'] === null) {
            $object->setTags(null);
        }
        if (\array_key_exists('metadata', $data) && $data['metadata'] !== null) {
            $values_1 = new \ArrayObject([], \ArrayObject::ARRAY_AS_PROPS);
            foreach ($data['metadata'] as $key => $value_1) {
                $values_1[$key] = $value_1;
            }
            $object->setMetadata($values_1);
        }
        elseif (\array_key_exists('metadata', $data) && $data['metadata'] === null) {
            $object->setMetadata(null);
        }
        if (\array_key_exists('options', $data) && $data['options'] !== null) {
            $object->setOptions($this->denormalizer->denormalize($data['options'], \MessageBird\Wire\Model\SMSMessageOptions::class, 'json', $context));
        }
        elseif (\array_key_exists('options', $data) && $data['options'] === null) {
            $object->setOptions(null);
        }
        if (\array_key_exists('validity_period', $data) && $data['validity_period'] !== null) {
            $object->setValidityPeriod($data['validity_period']);
        }
        elseif (\array_key_exists('validity_period', $data) && $data['validity_period'] === null) {
            $object->setValidityPeriod(null);
        }
        if (\array_key_exists('reference', $data) && $data['reference'] !== null) {
            $object->setReference($data['reference']);
        }
        elseif (\array_key_exists('reference', $data) && $data['reference'] === null) {
            $object->setReference(null);
        }
        if (\array_key_exists('cost_center', $data) && $data['cost_center'] !== null) {
            $object->setCostCenter($data['cost_center']);
        }
        elseif (\array_key_exists('cost_center', $data) && $data['cost_center'] === null) {
            $object->setCostCenter(null);
        }
        if (\array_key_exists('carrier', $data) && $data['carrier'] !== null) {
            $object->setCarrier($data['carrier']);
        }
        elseif (\array_key_exists('carrier', $data) && $data['carrier'] === null) {
            $object->setCarrier(null);
        }
        if (\array_key_exists('mcc_mnc', $data) && $data['mcc_mnc'] !== null) {
            $object->setMccMnc($data['mcc_mnc']);
        }
        elseif (\array_key_exists('mcc_mnc', $data) && $data['mcc_mnc'] === null) {
            $object->setMccMnc(null);
        }
        if (\array_key_exists('last_error', $data) && $data['last_error'] !== null) {
            $object->setLastError($this->denormalizer->denormalize($data['last_error'], \MessageBird\Wire\Model\SMSError::class, 'json', $context));
        }
        elseif (\array_key_exists('last_error', $data) && $data['last_error'] === null) {
            $object->setLastError(null);
        }
        if (\array_key_exists('fraud', $data) && $data['fraud'] !== null) {
            $object->setFraud($this->denormalizer->denormalize($data['fraud'], \MessageBird\Wire\Model\SMSMessageFraud::class, 'json', $context));
        }
        elseif (\array_key_exists('fraud', $data) && $data['fraud'] === null) {
            $object->setFraud(null);
        }
        if (\array_key_exists('country_code', $data) && $data['country_code'] !== null) {
            $object->setCountryCode($data['country_code']);
        }
        elseif (\array_key_exists('country_code', $data) && $data['country_code'] === null) {
            $object->setCountryCode(null);
        }
        if (\array_key_exists('in_reply_to_message', $data) && $data['in_reply_to_message'] !== null) {
            $object->setInReplyToMessage($this->denormalizer->denormalize($data['in_reply_to_message'], \MessageBird\Wire\Model\SMSMessageInReplyToMessage::class, 'json', $context));
        }
        elseif (\array_key_exists('in_reply_to_message', $data) && $data['in_reply_to_message'] === null) {
            $object->setInReplyToMessage(null);
        }
        if (\array_key_exists('subject', $data) && $data['subject'] !== null) {
            $object->setSubject($data['subject']);
        }
        elseif (\array_key_exists('subject', $data) && $data['subject'] === null) {
            $object->setSubject(null);
        }
        if (\array_key_exists('media', $data) && $data['media'] !== null) {
            $values_2 = [];
            foreach ($data['media'] as $value_2) {
                $values_2[] = $this->denormalizer->denormalize($value_2, \MessageBird\Wire\Model\SMSMedia::class, 'json', $context);
            }
            $object->setMedia($values_2);
        }
        elseif (\array_key_exists('media', $data) && $data['media'] === null) {
            $object->setMedia(null);
        }
        if (\array_key_exists('created_at', $data) && $data['created_at'] !== null) {
            $object->setCreatedAt(new \DateTime($data['created_at']));
        }
        elseif (\array_key_exists('created_at', $data) && $data['created_at'] === null) {
            $object->setCreatedAt(null);
        }
        if (\array_key_exists('sent_at', $data) && $data['sent_at'] !== null) {
            $object->setSentAt(new \DateTime($data['sent_at']));
        }
        elseif (\array_key_exists('sent_at', $data) && $data['sent_at'] === null) {
            $object->setSentAt(null);
        }
        if (\array_key_exists('delivered_at', $data) && $data['delivered_at'] !== null) {
            $object->setDeliveredAt(new \DateTime($data['delivered_at']));
        }
        elseif (\array_key_exists('delivered_at', $data) && $data['delivered_at'] === null) {
            $object->setDeliveredAt(null);
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        if ($data->isInitialized('contentType') && null !== $data->getContentType()) {
            $dataArray['content_type'] = $data->getContentType();
        }
        if (!$data->isInitialized('id')) {
            throw new \MessageBird\Exception\RequestValidationException('required field SMSMessage.id missing');
        }
        $dataArray['id'] = $data->getId();
        if (!$data->isInitialized('to')) {
            throw new \MessageBird\Exception\RequestValidationException('required field SMSMessage.to missing');
        }
        $dataArray['to'] = $data->getTo();
        if (!$data->isInitialized('from')) {
            throw new \MessageBird\Exception\RequestValidationException('required field SMSMessage.from missing');
        }
        $dataArray['from'] = $data->getFrom();
        if ($data->isInitialized('text') && null !== $data->getText()) {
            $dataArray['text'] = $data->getText();
        }
        if ($data->isInitialized('category')) {
            $dataArray['category'] = $data->getCategory();
        }
        if ($data->isInitialized('messagingProfileId') && null !== $data->getMessagingProfileId()) {
            $dataArray['messaging_profile_id'] = $data->getMessagingProfileId();
        }
        if (!$data->isInitialized('segments')) {
            throw new \MessageBird\Exception\RequestValidationException('required field SMSMessage.segments missing');
        }
        $dataArray['segments'] = $this->normalizer->normalize($data->getSegments(), 'json', $context);
        if ($data->isInitialized('cost')) {
            $dataArray['cost'] = $this->normalizer->normalize($data->getCost(), 'json', $context);
        }
        if ($data->isInitialized('tags') && null !== $data->getTags()) {
            $values = [];
            foreach ($data->getTags() as $value) {
                $values[] = $this->normalizer->normalize($value, 'json', $context);
            }
            $dataArray['tags'] = $values;
        }
        if ($data->isInitialized('metadata') && null !== $data->getMetadata()) {
            $values_1 = [];
            foreach ($data->getMetadata() as $key => $value_1) {
                $values_1[$key] = $value_1;
            }
            $dataArray['metadata'] = (object) $values_1;
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\MessageBird\Wire\Model\SMSMessage::class => false];
    }
}
