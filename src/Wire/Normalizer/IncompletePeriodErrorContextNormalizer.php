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
class IncompletePeriodErrorContextNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \MessageBird\Wire\Model\IncompletePeriodErrorContext::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \MessageBird\Wire\Model\IncompletePeriodErrorContext::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \MessageBird\Wire\Model\IncompletePeriodErrorContext();
        if (null === $data || false === \is_array($data)) {
            return $object;
        }
        if (isset($data['$ref']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('tag_name', $data) && $data['tag_name'] !== null) {
            $object->setTagName($data['tag_name']);
        }
        elseif (\array_key_exists('tag_name', $data) && $data['tag_name'] === null) {
            $object->setTagName(null);
        }
        if (\array_key_exists('from', $data) && $data['from'] !== null) {
            $object->setFrom(new \DateTime($data['from']));
        }
        elseif (\array_key_exists('from', $data) && $data['from'] === null) {
            $object->setFrom(null);
        }
        if (\array_key_exists('to', $data) && $data['to'] !== null) {
            $object->setTo(new \DateTime($data['to']));
        }
        elseif (\array_key_exists('to', $data) && $data['to'] === null) {
            $object->setTo(null);
        }
        if (\array_key_exists('reason', $data) && $data['reason'] !== null) {
            $object->setReason($data['reason']);
        }
        elseif (\array_key_exists('reason', $data) && $data['reason'] === null) {
            $object->setReason(null);
        }
        if (\array_key_exists('window', $data) && $data['window'] !== null) {
            $object->setWindow($data['window']);
        }
        elseif (\array_key_exists('window', $data) && $data['window'] === null) {
            $object->setWindow(null);
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        if ($data->isInitialized('tagName') && null !== $data->getTagName()) {
            $dataArray['tag_name'] = $data->getTagName();
        }
        if (!$data->isInitialized('from')) {
            throw new \MessageBird\Exception\RequestValidationException('required field IncompletePeriodErrorContext.from missing');
        }
        $dataArray['from'] = $data->getFrom()->format('Y-m-d\TH:i:sP');
        if (!$data->isInitialized('to')) {
            throw new \MessageBird\Exception\RequestValidationException('required field IncompletePeriodErrorContext.to missing');
        }
        $dataArray['to'] = $data->getTo()->format('Y-m-d\TH:i:sP');
        if (!$data->isInitialized('reason')) {
            throw new \MessageBird\Exception\RequestValidationException('required field IncompletePeriodErrorContext.reason missing');
        }
        $dataArray['reason'] = $data->getReason();
        if (!$data->isInitialized('window')) {
            throw new \MessageBird\Exception\RequestValidationException('required field IncompletePeriodErrorContext.window missing');
        }
        $dataArray['window'] = $data->getWindow();
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\MessageBird\Wire\Model\IncompletePeriodErrorContext::class => false];
    }
}
