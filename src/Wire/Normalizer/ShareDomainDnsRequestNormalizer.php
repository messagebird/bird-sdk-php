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
class ShareDomainDnsRequestNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \MessageBird\Wire\Model\ShareDomainDnsRequest::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \MessageBird\Wire\Model\ShareDomainDnsRequest::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \MessageBird\Wire\Model\ShareDomainDnsRequest();
        if (null === $data || false === \is_array($data)) {
            return $object;
        }
        if (isset($data['$ref']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('include_receiving', $data) && \is_int($data['include_receiving'])) {
            $data['include_receiving'] = (bool) $data['include_receiving'];
        }
        if (\array_key_exists('emails', $data) && $data['emails'] !== null) {
            $values = [];
            foreach ($data['emails'] as $value) {
                $values[] = $value;
            }
            $object->setEmails($values);
        }
        elseif (\array_key_exists('emails', $data) && $data['emails'] === null) {
            $object->setEmails(null);
        }
        if (\array_key_exists('include_receiving', $data) && $data['include_receiving'] !== null) {
            $object->setIncludeReceiving($data['include_receiving']);
        }
        elseif (\array_key_exists('include_receiving', $data) && $data['include_receiving'] === null) {
            $object->setIncludeReceiving(null);
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        if (!$data->isInitialized('emails')) {
            throw new \MessageBird\Exception\RequestValidationException('required field ShareDomainDnsRequest.emails missing');
        }
        $values = [];
        foreach ($data->getEmails() as $value) {
            $values[] = $value;
        }
        $dataArray['emails'] = $values;
        if ($data->isInitialized('includeReceiving') && null !== $data->getIncludeReceiving()) {
            $dataArray['include_receiving'] = $data->getIncludeReceiving();
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\MessageBird\Wire\Model\ShareDomainDnsRequest::class => false];
    }
}
