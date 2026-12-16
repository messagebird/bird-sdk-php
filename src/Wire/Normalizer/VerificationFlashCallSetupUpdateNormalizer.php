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
class VerificationFlashCallSetupUpdateNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \MessageBird\Wire\Model\VerificationFlashCallSetupUpdate::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \MessageBird\Wire\Model\VerificationFlashCallSetupUpdate::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \MessageBird\Wire\Model\VerificationFlashCallSetupUpdate();
        if (null === $data || false === \is_array($data)) {
            return $object;
        }
        if (isset($data['$ref']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('allowed_countries', $data) && $data['allowed_countries'] !== null) {
            $values = [];
            foreach ($data['allowed_countries'] as $value) {
                $values[] = $value;
            }
            $object->setAllowedCountries($values);
        }
        elseif (\array_key_exists('allowed_countries', $data) && $data['allowed_countries'] === null) {
            $object->setAllowedCountries(null);
        }
        if (\array_key_exists('workspace_spend_limit', $data) && $data['workspace_spend_limit'] !== null) {
            $object->setWorkspaceSpendLimit($this->denormalizer->denormalize($data['workspace_spend_limit'], \MessageBird\Wire\Model\VerificationFlashCallSetupUpdateWorkspaceSpendLimit::class, 'json', $context));
        }
        elseif (\array_key_exists('workspace_spend_limit', $data) && $data['workspace_spend_limit'] === null) {
            $object->setWorkspaceSpendLimit(null);
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        if ($data->isInitialized('allowedCountries')) {
            if (null === $data->getAllowedCountries()) {
                $dataArray['allowed_countries'] = null;
            } else {
                $values = [];
                foreach ($data->getAllowedCountries() as $value) {
                    $values[] = $value;
                }
                $dataArray['allowed_countries'] = $values;
            }
        }
        if ($data->isInitialized('workspaceSpendLimit')) {
            $dataArray['workspace_spend_limit'] = $this->normalizer->normalize($data->getWorkspaceSpendLimit(), 'json', $context);
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\MessageBird\Wire\Model\VerificationFlashCallSetupUpdate::class => false];
    }
}
