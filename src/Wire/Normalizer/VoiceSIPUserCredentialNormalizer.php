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
class VoiceSIPUserCredentialNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \MessageBird\Wire\Model\VoiceSIPUserCredential::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \MessageBird\Wire\Model\VoiceSIPUserCredential::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \MessageBird\Wire\Model\VoiceSIPUserCredential();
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
        if (\array_key_exists('username', $data) && $data['username'] !== null) {
            $object->setUsername($data['username']);
        }
        elseif (\array_key_exists('username', $data) && $data['username'] === null) {
            $object->setUsername(null);
        }
        if (\array_key_exists('auth_username', $data) && $data['auth_username'] !== null) {
            $object->setAuthUsername($data['auth_username']);
        }
        elseif (\array_key_exists('auth_username', $data) && $data['auth_username'] === null) {
            $object->setAuthUsername(null);
        }
        if (\array_key_exists('password', $data) && $data['password'] !== null) {
            $object->setPassword($data['password']);
        }
        elseif (\array_key_exists('password', $data) && $data['password'] === null) {
            $object->setPassword(null);
        }
        if (\array_key_exists('handshake_token', $data) && $data['handshake_token'] !== null) {
            $object->setHandshakeToken($data['handshake_token']);
        }
        elseif (\array_key_exists('handshake_token', $data) && $data['handshake_token'] === null) {
            $object->setHandshakeToken(null);
        }
        if (\array_key_exists('domain', $data) && $data['domain'] !== null) {
            $object->setDomain($data['domain']);
        }
        elseif (\array_key_exists('domain', $data) && $data['domain'] === null) {
            $object->setDomain(null);
        }
        if (\array_key_exists('trunk_id', $data) && $data['trunk_id'] !== null) {
            $object->setTrunkId($data['trunk_id']);
        }
        elseif (\array_key_exists('trunk_id', $data) && $data['trunk_id'] === null) {
            $object->setTrunkId(null);
        }
        if (\array_key_exists('signing_key_id', $data) && $data['signing_key_id'] !== null) {
            $object->setSigningKeyId($data['signing_key_id']);
        }
        elseif (\array_key_exists('signing_key_id', $data) && $data['signing_key_id'] === null) {
            $object->setSigningKeyId(null);
        }
        if (\array_key_exists('issued_at', $data) && $data['issued_at'] !== null) {
            $object->setIssuedAt(new \DateTime($data['issued_at']));
        }
        elseif (\array_key_exists('issued_at', $data) && $data['issued_at'] === null) {
            $object->setIssuedAt(null);
        }
        if (\array_key_exists('expires_at', $data) && $data['expires_at'] !== null) {
            $object->setExpiresAt(new \DateTime($data['expires_at']));
        }
        elseif (\array_key_exists('expires_at', $data) && $data['expires_at'] === null) {
            $object->setExpiresAt(null);
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        if (!$data->isInitialized('type')) {
            throw new \MessageBird\Exception\RequestValidationException('required field VoiceSIPUserCredential.type missing');
        }
        $dataArray['type'] = $data->getType();
        if (!$data->isInitialized('username')) {
            throw new \MessageBird\Exception\RequestValidationException('required field VoiceSIPUserCredential.username missing');
        }
        $dataArray['username'] = $data->getUsername();
        if (!$data->isInitialized('authUsername')) {
            throw new \MessageBird\Exception\RequestValidationException('required field VoiceSIPUserCredential.auth_username missing');
        }
        $dataArray['auth_username'] = $data->getAuthUsername();
        if (!$data->isInitialized('password')) {
            throw new \MessageBird\Exception\RequestValidationException('required field VoiceSIPUserCredential.password missing');
        }
        $dataArray['password'] = $data->getPassword();
        if ($data->isInitialized('handshakeToken') && null !== $data->getHandshakeToken()) {
            $dataArray['handshake_token'] = $data->getHandshakeToken();
        }
        if (!$data->isInitialized('domain')) {
            throw new \MessageBird\Exception\RequestValidationException('required field VoiceSIPUserCredential.domain missing');
        }
        $dataArray['domain'] = $data->getDomain();
        if (!$data->isInitialized('trunkId')) {
            throw new \MessageBird\Exception\RequestValidationException('required field VoiceSIPUserCredential.trunk_id missing');
        }
        $dataArray['trunk_id'] = $data->getTrunkId();
        if (!$data->isInitialized('signingKeyId')) {
            throw new \MessageBird\Exception\RequestValidationException('required field VoiceSIPUserCredential.signing_key_id missing');
        }
        $dataArray['signing_key_id'] = $data->getSigningKeyId();
        if (!$data->isInitialized('issuedAt')) {
            throw new \MessageBird\Exception\RequestValidationException('required field VoiceSIPUserCredential.issued_at missing');
        }
        $dataArray['issued_at'] = $data->getIssuedAt()->format('Y-m-d\TH:i:sP');
        if (!$data->isInitialized('expiresAt')) {
            throw new \MessageBird\Exception\RequestValidationException('required field VoiceSIPUserCredential.expires_at missing');
        }
        $dataArray['expires_at'] = $data->getExpiresAt()?->format('Y-m-d\TH:i:sP');
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\MessageBird\Wire\Model\VoiceSIPUserCredential::class => false];
    }
}
