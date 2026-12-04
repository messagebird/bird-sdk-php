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
class BillingRateNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \MessageBird\Wire\Model\BillingRate::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \MessageBird\Wire\Model\BillingRate::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \MessageBird\Wire\Model\BillingRate();
        if (null === $data || false === \is_array($data)) {
            return $object;
        }
        if (isset($data['$ref']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('amount', $data) && $data['amount'] !== null) {
            $object->setAmount($data['amount']);
        }
        elseif (\array_key_exists('amount', $data) && $data['amount'] === null) {
            $object->setAmount(null);
        }
        if (\array_key_exists('currency_code', $data) && $data['currency_code'] !== null) {
            $object->setCurrencyCode($data['currency_code']);
        }
        elseif (\array_key_exists('currency_code', $data) && $data['currency_code'] === null) {
            $object->setCurrencyCode(null);
        }
        if (\array_key_exists('transaction_amount', $data) && $data['transaction_amount'] !== null) {
            $object->setTransactionAmount($data['transaction_amount']);
        }
        elseif (\array_key_exists('transaction_amount', $data) && $data['transaction_amount'] === null) {
            $object->setTransactionAmount(null);
        }
        if (\array_key_exists('passthrough_amount', $data) && $data['passthrough_amount'] !== null) {
            $object->setPassthroughAmount($data['passthrough_amount']);
        }
        elseif (\array_key_exists('passthrough_amount', $data) && $data['passthrough_amount'] === null) {
            $object->setPassthroughAmount(null);
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        if (!$data->isInitialized('amount')) {
            throw new \MessageBird\Exception\RequestValidationException('required field BillingRate.amount missing');
        }
        $dataArray['amount'] = $data->getAmount();
        if (!$data->isInitialized('currencyCode')) {
            throw new \MessageBird\Exception\RequestValidationException('required field BillingRate.currency_code missing');
        }
        $dataArray['currency_code'] = $data->getCurrencyCode();
        if ($data->isInitialized('transactionAmount') && null !== $data->getTransactionAmount()) {
            $dataArray['transaction_amount'] = $data->getTransactionAmount();
        }
        if ($data->isInitialized('passthroughAmount') && null !== $data->getPassthroughAmount()) {
            $dataArray['passthrough_amount'] = $data->getPassthroughAmount();
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\MessageBird\Wire\Model\BillingRate::class => false];
    }
}
