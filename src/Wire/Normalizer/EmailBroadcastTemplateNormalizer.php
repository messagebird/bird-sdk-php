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
class EmailBroadcastTemplateNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \MessageBird\Wire\Model\EmailBroadcastTemplate::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \MessageBird\Wire\Model\EmailBroadcastTemplate::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \MessageBird\Wire\Model\EmailBroadcastTemplate();
        if (null === $data || false === \is_array($data)) {
            return $object;
        }
        if (isset($data['$ref']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('id', $data) && $data['id'] !== null) {
            $object->setId($data['id']);
            unset($data['id']);
        }
        elseif (\array_key_exists('id', $data) && $data['id'] === null) {
            $object->setId(null);
        }
        if (\array_key_exists('language', $data) && $data['language'] !== null) {
            $object->setLanguage($data['language']);
            unset($data['language']);
        }
        elseif (\array_key_exists('language', $data) && $data['language'] === null) {
            $object->setLanguage(null);
        }
        if (\array_key_exists('version_id', $data) && $data['version_id'] !== null) {
            $object->setVersionId($data['version_id']);
            unset($data['version_id']);
        }
        elseif (\array_key_exists('version_id', $data) && $data['version_id'] === null) {
            $object->setVersionId(null);
        }
        if (\array_key_exists('parameters', $data) && $data['parameters'] !== null) {
            $values = new \ArrayObject([], \ArrayObject::ARRAY_AS_PROPS);
            foreach ($data['parameters'] as $key => $value) {
                $values[$key] = $value;
            }
            $object->setParameters($values);
            unset($data['parameters']);
        }
        elseif (\array_key_exists('parameters', $data) && $data['parameters'] === null) {
            $object->setParameters(null);
        }
        if (\array_key_exists('parameter_overrides', $data) && $data['parameter_overrides'] !== null) {
            $values_1 = new \ArrayObject([], \ArrayObject::ARRAY_AS_PROPS);
            foreach ($data['parameter_overrides'] as $key_1 => $value_1) {
                $values_2 = new \ArrayObject([], \ArrayObject::ARRAY_AS_PROPS);
                foreach ($value_1 as $key_2 => $value_2) {
                    $values_2[$key_2] = $value_2;
                }
                $values_1[$key_1] = $values_2;
            }
            $object->setParameterOverrides($values_1);
            unset($data['parameter_overrides']);
        }
        elseif (\array_key_exists('parameter_overrides', $data) && $data['parameter_overrides'] === null) {
            $object->setParameterOverrides(null);
        }
        if (\array_key_exists('parameter_bindings', $data) && $data['parameter_bindings'] !== null) {
            $values_3 = new \ArrayObject([], \ArrayObject::ARRAY_AS_PROPS);
            foreach ($data['parameter_bindings'] as $key_3 => $value_3) {
                $values_3[$key_3] = $value_3;
            }
            $object->setParameterBindings($values_3);
            unset($data['parameter_bindings']);
        }
        elseif (\array_key_exists('parameter_bindings', $data) && $data['parameter_bindings'] === null) {
            $object->setParameterBindings(null);
        }
        if (\array_key_exists('parameter_binding_overrides', $data) && $data['parameter_binding_overrides'] !== null) {
            $values_4 = new \ArrayObject([], \ArrayObject::ARRAY_AS_PROPS);
            foreach ($data['parameter_binding_overrides'] as $key_4 => $value_4) {
                $values_5 = new \ArrayObject([], \ArrayObject::ARRAY_AS_PROPS);
                foreach ($value_4 as $key_5 => $value_5) {
                    $values_5[$key_5] = $value_5;
                }
                $values_4[$key_4] = $values_5;
            }
            $object->setParameterBindingOverrides($values_4);
            unset($data['parameter_binding_overrides']);
        }
        elseif (\array_key_exists('parameter_binding_overrides', $data) && $data['parameter_binding_overrides'] === null) {
            $object->setParameterBindingOverrides(null);
        }
        foreach ($data as $key_6 => $value_6) {
            if (preg_match('/.*/', (string) $key_6)) {
                $object[$key_6] = $value_6;
            }
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        if (!$data->isInitialized('id')) {
            throw new \MessageBird\Exception\RequestValidationException('required field EmailBroadcastTemplate.id missing');
        }
        $dataArray['id'] = $data->getId();
        if ($data->isInitialized('language')) {
            $dataArray['language'] = $data->getLanguage();
        }
        if ($data->isInitialized('parameters') && null !== $data->getParameters()) {
            $values = [];
            foreach ($data->getParameters() as $key => $value) {
                $values[$key] = $value;
            }
            $dataArray['parameters'] = (object) $values;
        }
        if ($data->isInitialized('parameterOverrides') && null !== $data->getParameterOverrides()) {
            $values_1 = [];
            foreach ($data->getParameterOverrides() as $key_1 => $value_1) {
                $values_2 = [];
                foreach ($value_1 as $key_2 => $value_2) {
                    $values_2[$key_2] = $value_2;
                }
                $values_1[$key_1] = (object) $values_2;
            }
            $dataArray['parameter_overrides'] = (object) $values_1;
        }
        if ($data->isInitialized('parameterBindings') && null !== $data->getParameterBindings()) {
            $values_3 = [];
            foreach ($data->getParameterBindings() as $key_3 => $value_3) {
                $values_3[$key_3] = $value_3;
            }
            $dataArray['parameter_bindings'] = (object) $values_3;
        }
        if ($data->isInitialized('parameterBindingOverrides') && null !== $data->getParameterBindingOverrides()) {
            $values_4 = [];
            foreach ($data->getParameterBindingOverrides() as $key_4 => $value_4) {
                $values_5 = [];
                foreach ($value_4 as $key_5 => $value_5) {
                    $values_5[$key_5] = $value_5;
                }
                $values_4[$key_4] = (object) $values_5;
            }
            $dataArray['parameter_binding_overrides'] = (object) $values_4;
        }
        foreach ($data as $key_6 => $value_6) {
            if (preg_match('/.*/', (string) $key_6)) {
                $dataArray[$key_6] = $value_6;
            }
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\MessageBird\Wire\Model\EmailBroadcastTemplate::class => false];
    }
}
