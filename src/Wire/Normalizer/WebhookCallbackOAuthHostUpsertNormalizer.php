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
class WebhookCallbackOAuthHostUpsertNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \MessageBird\Wire\Model\WebhookCallbackOAuthHostUpsert::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \MessageBird\Wire\Model\WebhookCallbackOAuthHostUpsert::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \MessageBird\Wire\Model\WebhookCallbackOAuthHostUpsert();
        if (null === $data || false === \is_array($data)) {
            return $object;
        }
        if (isset($data['$ref']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('host', $data) && $data['host'] !== null) {
            $object->setHost($data['host']);
        }
        elseif (\array_key_exists('host', $data) && $data['host'] === null) {
            $object->setHost(null);
        }
        if (\array_key_exists('oauth_profile_id', $data) && $data['oauth_profile_id'] !== null) {
            $object->setOauthProfileId($data['oauth_profile_id']);
        }
        elseif (\array_key_exists('oauth_profile_id', $data) && $data['oauth_profile_id'] === null) {
            $object->setOauthProfileId(null);
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        if (!$data->isInitialized('host')) {
            throw new \MessageBird\Exception\RequestValidationException('required field WebhookCallbackOAuthHostUpsert.host missing');
        }
        $dataArray['host'] = $data->getHost();
        if (!$data->isInitialized('oauthProfileId')) {
            throw new \MessageBird\Exception\RequestValidationException('required field WebhookCallbackOAuthHostUpsert.oauth_profile_id missing');
        }
        $dataArray['oauth_profile_id'] = $data->getOauthProfileId();
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\MessageBird\Wire\Model\WebhookCallbackOAuthHostUpsert::class => false];
    }
}
