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
class WebhookOAuthProfileCreateNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \MessageBird\Wire\Model\WebhookOAuthProfileCreate::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \MessageBird\Wire\Model\WebhookOAuthProfileCreate::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \MessageBird\Wire\Model\WebhookOAuthProfileCreate();
        if (null === $data || false === \is_array($data)) {
            return $object;
        }
        if (isset($data['$ref']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('name', $data) && $data['name'] !== null) {
            $object->setName($data['name']);
        }
        elseif (\array_key_exists('name', $data) && $data['name'] === null) {
            $object->setName(null);
        }
        if (\array_key_exists('token_url', $data) && $data['token_url'] !== null) {
            $object->setTokenUrl($data['token_url']);
        }
        elseif (\array_key_exists('token_url', $data) && $data['token_url'] === null) {
            $object->setTokenUrl(null);
        }
        if (\array_key_exists('client_id', $data) && $data['client_id'] !== null) {
            $object->setClientId($data['client_id']);
        }
        elseif (\array_key_exists('client_id', $data) && $data['client_id'] === null) {
            $object->setClientId(null);
        }
        if (\array_key_exists('client_secret', $data) && $data['client_secret'] !== null) {
            $object->setClientSecret($data['client_secret']);
        }
        elseif (\array_key_exists('client_secret', $data) && $data['client_secret'] === null) {
            $object->setClientSecret(null);
        }
        if (\array_key_exists('scopes', $data) && $data['scopes'] !== null) {
            $values = [];
            foreach ($data['scopes'] as $value) {
                $values[] = $value;
            }
            $object->setScopes($values);
        }
        elseif (\array_key_exists('scopes', $data) && $data['scopes'] === null) {
            $object->setScopes(null);
        }
        if (\array_key_exists('auth_method', $data) && $data['auth_method'] !== null) {
            $object->setAuthMethod($data['auth_method']);
        }
        elseif (\array_key_exists('auth_method', $data) && $data['auth_method'] === null) {
            $object->setAuthMethod(null);
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        if (!$data->isInitialized('name')) {
            throw new \MessageBird\Exception\RequestValidationException('required field WebhookOAuthProfileCreate.name missing');
        }
        $dataArray['name'] = $data->getName();
        if (!$data->isInitialized('tokenUrl')) {
            throw new \MessageBird\Exception\RequestValidationException('required field WebhookOAuthProfileCreate.token_url missing');
        }
        $dataArray['token_url'] = $data->getTokenUrl();
        if (!$data->isInitialized('clientId')) {
            throw new \MessageBird\Exception\RequestValidationException('required field WebhookOAuthProfileCreate.client_id missing');
        }
        $dataArray['client_id'] = $data->getClientId();
        if (!$data->isInitialized('clientSecret')) {
            throw new \MessageBird\Exception\RequestValidationException('required field WebhookOAuthProfileCreate.client_secret missing');
        }
        $dataArray['client_secret'] = $data->getClientSecret();
        if ($data->isInitialized('scopes') && null !== $data->getScopes()) {
            $values = [];
            foreach ($data->getScopes() as $value) {
                $values[] = $value;
            }
            $dataArray['scopes'] = $values;
        }
        if ($data->isInitialized('authMethod') && null !== $data->getAuthMethod()) {
            $dataArray['auth_method'] = $data->getAuthMethod();
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\MessageBird\Wire\Model\WebhookOAuthProfileCreate::class => false];
    }
}
