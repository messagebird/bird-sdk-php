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
class EmailCompetitivePricingEstimatePriceNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \MessageBird\Wire\Model\EmailCompetitivePricingEstimatePrice::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \MessageBird\Wire\Model\EmailCompetitivePricingEstimatePrice::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \MessageBird\Wire\Model\EmailCompetitivePricingEstimatePrice();
        if (null === $data || false === \is_array($data)) {
            return $object;
        }
        if (isset($data['$ref']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('billable_units', $data) && $data['billable_units'] !== null) {
            $object->setBillableUnits($data['billable_units']);
        }
        elseif (\array_key_exists('billable_units', $data) && $data['billable_units'] === null) {
            $object->setBillableUnits(null);
        }
        if (\array_key_exists('unit_price', $data) && $data['unit_price'] !== null) {
            $object->setUnitPrice($this->denormalizer->denormalize($data['unit_price'], \MessageBird\Wire\Model\Money::class, 'json', $context));
        }
        elseif (\array_key_exists('unit_price', $data) && $data['unit_price'] === null) {
            $object->setUnitPrice(null);
        }
        if (\array_key_exists('net_amount', $data) && $data['net_amount'] !== null) {
            $object->setNetAmount($this->denormalizer->denormalize($data['net_amount'], \MessageBird\Wire\Model\Money::class, 'json', $context));
        }
        elseif (\array_key_exists('net_amount', $data) && $data['net_amount'] === null) {
            $object->setNetAmount(null);
        }
        if (\array_key_exists('tax_rate', $data) && $data['tax_rate'] !== null) {
            $object->setTaxRate($data['tax_rate']);
        }
        elseif (\array_key_exists('tax_rate', $data) && $data['tax_rate'] === null) {
            $object->setTaxRate(null);
        }
        if (\array_key_exists('tax_amount', $data) && $data['tax_amount'] !== null) {
            $object->setTaxAmount($this->denormalizer->denormalize($data['tax_amount'], \MessageBird\Wire\Model\Money::class, 'json', $context));
        }
        elseif (\array_key_exists('tax_amount', $data) && $data['tax_amount'] === null) {
            $object->setTaxAmount(null);
        }
        if (\array_key_exists('gross_amount', $data) && $data['gross_amount'] !== null) {
            $object->setGrossAmount($this->denormalizer->denormalize($data['gross_amount'], \MessageBird\Wire\Model\Money::class, 'json', $context));
        }
        elseif (\array_key_exists('gross_amount', $data) && $data['gross_amount'] === null) {
            $object->setGrossAmount(null);
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        if (!$data->isInitialized('unitPrice')) {
            throw new \MessageBird\Exception\RequestValidationException('required field EmailCompetitivePricingEstimatePrice.unit_price missing');
        }
        $dataArray['unit_price'] = $this->normalizer->normalize($data->getUnitPrice(), 'json', $context);
        if (!$data->isInitialized('netAmount')) {
            throw new \MessageBird\Exception\RequestValidationException('required field EmailCompetitivePricingEstimatePrice.net_amount missing');
        }
        $dataArray['net_amount'] = $this->normalizer->normalize($data->getNetAmount(), 'json', $context);
        if (!$data->isInitialized('taxAmount')) {
            throw new \MessageBird\Exception\RequestValidationException('required field EmailCompetitivePricingEstimatePrice.tax_amount missing');
        }
        $dataArray['tax_amount'] = $this->normalizer->normalize($data->getTaxAmount(), 'json', $context);
        if (!$data->isInitialized('grossAmount')) {
            throw new \MessageBird\Exception\RequestValidationException('required field EmailCompetitivePricingEstimatePrice.gross_amount missing');
        }
        $dataArray['gross_amount'] = $this->normalizer->normalize($data->getGrossAmount(), 'json', $context);
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\MessageBird\Wire\Model\EmailCompetitivePricingEstimatePrice::class => false];
    }
}
