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
class EmailInboxInsightsSeedSpamConcentrationNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \MessageBird\Wire\Model\EmailInboxInsightsSeedSpamConcentration::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \MessageBird\Wire\Model\EmailInboxInsightsSeedSpamConcentration::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \MessageBird\Wire\Model\EmailInboxInsightsSeedSpamConcentration();
        if (null === $data || false === \is_array($data)) {
            return $object;
        }
        if (isset($data['$ref']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('total_spam_seeds', $data) && $data['total_spam_seeds'] !== null) {
            $object->setTotalSpamSeeds($data['total_spam_seeds']);
        }
        elseif (\array_key_exists('total_spam_seeds', $data) && $data['total_spam_seeds'] === null) {
            $object->setTotalSpamSeeds(null);
        }
        if (\array_key_exists('top_provider_spam_seeds', $data) && $data['top_provider_spam_seeds'] !== null) {
            $object->setTopProviderSpamSeeds($data['top_provider_spam_seeds']);
        }
        elseif (\array_key_exists('top_provider_spam_seeds', $data) && $data['top_provider_spam_seeds'] === null) {
            $object->setTopProviderSpamSeeds(null);
        }
        if (\array_key_exists('top_providers', $data) && $data['top_providers'] !== null) {
            $values = [];
            foreach ($data['top_providers'] as $value) {
                $values[] = $value;
            }
            $object->setTopProviders($values);
        }
        elseif (\array_key_exists('top_providers', $data) && $data['top_providers'] === null) {
            $object->setTopProviders(null);
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        if (!$data->isInitialized('totalSpamSeeds')) {
            throw new \MessageBird\Exception\RequestValidationException('required field EmailInboxInsightsSeedSpamConcentration.total_spam_seeds missing');
        }
        $dataArray['total_spam_seeds'] = $data->getTotalSpamSeeds();
        if (!$data->isInitialized('topProviderSpamSeeds')) {
            throw new \MessageBird\Exception\RequestValidationException('required field EmailInboxInsightsSeedSpamConcentration.top_provider_spam_seeds missing');
        }
        $dataArray['top_provider_spam_seeds'] = $data->getTopProviderSpamSeeds();
        if (!$data->isInitialized('topProviders')) {
            throw new \MessageBird\Exception\RequestValidationException('required field EmailInboxInsightsSeedSpamConcentration.top_providers missing');
        }
        $values = [];
        foreach ($data->getTopProviders() as $value) {
            $values[] = $value;
        }
        $dataArray['top_providers'] = $values;
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\MessageBird\Wire\Model\EmailInboxInsightsSeedSpamConcentration::class => false];
    }
}
