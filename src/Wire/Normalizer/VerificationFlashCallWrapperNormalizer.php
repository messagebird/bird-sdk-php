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
class VerificationFlashCallWrapperNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \MessageBird\Wire\Model\VerificationFlashCallWrapper::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \MessageBird\Wire\Model\VerificationFlashCallWrapper::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \MessageBird\Wire\Model\VerificationFlashCallWrapper();
        if (null === $data || false === \is_array($data)) {
            return $object;
        }
        if (isset($data['$ref']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('caller_prefix', $data) && $data['caller_prefix'] !== null) {
            $object->setCallerPrefix($data['caller_prefix']);
        }
        elseif (\array_key_exists('caller_prefix', $data) && $data['caller_prefix'] === null) {
            $object->setCallerPrefix(null);
        }
        if (\array_key_exists('code_length', $data) && $data['code_length'] !== null) {
            $object->setCodeLength($data['code_length']);
        }
        elseif (\array_key_exists('code_length', $data) && $data['code_length'] === null) {
            $object->setCodeLength(null);
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        if (!$data->isInitialized('callerPrefix')) {
            throw new \MessageBird\Exception\RequestValidationException('required field VerificationFlashCallWrapper.caller_prefix missing');
        }
        $dataArray['caller_prefix'] = $data->getCallerPrefix();
        if (!$data->isInitialized('codeLength')) {
            throw new \MessageBird\Exception\RequestValidationException('required field VerificationFlashCallWrapper.code_length missing');
        }
        $dataArray['code_length'] = $data->getCodeLength();
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\MessageBird\Wire\Model\VerificationFlashCallWrapper::class => false];
    }
}
