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
class EmailCompetitiveDeclarationSuggestionsNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \MessageBird\Wire\Model\EmailCompetitiveDeclarationSuggestions::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \MessageBird\Wire\Model\EmailCompetitiveDeclarationSuggestions::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \MessageBird\Wire\Model\EmailCompetitiveDeclarationSuggestions();
        if (null === $data || false === \is_array($data)) {
            return $object;
        }
        if (isset($data['$ref']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('complete', $data) && \is_int($data['complete'])) {
            $data['complete'] = (bool) $data['complete'];
        }
        if (\array_key_exists('truncated', $data) && \is_int($data['truncated'])) {
            $data['truncated'] = (bool) $data['truncated'];
        }
        if (\array_key_exists('suggestions', $data) && $data['suggestions'] !== null) {
            $values = [];
            foreach ($data['suggestions'] as $value) {
                $values[] = $this->denormalizer->denormalize($value, \MessageBird\Wire\Model\EmailCompetitiveDeclarationSuggestion::class, 'json', $context);
            }
            $object->setSuggestions($values);
        }
        elseif (\array_key_exists('suggestions', $data) && $data['suggestions'] === null) {
            $object->setSuggestions(null);
        }
        if (\array_key_exists('unmatched_domains', $data) && $data['unmatched_domains'] !== null) {
            $values_1 = [];
            foreach ($data['unmatched_domains'] as $value_1) {
                $values_1[] = $value_1;
            }
            $object->setUnmatchedDomains($values_1);
        }
        elseif (\array_key_exists('unmatched_domains', $data) && $data['unmatched_domains'] === null) {
            $object->setUnmatchedDomains(null);
        }
        if (\array_key_exists('complete', $data) && $data['complete'] !== null) {
            $object->setComplete($data['complete']);
        }
        elseif (\array_key_exists('complete', $data) && $data['complete'] === null) {
            $object->setComplete(null);
        }
        if (\array_key_exists('truncated', $data) && $data['truncated'] !== null) {
            $object->setTruncated($data['truncated']);
        }
        elseif (\array_key_exists('truncated', $data) && $data['truncated'] === null) {
            $object->setTruncated(null);
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        if (!$data->isInitialized('suggestions')) {
            throw new \MessageBird\Exception\RequestValidationException('required field EmailCompetitiveDeclarationSuggestions.suggestions missing');
        }
        $values = [];
        foreach ($data->getSuggestions() as $value) {
            $values[] = $this->normalizer->normalize($value, 'json', $context);
        }
        $dataArray['suggestions'] = $values;
        if (!$data->isInitialized('unmatchedDomains')) {
            throw new \MessageBird\Exception\RequestValidationException('required field EmailCompetitiveDeclarationSuggestions.unmatched_domains missing');
        }
        $values_1 = [];
        foreach ($data->getUnmatchedDomains() as $value_1) {
            $values_1[] = $value_1;
        }
        $dataArray['unmatched_domains'] = $values_1;
        if (!$data->isInitialized('complete')) {
            throw new \MessageBird\Exception\RequestValidationException('required field EmailCompetitiveDeclarationSuggestions.complete missing');
        }
        $dataArray['complete'] = $data->getComplete();
        if (!$data->isInitialized('truncated')) {
            throw new \MessageBird\Exception\RequestValidationException('required field EmailCompetitiveDeclarationSuggestions.truncated missing');
        }
        $dataArray['truncated'] = $data->getTruncated();
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\MessageBird\Wire\Model\EmailCompetitiveDeclarationSuggestions::class => false];
    }
}
