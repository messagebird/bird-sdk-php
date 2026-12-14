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
class EmailCompetitiveExploreIpRangeTotalNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \MessageBird\Wire\Model\EmailCompetitiveExploreIpRangeTotal::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \MessageBird\Wire\Model\EmailCompetitiveExploreIpRangeTotal::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \MessageBird\Wire\Model\EmailCompetitiveExploreIpRangeTotal();
        if (null === $data || false === \is_array($data)) {
            return $object;
        }
        if (isset($data['$ref']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('replayed', $data) && \is_int($data['replayed'])) {
            $data['replayed'] = (bool) $data['replayed'];
        }
        if (\array_key_exists('start_ip', $data) && $data['start_ip'] !== null) {
            $object->setStartIp($data['start_ip']);
        }
        elseif (\array_key_exists('start_ip', $data) && $data['start_ip'] === null) {
            $object->setStartIp(null);
        }
        if (\array_key_exists('end_ip', $data) && $data['end_ip'] !== null) {
            $object->setEndIp($data['end_ip']);
        }
        elseif (\array_key_exists('end_ip', $data) && $data['end_ip'] === null) {
            $object->setEndIp(null);
        }
        if (\array_key_exists('period', $data) && $data['period'] !== null) {
            $object->setPeriod($this->denormalizer->denormalize($data['period'], \MessageBird\Wire\Model\EmailCompetitiveExplorePeriod::class, 'json', $context));
        }
        elseif (\array_key_exists('period', $data) && $data['period'] === null) {
            $object->setPeriod(null);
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
        if (\array_key_exists('fetched_at', $data) && $data['fetched_at'] !== null) {
            $object->setFetchedAt(new \DateTime($data['fetched_at']));
        }
        elseif (\array_key_exists('fetched_at', $data) && $data['fetched_at'] === null) {
            $object->setFetchedAt(null);
        }
        if (\array_key_exists('replayed', $data) && $data['replayed'] !== null) {
            $object->setReplayed($data['replayed']);
        }
        elseif (\array_key_exists('replayed', $data) && $data['replayed'] === null) {
            $object->setReplayed(null);
        }
        if (\array_key_exists('cost', $data) && $data['cost'] !== null) {
            $object->setCost($this->denormalizer->denormalize($data['cost'], \MessageBird\Wire\Model\EmailCompetitiveCost::class, 'json', $context));
        }
        elseif (\array_key_exists('cost', $data) && $data['cost'] === null) {
            $object->setCost(null);
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        if (!$data->isInitialized('cost')) {
            throw new \MessageBird\Exception\RequestValidationException('required field EmailCompetitiveExploreIpRangeTotal.cost missing');
        }
        $dataArray['cost'] = $this->normalizer->normalize($data->getCost(), 'json', $context);
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\MessageBird\Wire\Model\EmailCompetitiveExploreIpRangeTotal::class => false];
    }
}
