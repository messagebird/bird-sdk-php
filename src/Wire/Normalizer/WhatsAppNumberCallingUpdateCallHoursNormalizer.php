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
class WhatsAppNumberCallingUpdateCallHoursNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \MessageBird\Wire\Model\WhatsAppNumberCallingUpdateCallHours::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \MessageBird\Wire\Model\WhatsAppNumberCallingUpdateCallHours::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \MessageBird\Wire\Model\WhatsAppNumberCallingUpdateCallHours();
        if (null === $data || false === \is_array($data)) {
            return $object;
        }
        if (isset($data['$ref']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('timezone', $data) && $data['timezone'] !== null) {
            $object->setTimezone($data['timezone']);
            unset($data['timezone']);
        }
        elseif (\array_key_exists('timezone', $data) && $data['timezone'] === null) {
            $object->setTimezone(null);
        }
        if (\array_key_exists('weekly', $data) && $data['weekly'] !== null) {
            $object->setWeekly($this->denormalizer->denormalize($data['weekly'], \MessageBird\Wire\Model\WhatsAppNumberCallHoursWeekly::class, 'json', $context));
            unset($data['weekly']);
        }
        elseif (\array_key_exists('weekly', $data) && $data['weekly'] === null) {
            $object->setWeekly(null);
        }
        if (\array_key_exists('holidays', $data) && $data['holidays'] !== null) {
            $values = [];
            foreach ($data['holidays'] as $value) {
                $values[] = $this->denormalizer->denormalize($value, \MessageBird\Wire\Model\WhatsAppNumberCallHoliday::class, 'json', $context);
            }
            $object->setHolidays($values);
            unset($data['holidays']);
        }
        elseif (\array_key_exists('holidays', $data) && $data['holidays'] === null) {
            $object->setHolidays(null);
        }
        foreach ($data as $key => $value_1) {
            if (preg_match('/.*/', (string) $key)) {
                $object[$key] = $value_1;
            }
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        if (!$data->isInitialized('timezone')) {
            throw new \MessageBird\Exception\RequestValidationException('required field WhatsAppNumberCallingUpdateCallHours.timezone missing');
        }
        $dataArray['timezone'] = $data->getTimezone();
        if (!$data->isInitialized('weekly')) {
            throw new \MessageBird\Exception\RequestValidationException('required field WhatsAppNumberCallingUpdateCallHours.weekly missing');
        }
        $dataArray['weekly'] = $this->normalizer->normalize($data->getWeekly(), 'json', $context);
        if (!$data->isInitialized('holidays')) {
            throw new \MessageBird\Exception\RequestValidationException('required field WhatsAppNumberCallingUpdateCallHours.holidays missing');
        }
        $values = [];
        foreach ($data->getHolidays() as $value) {
            $values[] = $this->normalizer->normalize($value, 'json', $context);
        }
        $dataArray['holidays'] = $values;
        foreach ($data as $key => $value_1) {
            if (preg_match('/.*/', (string) $key)) {
                $dataArray[$key] = $value_1;
            }
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\MessageBird\Wire\Model\WhatsAppNumberCallingUpdateCallHours::class => false];
    }
}
