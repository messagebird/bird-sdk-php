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
class AMBPaymentCreateNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \MessageBird\Wire\Model\AMBPaymentCreate::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \MessageBird\Wire\Model\AMBPaymentCreate::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \MessageBird\Wire\Model\AMBPaymentCreate();
        if (null === $data || false === \is_array($data)) {
            return $object;
        }
        if (isset($data['$ref']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('environment', $data) && $data['environment'] !== null) {
            $object->setEnvironment($data['environment']);
        }
        elseif (\array_key_exists('environment', $data) && $data['environment'] === null) {
            $object->setEnvironment(null);
        }
        if (\array_key_exists('description', $data) && $data['description'] !== null) {
            $object->setDescription($data['description']);
        }
        elseif (\array_key_exists('description', $data) && $data['description'] === null) {
            $object->setDescription(null);
        }
        if (\array_key_exists('order_reference', $data) && $data['order_reference'] !== null) {
            $object->setOrderReference($data['order_reference']);
        }
        elseif (\array_key_exists('order_reference', $data) && $data['order_reference'] === null) {
            $object->setOrderReference(null);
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
        if (\array_key_exists('total_label', $data) && $data['total_label'] !== null) {
            $object->setTotalLabel($data['total_label']);
        }
        elseif (\array_key_exists('total_label', $data) && $data['total_label'] === null) {
            $object->setTotalLabel(null);
        }
        if (\array_key_exists('line_items', $data) && $data['line_items'] !== null) {
            $values = [];
            foreach ($data['line_items'] as $value) {
                $values[] = $this->denormalizer->denormalize($value, \MessageBird\Wire\Model\AMBPaymentLineItem::class, 'json', $context);
            }
            $object->setLineItems($values);
        }
        elseif (\array_key_exists('line_items', $data) && $data['line_items'] === null) {
            $object->setLineItems(null);
        }
        if (\array_key_exists('shipping_contact_fields', $data) && $data['shipping_contact_fields'] !== null) {
            $values_1 = [];
            foreach ($data['shipping_contact_fields'] as $value_1) {
                $values_1[] = $value_1;
            }
            $object->setShippingContactFields($values_1);
        }
        elseif (\array_key_exists('shipping_contact_fields', $data) && $data['shipping_contact_fields'] === null) {
            $object->setShippingContactFields(null);
        }
        if (\array_key_exists('billing_contact_fields', $data) && $data['billing_contact_fields'] !== null) {
            $values_2 = [];
            foreach ($data['billing_contact_fields'] as $value_2) {
                $values_2[] = $value_2;
            }
            $object->setBillingContactFields($values_2);
        }
        elseif (\array_key_exists('billing_contact_fields', $data) && $data['billing_contact_fields'] === null) {
            $object->setBillingContactFields(null);
        }
        if (\array_key_exists('shipping_methods', $data) && $data['shipping_methods'] !== null) {
            $values_3 = [];
            foreach ($data['shipping_methods'] as $value_3) {
                $values_3[] = $this->denormalizer->denormalize($value_3, \MessageBird\Wire\Model\AMBPaymentShippingMethod::class, 'json', $context);
            }
            $object->setShippingMethods($values_3);
        }
        elseif (\array_key_exists('shipping_methods', $data) && $data['shipping_methods'] === null) {
            $object->setShippingMethods(null);
        }
        if (\array_key_exists('fallback_url', $data) && $data['fallback_url'] !== null) {
            $object->setFallbackUrl($data['fallback_url']);
        }
        elseif (\array_key_exists('fallback_url', $data) && $data['fallback_url'] === null) {
            $object->setFallbackUrl(null);
        }
        if (\array_key_exists('template', $data) && $data['template'] !== null) {
            $object->setTemplate($this->denormalizer->denormalize($data['template'], \MessageBird\Wire\Model\AMBPaymentCreateTemplate::class, 'json', $context));
        }
        elseif (\array_key_exists('template', $data) && $data['template'] === null) {
            $object->setTemplate(null);
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        if (!$data->isInitialized('environment')) {
            throw new \MessageBird\Exception\RequestValidationException('required field AMBPaymentCreate.environment missing');
        }
        $dataArray['environment'] = $data->getEnvironment();
        if ($data->isInitialized('description') && null !== $data->getDescription()) {
            $dataArray['description'] = $data->getDescription();
        }
        if (!$data->isInitialized('orderReference')) {
            throw new \MessageBird\Exception\RequestValidationException('required field AMBPaymentCreate.order_reference missing');
        }
        $dataArray['order_reference'] = $data->getOrderReference();
        if (!$data->isInitialized('amount')) {
            throw new \MessageBird\Exception\RequestValidationException('required field AMBPaymentCreate.amount missing');
        }
        $dataArray['amount'] = $data->getAmount();
        if (!$data->isInitialized('currencyCode')) {
            throw new \MessageBird\Exception\RequestValidationException('required field AMBPaymentCreate.currency_code missing');
        }
        $dataArray['currency_code'] = $data->getCurrencyCode();
        if ($data->isInitialized('totalLabel') && null !== $data->getTotalLabel()) {
            $dataArray['total_label'] = $data->getTotalLabel();
        }
        if ($data->isInitialized('lineItems') && null !== $data->getLineItems()) {
            $values = [];
            foreach ($data->getLineItems() as $value) {
                $values[] = $this->normalizer->normalize($value, 'json', $context);
            }
            $dataArray['line_items'] = $values;
        }
        if ($data->isInitialized('shippingContactFields') && null !== $data->getShippingContactFields()) {
            $values_1 = [];
            foreach ($data->getShippingContactFields() as $value_1) {
                $values_1[] = $value_1;
            }
            $dataArray['shipping_contact_fields'] = $values_1;
        }
        if ($data->isInitialized('billingContactFields') && null !== $data->getBillingContactFields()) {
            $values_2 = [];
            foreach ($data->getBillingContactFields() as $value_2) {
                $values_2[] = $value_2;
            }
            $dataArray['billing_contact_fields'] = $values_2;
        }
        if ($data->isInitialized('shippingMethods') && null !== $data->getShippingMethods()) {
            $values_3 = [];
            foreach ($data->getShippingMethods() as $value_3) {
                $values_3[] = $this->normalizer->normalize($value_3, 'json', $context);
            }
            $dataArray['shipping_methods'] = $values_3;
        }
        if ($data->isInitialized('fallbackUrl') && null !== $data->getFallbackUrl()) {
            $dataArray['fallback_url'] = $data->getFallbackUrl();
        }
        if ($data->isInitialized('template') && null !== $data->getTemplate()) {
            $dataArray['template'] = $this->normalizer->normalize($data->getTemplate(), 'json', $context);
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\MessageBird\Wire\Model\AMBPaymentCreate::class => false];
    }
}
