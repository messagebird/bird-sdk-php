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
class BillingWalletPaymentUnderReviewNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \MessageBird\Wire\Model\BillingWalletPaymentUnderReview::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \MessageBird\Wire\Model\BillingWalletPaymentUnderReview::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \MessageBird\Wire\Model\BillingWalletPaymentUnderReview();
        if (null === $data || false === \is_array($data)) {
            return $object;
        }
        if (isset($data['$ref']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('payment_intent_id', $data) && $data['payment_intent_id'] !== null) {
            $object->setPaymentIntentId($data['payment_intent_id']);
        }
        elseif (\array_key_exists('payment_intent_id', $data) && $data['payment_intent_id'] === null) {
            $object->setPaymentIntentId(null);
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
        if (\array_key_exists('card_brand', $data) && $data['card_brand'] !== null) {
            $object->setCardBrand($data['card_brand']);
        }
        elseif (\array_key_exists('card_brand', $data) && $data['card_brand'] === null) {
            $object->setCardBrand(null);
        }
        if (\array_key_exists('card_last_four', $data) && $data['card_last_four'] !== null) {
            $object->setCardLastFour($data['card_last_four']);
        }
        elseif (\array_key_exists('card_last_four', $data) && $data['card_last_four'] === null) {
            $object->setCardLastFour(null);
        }
        if (\array_key_exists('plan_payment_id', $data) && $data['plan_payment_id'] !== null) {
            $object->setPlanPaymentId($data['plan_payment_id']);
        }
        elseif (\array_key_exists('plan_payment_id', $data) && $data['plan_payment_id'] === null) {
            $object->setPlanPaymentId(null);
        }
        if (\array_key_exists('decides_by', $data) && $data['decides_by'] !== null) {
            $object->setDecidesBy(new \DateTime($data['decides_by']));
        }
        elseif (\array_key_exists('decides_by', $data) && $data['decides_by'] === null) {
            $object->setDecidesBy(null);
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        if (!$data->isInitialized('paymentIntentId')) {
            throw new \MessageBird\Exception\RequestValidationException('required field BillingWalletPaymentUnderReview.payment_intent_id missing');
        }
        $dataArray['payment_intent_id'] = $data->getPaymentIntentId();
        if (!$data->isInitialized('amount')) {
            throw new \MessageBird\Exception\RequestValidationException('required field BillingWalletPaymentUnderReview.amount missing');
        }
        $dataArray['amount'] = $data->getAmount();
        if (!$data->isInitialized('currencyCode')) {
            throw new \MessageBird\Exception\RequestValidationException('required field BillingWalletPaymentUnderReview.currency_code missing');
        }
        $dataArray['currency_code'] = $data->getCurrencyCode();
        if ($data->isInitialized('cardBrand') && null !== $data->getCardBrand()) {
            $dataArray['card_brand'] = $data->getCardBrand();
        }
        if ($data->isInitialized('cardLastFour') && null !== $data->getCardLastFour()) {
            $dataArray['card_last_four'] = $data->getCardLastFour();
        }
        if ($data->isInitialized('planPaymentId') && null !== $data->getPlanPaymentId()) {
            $dataArray['plan_payment_id'] = $data->getPlanPaymentId();
        }
        if (!$data->isInitialized('decidesBy')) {
            throw new \MessageBird\Exception\RequestValidationException('required field BillingWalletPaymentUnderReview.decides_by missing');
        }
        $dataArray['decides_by'] = $data->getDecidesBy()->format('Y-m-d\TH:i:sP');
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\MessageBird\Wire\Model\BillingWalletPaymentUnderReview::class => false];
    }
}
