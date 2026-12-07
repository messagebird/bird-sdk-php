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
class WhatsAppMessageReferralNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \MessageBird\Wire\Model\WhatsAppMessageReferral::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \MessageBird\Wire\Model\WhatsAppMessageReferral::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \MessageBird\Wire\Model\WhatsAppMessageReferral();
        if (null === $data || false === \is_array($data)) {
            return $object;
        }
        if (isset($data['$ref']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('source_type', $data) && $data['source_type'] !== null) {
            $object->setSourceType($data['source_type']);
            unset($data['source_type']);
        }
        elseif (\array_key_exists('source_type', $data) && $data['source_type'] === null) {
            $object->setSourceType(null);
        }
        if (\array_key_exists('source_id', $data) && $data['source_id'] !== null) {
            $object->setSourceId($data['source_id']);
            unset($data['source_id']);
        }
        elseif (\array_key_exists('source_id', $data) && $data['source_id'] === null) {
            $object->setSourceId(null);
        }
        if (\array_key_exists('source_url', $data) && $data['source_url'] !== null) {
            $object->setSourceUrl($data['source_url']);
            unset($data['source_url']);
        }
        elseif (\array_key_exists('source_url', $data) && $data['source_url'] === null) {
            $object->setSourceUrl(null);
        }
        if (\array_key_exists('ctwa_clid', $data) && $data['ctwa_clid'] !== null) {
            $object->setCtwaClid($data['ctwa_clid']);
            unset($data['ctwa_clid']);
        }
        elseif (\array_key_exists('ctwa_clid', $data) && $data['ctwa_clid'] === null) {
            $object->setCtwaClid(null);
        }
        if (\array_key_exists('headline', $data) && $data['headline'] !== null) {
            $object->setHeadline($data['headline']);
            unset($data['headline']);
        }
        elseif (\array_key_exists('headline', $data) && $data['headline'] === null) {
            $object->setHeadline(null);
        }
        if (\array_key_exists('body', $data) && $data['body'] !== null) {
            $object->setBody($data['body']);
            unset($data['body']);
        }
        elseif (\array_key_exists('body', $data) && $data['body'] === null) {
            $object->setBody(null);
        }
        if (\array_key_exists('media', $data) && $data['media'] !== null) {
            $object->setMedia($this->denormalizer->denormalize($data['media'], \MessageBird\Wire\Model\WhatsAppReferralMedia::class, 'json', $context));
            unset($data['media']);
        }
        elseif (\array_key_exists('media', $data) && $data['media'] === null) {
            $object->setMedia(null);
        }
        if (\array_key_exists('welcome_message', $data) && $data['welcome_message'] !== null) {
            $object->setWelcomeMessage($data['welcome_message']);
            unset($data['welcome_message']);
        }
        elseif (\array_key_exists('welcome_message', $data) && $data['welcome_message'] === null) {
            $object->setWelcomeMessage(null);
        }
        if (\array_key_exists('ref', $data) && $data['ref'] !== null) {
            $object->setRef($data['ref']);
            unset($data['ref']);
        }
        elseif (\array_key_exists('ref', $data) && $data['ref'] === null) {
            $object->setRef(null);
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
        if ($data->isInitialized('sourceType') && null !== $data->getSourceType()) {
            $dataArray['source_type'] = $data->getSourceType();
        }
        if ($data->isInitialized('sourceId') && null !== $data->getSourceId()) {
            $dataArray['source_id'] = $data->getSourceId();
        }
        if ($data->isInitialized('sourceUrl') && null !== $data->getSourceUrl()) {
            $dataArray['source_url'] = $data->getSourceUrl();
        }
        if ($data->isInitialized('ctwaClid') && null !== $data->getCtwaClid()) {
            $dataArray['ctwa_clid'] = $data->getCtwaClid();
        }
        if ($data->isInitialized('headline') && null !== $data->getHeadline()) {
            $dataArray['headline'] = $data->getHeadline();
        }
        if ($data->isInitialized('body') && null !== $data->getBody()) {
            $dataArray['body'] = $data->getBody();
        }
        if ($data->isInitialized('welcomeMessage') && null !== $data->getWelcomeMessage()) {
            $dataArray['welcome_message'] = $data->getWelcomeMessage();
        }
        if ($data->isInitialized('ref') && null !== $data->getRef()) {
            $dataArray['ref'] = $data->getRef();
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
        return [\MessageBird\Wire\Model\WhatsAppMessageReferral::class => false];
    }
}
