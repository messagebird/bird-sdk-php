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
class EmailCompetitiveExploreIpRowNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \MessageBird\Wire\Model\EmailCompetitiveExploreIpRow::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \MessageBird\Wire\Model\EmailCompetitiveExploreIpRow::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \MessageBird\Wire\Model\EmailCompetitiveExploreIpRow();
        if (null === $data || false === \is_array($data)) {
            return $object;
        }
        if (isset($data['$ref']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('blocklisted', $data) && \is_int($data['blocklisted'])) {
            $data['blocklisted'] = (bool) $data['blocklisted'];
        }
        if (\array_key_exists('ip', $data) && $data['ip'] !== null) {
            $object->setIp($data['ip']);
            unset($data['ip']);
        }
        elseif (\array_key_exists('ip', $data) && $data['ip'] === null) {
            $object->setIp(null);
        }
        if (\array_key_exists('volume', $data) && $data['volume'] !== null) {
            $object->setVolume($data['volume']);
            unset($data['volume']);
        }
        elseif (\array_key_exists('volume', $data) && $data['volume'] === null) {
            $object->setVolume(null);
        }
        if (\array_key_exists('campaign_count', $data) && $data['campaign_count'] !== null) {
            $object->setCampaignCount($data['campaign_count']);
            unset($data['campaign_count']);
        }
        elseif (\array_key_exists('campaign_count', $data) && $data['campaign_count'] === null) {
            $object->setCampaignCount(null);
        }
        if (\array_key_exists('first_seen_on', $data) && $data['first_seen_on'] !== null) {
            $object->setFirstSeenOn(\DateTime::createFromFormat('Y-m-d', $data['first_seen_on'])->setTime(0, 0, 0));
            unset($data['first_seen_on']);
        }
        elseif (\array_key_exists('first_seen_on', $data) && $data['first_seen_on'] === null) {
            $object->setFirstSeenOn(null);
        }
        if (\array_key_exists('last_seen_on', $data) && $data['last_seen_on'] !== null) {
            $object->setLastSeenOn(\DateTime::createFromFormat('Y-m-d', $data['last_seen_on'])->setTime(0, 0, 0));
            unset($data['last_seen_on']);
        }
        elseif (\array_key_exists('last_seen_on', $data) && $data['last_seen_on'] === null) {
            $object->setLastSeenOn(null);
        }
        if (\array_key_exists('blocklisted', $data) && $data['blocklisted'] !== null) {
            $object->setBlocklisted($data['blocklisted']);
            unset($data['blocklisted']);
        }
        elseif (\array_key_exists('blocklisted', $data) && $data['blocklisted'] === null) {
            $object->setBlocklisted(null);
        }
        if (\array_key_exists('domains', $data) && $data['domains'] !== null) {
            $values = [];
            foreach ($data['domains'] as $value) {
                $values[] = $value;
            }
            $object->setDomains($values);
            unset($data['domains']);
        }
        elseif (\array_key_exists('domains', $data) && $data['domains'] === null) {
            $object->setDomains(null);
        }
        if (\array_key_exists('placement', $data) && $data['placement'] !== null) {
            $values_1 = [];
            foreach ($data['placement'] as $value_1) {
                $values_1[] = $this->denormalizer->denormalize($value_1, \MessageBird\Wire\Model\EmailCompetitiveExploreIpPlacementRow::class, 'json', $context);
            }
            $object->setPlacement($values_1);
            unset($data['placement']);
        }
        elseif (\array_key_exists('placement', $data) && $data['placement'] === null) {
            $object->setPlacement(null);
        }
        foreach ($data as $key => $value_2) {
            if (preg_match('/.*/', (string) $key)) {
                $object[$key] = $value_2;
            }
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        foreach ($data as $key => $value) {
            if (preg_match('/.*/', (string) $key)) {
                $dataArray[$key] = $value;
            }
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\MessageBird\Wire\Model\EmailCompetitiveExploreIpRow::class => false];
    }
}
