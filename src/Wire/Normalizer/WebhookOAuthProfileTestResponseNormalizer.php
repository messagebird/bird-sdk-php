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
class WebhookOAuthProfileTestResponseNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \MessageBird\Wire\Model\WebhookOAuthProfileTestResponse::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \MessageBird\Wire\Model\WebhookOAuthProfileTestResponse::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \MessageBird\Wire\Model\WebhookOAuthProfileTestResponse();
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
        if (\array_key_exists('expires_in', $data) && $data['expires_in'] !== null) {
            $object->setExpiresIn($data['expires_in']);
        }
        elseif (\array_key_exists('expires_in', $data) && $data['expires_in'] === null) {
            $object->setExpiresIn(null);
        }
        if (\array_key_exists('error', $data) && $data['error'] !== null) {
            $object->setError($data['error']);
        }
        elseif (\array_key_exists('error', $data) && $data['error'] === null) {
            $object->setError(null);
        }
        if (\array_key_exists('response_status_code', $data) && $data['response_status_code'] !== null) {
            $object->setResponseStatusCode($data['response_status_code']);
        }
        elseif (\array_key_exists('response_status_code', $data) && $data['response_status_code'] === null) {
            $object->setResponseStatusCode(null);
        }
        if (\array_key_exists('response_duration_ms', $data) && $data['response_duration_ms'] !== null) {
            $object->setResponseDurationMs($data['response_duration_ms']);
        }
        elseif (\array_key_exists('response_duration_ms', $data) && $data['response_duration_ms'] === null) {
            $object->setResponseDurationMs(null);
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        if (!$data->isInitialized('status')) {
            throw new \MessageBird\Exception\RequestValidationException('required field WebhookOAuthProfileTestResponse.status missing');
        }
        $dataArray['status'] = $data->getStatus();
        if ($data->isInitialized('expiresIn') && null !== $data->getExpiresIn()) {
            $dataArray['expires_in'] = $data->getExpiresIn();
        }
        if ($data->isInitialized('error') && null !== $data->getError()) {
            $dataArray['error'] = $data->getError();
        }
        if (!$data->isInitialized('responseStatusCode')) {
            throw new \MessageBird\Exception\RequestValidationException('required field WebhookOAuthProfileTestResponse.response_status_code missing');
        }
        $dataArray['response_status_code'] = $data->getResponseStatusCode();
        if (!$data->isInitialized('responseDurationMs')) {
            throw new \MessageBird\Exception\RequestValidationException('required field WebhookOAuthProfileTestResponse.response_duration_ms missing');
        }
        $dataArray['response_duration_ms'] = $data->getResponseDurationMs();
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\MessageBird\Wire\Model\WebhookOAuthProfileTestResponse::class => false];
    }
}
