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
class AMBTemplateVersionLanguageApplePayNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \MessageBird\Wire\Model\AMBTemplateVersionLanguageApplePay::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \MessageBird\Wire\Model\AMBTemplateVersionLanguageApplePay::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \MessageBird\Wire\Model\AMBTemplateVersionLanguageApplePay();
        if (null === $data || false === \is_array($data)) {
            return $object;
        }
        if (isset($data['$ref']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('received_message', $data) && $data['received_message'] !== null) {
            $object->setReceivedMessage($this->denormalizer->denormalize($data['received_message'], \MessageBird\Wire\Model\AMBApplePayReceivedMessage::class, 'json', $context));
        }
        elseif (\array_key_exists('received_message', $data) && $data['received_message'] === null) {
            $object->setReceivedMessage(null);
        }
        if (\array_key_exists('reply_message', $data) && $data['reply_message'] !== null) {
            $object->setReplyMessage($this->denormalizer->denormalize($data['reply_message'], \MessageBird\Wire\Model\AMBApplePayReplyMessage::class, 'json', $context));
        }
        elseif (\array_key_exists('reply_message', $data) && $data['reply_message'] === null) {
            $object->setReplyMessage(null);
        }
        if (\array_key_exists('images', $data) && $data['images'] !== null) {
            $values = [];
            foreach ($data['images'] as $value) {
                $values[] = $this->denormalizer->denormalize($value, \MessageBird\Wire\Model\AMBNativeImage::class, 'json', $context);
            }
            $object->setImages($values);
        }
        elseif (\array_key_exists('images', $data) && $data['images'] === null) {
            $object->setImages(null);
        }
        if (\array_key_exists('total_label', $data) && $data['total_label'] !== null) {
            $object->setTotalLabel($data['total_label']);
        }
        elseif (\array_key_exists('total_label', $data) && $data['total_label'] === null) {
            $object->setTotalLabel(null);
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
        if (\array_key_exists('fallback_url', $data) && $data['fallback_url'] !== null) {
            $object->setFallbackUrl($data['fallback_url']);
        }
        elseif (\array_key_exists('fallback_url', $data) && $data['fallback_url'] === null) {
            $object->setFallbackUrl(null);
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        if (!$data->isInitialized('receivedMessage')) {
            throw new \MessageBird\Exception\RequestValidationException('required field AMBTemplateVersionLanguageApplePay.received_message missing');
        }
        $dataArray['received_message'] = $this->normalizer->normalize($data->getReceivedMessage(), 'json', $context);
        if (!$data->isInitialized('replyMessage')) {
            throw new \MessageBird\Exception\RequestValidationException('required field AMBTemplateVersionLanguageApplePay.reply_message missing');
        }
        $dataArray['reply_message'] = $this->normalizer->normalize($data->getReplyMessage(), 'json', $context);
        if (!$data->isInitialized('images')) {
            throw new \MessageBird\Exception\RequestValidationException('required field AMBTemplateVersionLanguageApplePay.images missing');
        }
        $values = [];
        foreach ($data->getImages() as $value) {
            $values[] = $this->normalizer->normalize($value, 'json', $context);
        }
        $dataArray['images'] = $values;
        if ($data->isInitialized('totalLabel') && null !== $data->getTotalLabel()) {
            $dataArray['total_label'] = $data->getTotalLabel();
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
        if ($data->isInitialized('fallbackUrl') && null !== $data->getFallbackUrl()) {
            $dataArray['fallback_url'] = $data->getFallbackUrl();
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\MessageBird\Wire\Model\AMBTemplateVersionLanguageApplePay::class => false];
    }
}
