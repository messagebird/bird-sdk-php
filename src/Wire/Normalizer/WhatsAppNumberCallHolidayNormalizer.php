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
class WhatsAppNumberCallHolidayNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \MessageBird\Wire\Model\WhatsAppNumberCallHoliday::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \MessageBird\Wire\Model\WhatsAppNumberCallHoliday::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \MessageBird\Wire\Model\WhatsAppNumberCallHoliday();
        if (null === $data || false === \is_array($data)) {
            return $object;
        }
        if (isset($data['$ref']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('date', $data) && $data['date'] !== null) {
            $object->setDate(\DateTime::createFromFormat('Y-m-d', $data['date'])->setTime(0, 0, 0));
        }
        elseif (\array_key_exists('date', $data) && $data['date'] === null) {
            $object->setDate(null);
        }
        if (\array_key_exists('start', $data) && $data['start'] !== null) {
            $object->setStart($data['start']);
        }
        elseif (\array_key_exists('start', $data) && $data['start'] === null) {
            $object->setStart(null);
        }
        if (\array_key_exists('end', $data) && $data['end'] !== null) {
            $object->setEnd($data['end']);
        }
        elseif (\array_key_exists('end', $data) && $data['end'] === null) {
            $object->setEnd(null);
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        if (!$data->isInitialized('date')) {
            throw new \MessageBird\Exception\RequestValidationException('required field WhatsAppNumberCallHoliday.date missing');
        }
        $dataArray['date'] = $data->getDate()->format('Y-m-d');
        if (!$data->isInitialized('start')) {
            throw new \MessageBird\Exception\RequestValidationException('required field WhatsAppNumberCallHoliday.start missing');
        }
        $dataArray['start'] = $data->getStart();
        if (!$data->isInitialized('end')) {
            throw new \MessageBird\Exception\RequestValidationException('required field WhatsAppNumberCallHoliday.end missing');
        }
        $dataArray['end'] = $data->getEnd();
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\MessageBird\Wire\Model\WhatsAppNumberCallHoliday::class => false];
    }
}
