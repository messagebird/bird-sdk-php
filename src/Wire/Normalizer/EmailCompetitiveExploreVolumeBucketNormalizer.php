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
class EmailCompetitiveExploreVolumeBucketNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \MessageBird\Wire\Model\EmailCompetitiveExploreVolumeBucket::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \MessageBird\Wire\Model\EmailCompetitiveExploreVolumeBucket::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \MessageBird\Wire\Model\EmailCompetitiveExploreVolumeBucket();
        if (null === $data || false === \is_array($data)) {
            return $object;
        }
        if (isset($data['$ref']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('period_start', $data) && $data['period_start'] !== null) {
            $object->setPeriodStart(\DateTime::createFromFormat('Y-m-d', $data['period_start'])->setTime(0, 0, 0));
        }
        elseif (\array_key_exists('period_start', $data) && $data['period_start'] === null) {
            $object->setPeriodStart(null);
        }
        if (\array_key_exists('period_end', $data) && $data['period_end'] !== null) {
            $object->setPeriodEnd(\DateTime::createFromFormat('Y-m-d', $data['period_end'])->setTime(0, 0, 0));
        }
        elseif (\array_key_exists('period_end', $data) && $data['period_end'] === null) {
            $object->setPeriodEnd(null);
        }
        if (\array_key_exists('raw_inbox', $data) && $data['raw_inbox'] !== null) {
            $object->setRawInbox($data['raw_inbox']);
        }
        elseif (\array_key_exists('raw_inbox', $data) && $data['raw_inbox'] === null) {
            $object->setRawInbox(null);
        }
        if (\array_key_exists('raw_spam', $data) && $data['raw_spam'] !== null) {
            $object->setRawSpam($data['raw_spam']);
        }
        elseif (\array_key_exists('raw_spam', $data) && $data['raw_spam'] === null) {
            $object->setRawSpam(null);
        }
        if (\array_key_exists('projected_inbox', $data) && $data['projected_inbox'] !== null) {
            $object->setProjectedInbox($data['projected_inbox']);
        }
        elseif (\array_key_exists('projected_inbox', $data) && $data['projected_inbox'] === null) {
            $object->setProjectedInbox(null);
        }
        if (\array_key_exists('projected_spam', $data) && $data['projected_spam'] !== null) {
            $object->setProjectedSpam($data['projected_spam']);
        }
        elseif (\array_key_exists('projected_spam', $data) && $data['projected_spam'] === null) {
            $object->setProjectedSpam(null);
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        if (!$data->isInitialized('periodStart')) {
            throw new \MessageBird\Exception\RequestValidationException('required field EmailCompetitiveExploreVolumeBucket.period_start missing');
        }
        $dataArray['period_start'] = $data->getPeriodStart()->format('Y-m-d');
        if (!$data->isInitialized('periodEnd')) {
            throw new \MessageBird\Exception\RequestValidationException('required field EmailCompetitiveExploreVolumeBucket.period_end missing');
        }
        $dataArray['period_end'] = $data->getPeriodEnd()->format('Y-m-d');
        if (!$data->isInitialized('rawInbox')) {
            throw new \MessageBird\Exception\RequestValidationException('required field EmailCompetitiveExploreVolumeBucket.raw_inbox missing');
        }
        $dataArray['raw_inbox'] = $data->getRawInbox();
        if (!$data->isInitialized('rawSpam')) {
            throw new \MessageBird\Exception\RequestValidationException('required field EmailCompetitiveExploreVolumeBucket.raw_spam missing');
        }
        $dataArray['raw_spam'] = $data->getRawSpam();
        if (!$data->isInitialized('projectedInbox')) {
            throw new \MessageBird\Exception\RequestValidationException('required field EmailCompetitiveExploreVolumeBucket.projected_inbox missing');
        }
        $dataArray['projected_inbox'] = $data->getProjectedInbox();
        if (!$data->isInitialized('projectedSpam')) {
            throw new \MessageBird\Exception\RequestValidationException('required field EmailCompetitiveExploreVolumeBucket.projected_spam missing');
        }
        $dataArray['projected_spam'] = $data->getProjectedSpam();
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\MessageBird\Wire\Model\EmailCompetitiveExploreVolumeBucket::class => false];
    }
}
