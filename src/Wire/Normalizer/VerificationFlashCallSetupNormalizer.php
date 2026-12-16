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
class VerificationFlashCallSetupNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \MessageBird\Wire\Model\VerificationFlashCallSetup::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \MessageBird\Wire\Model\VerificationFlashCallSetup::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \MessageBird\Wire\Model\VerificationFlashCallSetup();
        if (null === $data || false === \is_array($data)) {
            return $object;
        }
        if (isset($data['$ref']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('enabled', $data) && \is_int($data['enabled'])) {
            $data['enabled'] = (bool) $data['enabled'];
        }
        if (\array_key_exists('wallet_currency_code', $data) && $data['wallet_currency_code'] !== null) {
            $object->setWalletCurrencyCode($data['wallet_currency_code']);
        }
        elseif (\array_key_exists('wallet_currency_code', $data) && $data['wallet_currency_code'] === null) {
            $object->setWalletCurrencyCode(null);
        }
        if (\array_key_exists('enabled', $data) && $data['enabled'] !== null) {
            $object->setEnabled($data['enabled']);
        }
        elseif (\array_key_exists('enabled', $data) && $data['enabled'] === null) {
            $object->setEnabled(null);
        }
        if (\array_key_exists('countries', $data) && $data['countries'] !== null) {
            $values = [];
            foreach ($data['countries'] as $value) {
                $values[] = $value;
            }
            $object->setCountries($values);
        }
        elseif (\array_key_exists('countries', $data) && $data['countries'] === null) {
            $object->setCountries(null);
        }
        if (\array_key_exists('spend_limit', $data) && $data['spend_limit'] !== null) {
            $object->setSpendLimit($this->denormalizer->denormalize($data['spend_limit'], \MessageBird\Wire\Model\VerificationFlashCallSetupSpendLimit::class, 'json', $context));
        }
        elseif (\array_key_exists('spend_limit', $data) && $data['spend_limit'] === null) {
            $object->setSpendLimit(null);
        }
        if (\array_key_exists('spend_window_seconds', $data) && $data['spend_window_seconds'] !== null) {
            $object->setSpendWindowSeconds($data['spend_window_seconds']);
        }
        elseif (\array_key_exists('spend_window_seconds', $data) && $data['spend_window_seconds'] === null) {
            $object->setSpendWindowSeconds(null);
        }
        if (\array_key_exists('available_countries', $data) && $data['available_countries'] !== null) {
            $values_1 = [];
            foreach ($data['available_countries'] as $value_1) {
                $values_1[] = $value_1;
            }
            $object->setAvailableCountries($values_1);
        }
        elseif (\array_key_exists('available_countries', $data) && $data['available_countries'] === null) {
            $object->setAvailableCountries(null);
        }
        if (\array_key_exists('allowed_countries', $data) && $data['allowed_countries'] !== null) {
            $values_2 = [];
            foreach ($data['allowed_countries'] as $value_2) {
                $values_2[] = $value_2;
            }
            $object->setAllowedCountries($values_2);
        }
        elseif (\array_key_exists('allowed_countries', $data) && $data['allowed_countries'] === null) {
            $object->setAllowedCountries(null);
        }
        if (\array_key_exists('default_spend_limit', $data) && $data['default_spend_limit'] !== null) {
            $object->setDefaultSpendLimit($this->denormalizer->denormalize($data['default_spend_limit'], \MessageBird\Wire\Model\VerificationFlashCallSetupDefaultSpendLimit::class, 'json', $context));
        }
        elseif (\array_key_exists('default_spend_limit', $data) && $data['default_spend_limit'] === null) {
            $object->setDefaultSpendLimit(null);
        }
        if (\array_key_exists('max_spend_limit', $data) && $data['max_spend_limit'] !== null) {
            $object->setMaxSpendLimit($this->denormalizer->denormalize($data['max_spend_limit'], \MessageBird\Wire\Model\VerificationFlashCallSetupMaxSpendLimit::class, 'json', $context));
        }
        elseif (\array_key_exists('max_spend_limit', $data) && $data['max_spend_limit'] === null) {
            $object->setMaxSpendLimit(null);
        }
        if (\array_key_exists('workspace_spend_limit', $data) && $data['workspace_spend_limit'] !== null) {
            $object->setWorkspaceSpendLimit($this->denormalizer->denormalize($data['workspace_spend_limit'], \MessageBird\Wire\Model\VerificationFlashCallSetupWorkspaceSpendLimit::class, 'json', $context));
        }
        elseif (\array_key_exists('workspace_spend_limit', $data) && $data['workspace_spend_limit'] === null) {
            $object->setWorkspaceSpendLimit(null);
        }
        if (\array_key_exists('saved_workspace_spend_limit', $data) && $data['saved_workspace_spend_limit'] !== null) {
            $object->setSavedWorkspaceSpendLimit($this->denormalizer->denormalize($data['saved_workspace_spend_limit'], \MessageBird\Wire\Model\VerificationFlashCallSetupSavedWorkspaceSpendLimit::class, 'json', $context));
        }
        elseif (\array_key_exists('saved_workspace_spend_limit', $data) && $data['saved_workspace_spend_limit'] === null) {
            $object->setSavedWorkspaceSpendLimit(null);
        }
        if (\array_key_exists('spend_limit_status', $data) && $data['spend_limit_status'] !== null) {
            $object->setSpendLimitStatus($data['spend_limit_status']);
        }
        elseif (\array_key_exists('spend_limit_status', $data) && $data['spend_limit_status'] === null) {
            $object->setSpendLimitStatus(null);
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        if ($data->isInitialized('walletCurrencyCode')) {
            $dataArray['wallet_currency_code'] = $data->getWalletCurrencyCode();
        }
        if (!$data->isInitialized('enabled')) {
            throw new \MessageBird\Exception\RequestValidationException('required field VerificationFlashCallSetup.enabled missing');
        }
        $dataArray['enabled'] = $data->getEnabled();
        if (!$data->isInitialized('countries')) {
            throw new \MessageBird\Exception\RequestValidationException('required field VerificationFlashCallSetup.countries missing');
        }
        $values = [];
        foreach ($data->getCountries() as $value) {
            $values[] = $value;
        }
        $dataArray['countries'] = $values;
        if (!$data->isInitialized('spendLimit')) {
            throw new \MessageBird\Exception\RequestValidationException('required field VerificationFlashCallSetup.spend_limit missing');
        }
        $dataArray['spend_limit'] = $this->normalizer->normalize($data->getSpendLimit(), 'json', $context);
        if (!$data->isInitialized('spendWindowSeconds')) {
            throw new \MessageBird\Exception\RequestValidationException('required field VerificationFlashCallSetup.spend_window_seconds missing');
        }
        $dataArray['spend_window_seconds'] = $data->getSpendWindowSeconds();
        if (!$data->isInitialized('availableCountries')) {
            throw new \MessageBird\Exception\RequestValidationException('required field VerificationFlashCallSetup.available_countries missing');
        }
        $values_1 = [];
        foreach ($data->getAvailableCountries() as $value_1) {
            $values_1[] = $value_1;
        }
        $dataArray['available_countries'] = $values_1;
        if (!$data->isInitialized('allowedCountries')) {
            throw new \MessageBird\Exception\RequestValidationException('required field VerificationFlashCallSetup.allowed_countries missing');
        }
        if (null === $data->getAllowedCountries()) {
            $dataArray['allowed_countries'] = null;
        } else {
            $values_2 = [];
            foreach ($data->getAllowedCountries() as $value_2) {
                $values_2[] = $value_2;
            }
            $dataArray['allowed_countries'] = $values_2;
        }
        if (!$data->isInitialized('defaultSpendLimit')) {
            throw new \MessageBird\Exception\RequestValidationException('required field VerificationFlashCallSetup.default_spend_limit missing');
        }
        $dataArray['default_spend_limit'] = $this->normalizer->normalize($data->getDefaultSpendLimit(), 'json', $context);
        if (!$data->isInitialized('maxSpendLimit')) {
            throw new \MessageBird\Exception\RequestValidationException('required field VerificationFlashCallSetup.max_spend_limit missing');
        }
        $dataArray['max_spend_limit'] = $this->normalizer->normalize($data->getMaxSpendLimit(), 'json', $context);
        if (!$data->isInitialized('workspaceSpendLimit')) {
            throw new \MessageBird\Exception\RequestValidationException('required field VerificationFlashCallSetup.workspace_spend_limit missing');
        }
        $dataArray['workspace_spend_limit'] = $this->normalizer->normalize($data->getWorkspaceSpendLimit(), 'json', $context);
        if (!$data->isInitialized('savedWorkspaceSpendLimit')) {
            throw new \MessageBird\Exception\RequestValidationException('required field VerificationFlashCallSetup.saved_workspace_spend_limit missing');
        }
        $dataArray['saved_workspace_spend_limit'] = $this->normalizer->normalize($data->getSavedWorkspaceSpendLimit(), 'json', $context);
        if (!$data->isInitialized('spendLimitStatus')) {
            throw new \MessageBird\Exception\RequestValidationException('required field VerificationFlashCallSetup.spend_limit_status missing');
        }
        $dataArray['spend_limit_status'] = $data->getSpendLimitStatus();
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\MessageBird\Wire\Model\VerificationFlashCallSetup::class => false];
    }
}
