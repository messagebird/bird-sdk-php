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
class WhatsAppNumberCallHoursWeeklyNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \MessageBird\Wire\Model\WhatsAppNumberCallHoursWeekly::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \MessageBird\Wire\Model\WhatsAppNumberCallHoursWeekly::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \MessageBird\Wire\Model\WhatsAppNumberCallHoursWeekly();
        if (null === $data || false === \is_array($data)) {
            return $object;
        }
        if (isset($data['$ref']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('monday', $data) && $data['monday'] !== null) {
            $values = [];
            foreach ($data['monday'] as $value) {
                $values[] = $this->denormalizer->denormalize($value, \MessageBird\Wire\Model\WhatsAppNumberCallHoursRange::class, 'json', $context);
            }
            $object->setMonday($values);
        }
        elseif (\array_key_exists('monday', $data) && $data['monday'] === null) {
            $object->setMonday(null);
        }
        if (\array_key_exists('tuesday', $data) && $data['tuesday'] !== null) {
            $values_1 = [];
            foreach ($data['tuesday'] as $value_1) {
                $values_1[] = $this->denormalizer->denormalize($value_1, \MessageBird\Wire\Model\WhatsAppNumberCallHoursRange::class, 'json', $context);
            }
            $object->setTuesday($values_1);
        }
        elseif (\array_key_exists('tuesday', $data) && $data['tuesday'] === null) {
            $object->setTuesday(null);
        }
        if (\array_key_exists('wednesday', $data) && $data['wednesday'] !== null) {
            $values_2 = [];
            foreach ($data['wednesday'] as $value_2) {
                $values_2[] = $this->denormalizer->denormalize($value_2, \MessageBird\Wire\Model\WhatsAppNumberCallHoursRange::class, 'json', $context);
            }
            $object->setWednesday($values_2);
        }
        elseif (\array_key_exists('wednesday', $data) && $data['wednesday'] === null) {
            $object->setWednesday(null);
        }
        if (\array_key_exists('thursday', $data) && $data['thursday'] !== null) {
            $values_3 = [];
            foreach ($data['thursday'] as $value_3) {
                $values_3[] = $this->denormalizer->denormalize($value_3, \MessageBird\Wire\Model\WhatsAppNumberCallHoursRange::class, 'json', $context);
            }
            $object->setThursday($values_3);
        }
        elseif (\array_key_exists('thursday', $data) && $data['thursday'] === null) {
            $object->setThursday(null);
        }
        if (\array_key_exists('friday', $data) && $data['friday'] !== null) {
            $values_4 = [];
            foreach ($data['friday'] as $value_4) {
                $values_4[] = $this->denormalizer->denormalize($value_4, \MessageBird\Wire\Model\WhatsAppNumberCallHoursRange::class, 'json', $context);
            }
            $object->setFriday($values_4);
        }
        elseif (\array_key_exists('friday', $data) && $data['friday'] === null) {
            $object->setFriday(null);
        }
        if (\array_key_exists('saturday', $data) && $data['saturday'] !== null) {
            $values_5 = [];
            foreach ($data['saturday'] as $value_5) {
                $values_5[] = $this->denormalizer->denormalize($value_5, \MessageBird\Wire\Model\WhatsAppNumberCallHoursRange::class, 'json', $context);
            }
            $object->setSaturday($values_5);
        }
        elseif (\array_key_exists('saturday', $data) && $data['saturday'] === null) {
            $object->setSaturday(null);
        }
        if (\array_key_exists('sunday', $data) && $data['sunday'] !== null) {
            $values_6 = [];
            foreach ($data['sunday'] as $value_6) {
                $values_6[] = $this->denormalizer->denormalize($value_6, \MessageBird\Wire\Model\WhatsAppNumberCallHoursRange::class, 'json', $context);
            }
            $object->setSunday($values_6);
        }
        elseif (\array_key_exists('sunday', $data) && $data['sunday'] === null) {
            $object->setSunday(null);
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        if (!$data->isInitialized('monday')) {
            throw new \MessageBird\Exception\RequestValidationException('required field WhatsAppNumberCallHoursWeekly.monday missing');
        }
        $values = [];
        foreach ($data->getMonday() as $value) {
            $values[] = $this->normalizer->normalize($value, 'json', $context);
        }
        $dataArray['monday'] = $values;
        if (!$data->isInitialized('tuesday')) {
            throw new \MessageBird\Exception\RequestValidationException('required field WhatsAppNumberCallHoursWeekly.tuesday missing');
        }
        $values_1 = [];
        foreach ($data->getTuesday() as $value_1) {
            $values_1[] = $this->normalizer->normalize($value_1, 'json', $context);
        }
        $dataArray['tuesday'] = $values_1;
        if (!$data->isInitialized('wednesday')) {
            throw new \MessageBird\Exception\RequestValidationException('required field WhatsAppNumberCallHoursWeekly.wednesday missing');
        }
        $values_2 = [];
        foreach ($data->getWednesday() as $value_2) {
            $values_2[] = $this->normalizer->normalize($value_2, 'json', $context);
        }
        $dataArray['wednesday'] = $values_2;
        if (!$data->isInitialized('thursday')) {
            throw new \MessageBird\Exception\RequestValidationException('required field WhatsAppNumberCallHoursWeekly.thursday missing');
        }
        $values_3 = [];
        foreach ($data->getThursday() as $value_3) {
            $values_3[] = $this->normalizer->normalize($value_3, 'json', $context);
        }
        $dataArray['thursday'] = $values_3;
        if (!$data->isInitialized('friday')) {
            throw new \MessageBird\Exception\RequestValidationException('required field WhatsAppNumberCallHoursWeekly.friday missing');
        }
        $values_4 = [];
        foreach ($data->getFriday() as $value_4) {
            $values_4[] = $this->normalizer->normalize($value_4, 'json', $context);
        }
        $dataArray['friday'] = $values_4;
        if (!$data->isInitialized('saturday')) {
            throw new \MessageBird\Exception\RequestValidationException('required field WhatsAppNumberCallHoursWeekly.saturday missing');
        }
        $values_5 = [];
        foreach ($data->getSaturday() as $value_5) {
            $values_5[] = $this->normalizer->normalize($value_5, 'json', $context);
        }
        $dataArray['saturday'] = $values_5;
        if (!$data->isInitialized('sunday')) {
            throw new \MessageBird\Exception\RequestValidationException('required field WhatsAppNumberCallHoursWeekly.sunday missing');
        }
        $values_6 = [];
        foreach ($data->getSunday() as $value_6) {
            $values_6[] = $this->normalizer->normalize($value_6, 'json', $context);
        }
        $dataArray['sunday'] = $values_6;
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\MessageBird\Wire\Model\WhatsAppNumberCallHoursWeekly::class => false];
    }
}
