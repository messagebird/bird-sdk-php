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
class AMBPaymentNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \MessageBird\Wire\Model\AMBPayment::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \MessageBird\Wire\Model\AMBPayment::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \MessageBird\Wire\Model\AMBPayment();
        if (null === $data || false === \is_array($data)) {
            return $object;
        }
        if (isset($data['$ref']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('simulated', $data) && \is_int($data['simulated'])) {
            $data['simulated'] = (bool) $data['simulated'];
        }
        if (\array_key_exists('id', $data) && $data['id'] !== null) {
            $object->setId($data['id']);
        }
        elseif (\array_key_exists('id', $data) && $data['id'] === null) {
            $object->setId(null);
        }
        if (\array_key_exists('conversation_id', $data) && $data['conversation_id'] !== null) {
            $object->setConversationId($data['conversation_id']);
        }
        elseif (\array_key_exists('conversation_id', $data) && $data['conversation_id'] === null) {
            $object->setConversationId(null);
        }
        if (\array_key_exists('business_account_id', $data) && $data['business_account_id'] !== null) {
            $object->setBusinessAccountId($data['business_account_id']);
        }
        elseif (\array_key_exists('business_account_id', $data) && $data['business_account_id'] === null) {
            $object->setBusinessAccountId(null);
        }
        if (\array_key_exists('connection_id', $data) && $data['connection_id'] !== null) {
            $object->setConnectionId($data['connection_id']);
        }
        elseif (\array_key_exists('connection_id', $data) && $data['connection_id'] === null) {
            $object->setConnectionId(null);
        }
        if (\array_key_exists('provider', $data) && $data['provider'] !== null) {
            $object->setProvider($data['provider']);
        }
        elseif (\array_key_exists('provider', $data) && $data['provider'] === null) {
            $object->setProvider(null);
        }
        if (\array_key_exists('environment', $data) && $data['environment'] !== null) {
            $object->setEnvironment($data['environment']);
        }
        elseif (\array_key_exists('environment', $data) && $data['environment'] === null) {
            $object->setEnvironment(null);
        }
        if (\array_key_exists('simulated', $data) && $data['simulated'] !== null) {
            $object->setSimulated($data['simulated']);
        }
        elseif (\array_key_exists('simulated', $data) && $data['simulated'] === null) {
            $object->setSimulated(null);
        }
        if (\array_key_exists('method', $data) && $data['method'] !== null) {
            $object->setMethod($data['method']);
        }
        elseif (\array_key_exists('method', $data) && $data['method'] === null) {
            $object->setMethod(null);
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
        if (\array_key_exists('total_amount', $data) && $data['total_amount'] !== null) {
            $object->setTotalAmount($data['total_amount']);
        }
        elseif (\array_key_exists('total_amount', $data) && $data['total_amount'] === null) {
            $object->setTotalAmount(null);
        }
        if (\array_key_exists('currency_code', $data) && $data['currency_code'] !== null) {
            $object->setCurrencyCode($data['currency_code']);
        }
        elseif (\array_key_exists('currency_code', $data) && $data['currency_code'] === null) {
            $object->setCurrencyCode(null);
        }
        if (\array_key_exists('shipping_contact_fields', $data) && $data['shipping_contact_fields'] !== null) {
            $values = [];
            foreach ($data['shipping_contact_fields'] as $value) {
                $values[] = $value;
            }
            $object->setShippingContactFields($values);
        }
        elseif (\array_key_exists('shipping_contact_fields', $data) && $data['shipping_contact_fields'] === null) {
            $object->setShippingContactFields(null);
        }
        if (\array_key_exists('billing_contact_fields', $data) && $data['billing_contact_fields'] !== null) {
            $values_1 = [];
            foreach ($data['billing_contact_fields'] as $value_1) {
                $values_1[] = $value_1;
            }
            $object->setBillingContactFields($values_1);
        }
        elseif (\array_key_exists('billing_contact_fields', $data) && $data['billing_contact_fields'] === null) {
            $object->setBillingContactFields(null);
        }
        if (\array_key_exists('checkout', $data) && $data['checkout'] !== null) {
            $object->setCheckout($this->denormalizer->denormalize($data['checkout'], \MessageBird\Wire\Model\AMBPaymentCheckout::class, 'json', $context));
        }
        elseif (\array_key_exists('checkout', $data) && $data['checkout'] === null) {
            $object->setCheckout(null);
        }
        if (\array_key_exists('fallback_url', $data) && $data['fallback_url'] !== null) {
            $object->setFallbackUrl($data['fallback_url']);
        }
        elseif (\array_key_exists('fallback_url', $data) && $data['fallback_url'] === null) {
            $object->setFallbackUrl(null);
        }
        if (\array_key_exists('shipping_method', $data) && $data['shipping_method'] !== null) {
            $object->setShippingMethod($this->denormalizer->denormalize($data['shipping_method'], \MessageBird\Wire\Model\AMBPaymentShippingMethod::class, 'json', $context));
        }
        elseif (\array_key_exists('shipping_method', $data) && $data['shipping_method'] === null) {
            $object->setShippingMethod(null);
        }
        if (\array_key_exists('shipping_contact', $data) && $data['shipping_contact'] !== null) {
            $object->setShippingContact($this->denormalizer->denormalize($data['shipping_contact'], \MessageBird\Wire\Model\AMBPaymentShippingContact::class, 'json', $context));
        }
        elseif (\array_key_exists('shipping_contact', $data) && $data['shipping_contact'] === null) {
            $object->setShippingContact(null);
        }
        if (\array_key_exists('billing_contact', $data) && $data['billing_contact'] !== null) {
            $object->setBillingContact($this->denormalizer->denormalize($data['billing_contact'], \MessageBird\Wire\Model\AMBPaymentBillingContact::class, 'json', $context));
        }
        elseif (\array_key_exists('billing_contact', $data) && $data['billing_contact'] === null) {
            $object->setBillingContact(null);
        }
        if (\array_key_exists('status', $data) && $data['status'] !== null) {
            $object->setStatus($data['status']);
        }
        elseif (\array_key_exists('status', $data) && $data['status'] === null) {
            $object->setStatus(null);
        }
        if (\array_key_exists('message_id', $data) && $data['message_id'] !== null) {
            $object->setMessageId($data['message_id']);
        }
        elseif (\array_key_exists('message_id', $data) && $data['message_id'] === null) {
            $object->setMessageId(null);
        }
        if (\array_key_exists('expires_at', $data) && $data['expires_at'] !== null) {
            $object->setExpiresAt(new \DateTime($data['expires_at']));
        }
        elseif (\array_key_exists('expires_at', $data) && $data['expires_at'] === null) {
            $object->setExpiresAt(null);
        }
        if (\array_key_exists('last_error', $data) && $data['last_error'] !== null) {
            $object->setLastError($this->denormalizer->denormalize($data['last_error'], \MessageBird\Wire\Model\AMBPaymentLastError::class, 'json', $context));
        }
        elseif (\array_key_exists('last_error', $data) && $data['last_error'] === null) {
            $object->setLastError(null);
        }
        if (\array_key_exists('verified_at', $data) && $data['verified_at'] !== null) {
            $object->setVerifiedAt(new \DateTime($data['verified_at']));
        }
        elseif (\array_key_exists('verified_at', $data) && $data['verified_at'] === null) {
            $object->setVerifiedAt(null);
        }
        if (\array_key_exists('provider_account_reference', $data) && $data['provider_account_reference'] !== null) {
            $object->setProviderAccountReference($data['provider_account_reference']);
        }
        elseif (\array_key_exists('provider_account_reference', $data) && $data['provider_account_reference'] === null) {
            $object->setProviderAccountReference(null);
        }
        if (\array_key_exists('provider_reference', $data) && $data['provider_reference'] !== null) {
            $object->setProviderReference($data['provider_reference']);
        }
        elseif (\array_key_exists('provider_reference', $data) && $data['provider_reference'] === null) {
            $object->setProviderReference(null);
        }
        if (\array_key_exists('created_at', $data) && $data['created_at'] !== null) {
            $object->setCreatedAt(new \DateTime($data['created_at']));
        }
        elseif (\array_key_exists('created_at', $data) && $data['created_at'] === null) {
            $object->setCreatedAt(null);
        }
        if (\array_key_exists('updated_at', $data) && $data['updated_at'] !== null) {
            $object->setUpdatedAt(new \DateTime($data['updated_at']));
        }
        elseif (\array_key_exists('updated_at', $data) && $data['updated_at'] === null) {
            $object->setUpdatedAt(null);
        }
        if (\array_key_exists('version', $data) && $data['version'] !== null) {
            $object->setVersion($data['version']);
        }
        elseif (\array_key_exists('version', $data) && $data['version'] === null) {
            $object->setVersion(null);
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        if (!$data->isInitialized('id')) {
            throw new \MessageBird\Exception\RequestValidationException('required field AMBPayment.id missing');
        }
        $dataArray['id'] = $data->getId();
        if (!$data->isInitialized('conversationId')) {
            throw new \MessageBird\Exception\RequestValidationException('required field AMBPayment.conversation_id missing');
        }
        $dataArray['conversation_id'] = $data->getConversationId();
        if (!$data->isInitialized('businessAccountId')) {
            throw new \MessageBird\Exception\RequestValidationException('required field AMBPayment.business_account_id missing');
        }
        $dataArray['business_account_id'] = $data->getBusinessAccountId();
        if (!$data->isInitialized('connectionId')) {
            throw new \MessageBird\Exception\RequestValidationException('required field AMBPayment.connection_id missing');
        }
        $dataArray['connection_id'] = $data->getConnectionId();
        if (!$data->isInitialized('provider')) {
            throw new \MessageBird\Exception\RequestValidationException('required field AMBPayment.provider missing');
        }
        $dataArray['provider'] = $data->getProvider();
        if (!$data->isInitialized('environment')) {
            throw new \MessageBird\Exception\RequestValidationException('required field AMBPayment.environment missing');
        }
        $dataArray['environment'] = $data->getEnvironment();
        if (!$data->isInitialized('simulated')) {
            throw new \MessageBird\Exception\RequestValidationException('required field AMBPayment.simulated missing');
        }
        $dataArray['simulated'] = $data->getSimulated();
        if (!$data->isInitialized('method')) {
            throw new \MessageBird\Exception\RequestValidationException('required field AMBPayment.method missing');
        }
        $dataArray['method'] = $data->getMethod();
        if ($data->isInitialized('description') && null !== $data->getDescription()) {
            $dataArray['description'] = $data->getDescription();
        }
        if (!$data->isInitialized('orderReference')) {
            throw new \MessageBird\Exception\RequestValidationException('required field AMBPayment.order_reference missing');
        }
        $dataArray['order_reference'] = $data->getOrderReference();
        if (!$data->isInitialized('amount')) {
            throw new \MessageBird\Exception\RequestValidationException('required field AMBPayment.amount missing');
        }
        $dataArray['amount'] = $data->getAmount();
        if ($data->isInitialized('totalAmount') && null !== $data->getTotalAmount()) {
            $dataArray['total_amount'] = $data->getTotalAmount();
        }
        if (!$data->isInitialized('currencyCode')) {
            throw new \MessageBird\Exception\RequestValidationException('required field AMBPayment.currency_code missing');
        }
        $dataArray['currency_code'] = $data->getCurrencyCode();
        if ($data->isInitialized('shippingContactFields') && null !== $data->getShippingContactFields()) {
            $values = [];
            foreach ($data->getShippingContactFields() as $value) {
                $values[] = $value;
            }
            $dataArray['shipping_contact_fields'] = $values;
        }
        if ($data->isInitialized('billingContactFields') && null !== $data->getBillingContactFields()) {
            $values_1 = [];
            foreach ($data->getBillingContactFields() as $value_1) {
                $values_1[] = $value_1;
            }
            $dataArray['billing_contact_fields'] = $values_1;
        }
        if ($data->isInitialized('checkout') && null !== $data->getCheckout()) {
            $dataArray['checkout'] = $this->normalizer->normalize($data->getCheckout(), 'json', $context);
        }
        if ($data->isInitialized('fallbackUrl') && null !== $data->getFallbackUrl()) {
            $dataArray['fallback_url'] = $data->getFallbackUrl();
        }
        if ($data->isInitialized('shippingMethod')) {
            $dataArray['shipping_method'] = $this->normalizer->normalize($data->getShippingMethod(), 'json', $context);
        }
        if ($data->isInitialized('shippingContact')) {
            $dataArray['shipping_contact'] = $this->normalizer->normalize($data->getShippingContact(), 'json', $context);
        }
        if ($data->isInitialized('billingContact')) {
            $dataArray['billing_contact'] = $this->normalizer->normalize($data->getBillingContact(), 'json', $context);
        }
        if (!$data->isInitialized('status')) {
            throw new \MessageBird\Exception\RequestValidationException('required field AMBPayment.status missing');
        }
        $dataArray['status'] = $data->getStatus();
        if (!$data->isInitialized('messageId')) {
            throw new \MessageBird\Exception\RequestValidationException('required field AMBPayment.message_id missing');
        }
        $dataArray['message_id'] = $data->getMessageId();
        if (!$data->isInitialized('expiresAt')) {
            throw new \MessageBird\Exception\RequestValidationException('required field AMBPayment.expires_at missing');
        }
        $dataArray['expires_at'] = $data->getExpiresAt()->format('Y-m-d\TH:i:sP');
        if (!$data->isInitialized('lastError')) {
            throw new \MessageBird\Exception\RequestValidationException('required field AMBPayment.last_error missing');
        }
        $dataArray['last_error'] = $this->normalizer->normalize($data->getLastError(), 'json', $context);
        if (!$data->isInitialized('verifiedAt')) {
            throw new \MessageBird\Exception\RequestValidationException('required field AMBPayment.verified_at missing');
        }
        $dataArray['verified_at'] = $data->getVerifiedAt()?->format('Y-m-d\TH:i:sP');
        if ($data->isInitialized('providerAccountReference') && null !== $data->getProviderAccountReference()) {
            $dataArray['provider_account_reference'] = $data->getProviderAccountReference();
        }
        if (!$data->isInitialized('providerReference')) {
            throw new \MessageBird\Exception\RequestValidationException('required field AMBPayment.provider_reference missing');
        }
        $dataArray['provider_reference'] = $data->getProviderReference();
        if (!$data->isInitialized('createdAt')) {
            throw new \MessageBird\Exception\RequestValidationException('required field AMBPayment.created_at missing');
        }
        $dataArray['created_at'] = $data->getCreatedAt()->format('Y-m-d\TH:i:sP');
        if (!$data->isInitialized('updatedAt')) {
            throw new \MessageBird\Exception\RequestValidationException('required field AMBPayment.updated_at missing');
        }
        $dataArray['updated_at'] = $data->getUpdatedAt()->format('Y-m-d\TH:i:sP');
        if (!$data->isInitialized('version')) {
            throw new \MessageBird\Exception\RequestValidationException('required field AMBPayment.version missing');
        }
        $dataArray['version'] = $data->getVersion();
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\MessageBird\Wire\Model\AMBPayment::class => false];
    }
}
