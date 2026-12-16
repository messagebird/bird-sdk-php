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
class EmailCompetitiveExploreEstimateRequestNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \MessageBird\Wire\Model\EmailCompetitiveExploreEstimateRequest::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \MessageBird\Wire\Model\EmailCompetitiveExploreEstimateRequest::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \MessageBird\Wire\Model\EmailCompetitiveExploreEstimateRequest();
        if (null === $data || false === \is_array($data)) {
            return $object;
        }
        if (isset($data['$ref']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('only_commercial', $data) && \is_int($data['only_commercial'])) {
            $data['only_commercial'] = (bool) $data['only_commercial'];
        }
        if (\array_key_exists('operation', $data) && $data['operation'] !== null) {
            $object->setOperation($data['operation']);
        }
        elseif (\array_key_exists('operation', $data) && $data['operation'] === null) {
            $object->setOperation(null);
        }
        if (\array_key_exists('domain', $data) && $data['domain'] !== null) {
            $object->setDomain($data['domain']);
        }
        elseif (\array_key_exists('domain', $data) && $data['domain'] === null) {
            $object->setDomain(null);
        }
        if (\array_key_exists('metrics', $data) && $data['metrics'] !== null) {
            $values = [];
            foreach ($data['metrics'] as $value) {
                $values[] = $value;
            }
            $object->setMetrics($values);
        }
        elseif (\array_key_exists('metrics', $data) && $data['metrics'] === null) {
            $object->setMetrics(null);
        }
        if (\array_key_exists('ip', $data) && $data['ip'] !== null) {
            $object->setIp($data['ip']);
        }
        elseif (\array_key_exists('ip', $data) && $data['ip'] === null) {
            $object->setIp(null);
        }
        if (\array_key_exists('start_ip', $data) && $data['start_ip'] !== null) {
            $object->setStartIp($data['start_ip']);
        }
        elseif (\array_key_exists('start_ip', $data) && $data['start_ip'] === null) {
            $object->setStartIp(null);
        }
        if (\array_key_exists('last_block', $data) && $data['last_block'] !== null) {
            $object->setLastBlock($data['last_block']);
        }
        elseif (\array_key_exists('last_block', $data) && $data['last_block'] === null) {
            $object->setLastBlock(null);
        }
        if (\array_key_exists('from', $data) && $data['from'] !== null) {
            $object->setFrom(\DateTime::createFromFormat('Y-m-d', $data['from'])->setTime(0, 0, 0));
        }
        elseif (\array_key_exists('from', $data) && $data['from'] === null) {
            $object->setFrom(null);
        }
        if (\array_key_exists('to', $data) && $data['to'] !== null) {
            $object->setTo(\DateTime::createFromFormat('Y-m-d', $data['to'])->setTime(0, 0, 0));
        }
        elseif (\array_key_exists('to', $data) && $data['to'] === null) {
            $object->setTo(null);
        }
        if (\array_key_exists('campaign_id', $data) && $data['campaign_id'] !== null) {
            $object->setCampaignId($data['campaign_id']);
        }
        elseif (\array_key_exists('campaign_id', $data) && $data['campaign_id'] === null) {
            $object->setCampaignId(null);
        }
        if (\array_key_exists('subject', $data) && $data['subject'] !== null) {
            $object->setSubject($data['subject']);
        }
        elseif (\array_key_exists('subject', $data) && $data['subject'] === null) {
            $object->setSubject(null);
        }
        if (\array_key_exists('body', $data) && $data['body'] !== null) {
            $object->setBody($data['body']);
        }
        elseif (\array_key_exists('body', $data) && $data['body'] === null) {
            $object->setBody(null);
        }
        if (\array_key_exists('brand_id', $data) && $data['brand_id'] !== null) {
            $object->setBrandId($data['brand_id']);
        }
        elseif (\array_key_exists('brand_id', $data) && $data['brand_id'] === null) {
            $object->setBrandId(null);
        }
        if (\array_key_exists('sending_domain', $data) && $data['sending_domain'] !== null) {
            $object->setSendingDomain($data['sending_domain']);
        }
        elseif (\array_key_exists('sending_domain', $data) && $data['sending_domain'] === null) {
            $object->setSendingDomain(null);
        }
        if (\array_key_exists('from_address', $data) && $data['from_address'] !== null) {
            $object->setFromAddress($data['from_address']);
        }
        elseif (\array_key_exists('from_address', $data) && $data['from_address'] === null) {
            $object->setFromAddress(null);
        }
        if (\array_key_exists('industry_id', $data) && $data['industry_id'] !== null) {
            $object->setIndustryId($data['industry_id']);
        }
        elseif (\array_key_exists('industry_id', $data) && $data['industry_id'] === null) {
            $object->setIndustryId(null);
        }
        if (\array_key_exists('esp_id', $data) && $data['esp_id'] !== null) {
            $object->setEspId($data['esp_id']);
        }
        elseif (\array_key_exists('esp_id', $data) && $data['esp_id'] === null) {
            $object->setEspId(null);
        }
        if (\array_key_exists('only_commercial', $data) && $data['only_commercial'] !== null) {
            $object->setOnlyCommercial($data['only_commercial']);
        }
        elseif (\array_key_exists('only_commercial', $data) && $data['only_commercial'] === null) {
            $object->setOnlyCommercial(null);
        }
        if (\array_key_exists('with', $data) && $data['with'] !== null) {
            $values_1 = [];
            foreach ($data['with'] as $value_1) {
                $values_1[] = $value_1;
            }
            $object->setWith($values_1);
        }
        elseif (\array_key_exists('with', $data) && $data['with'] === null) {
            $object->setWith(null);
        }
        if (\array_key_exists('domains', $data) && $data['domains'] !== null) {
            $values_2 = [];
            foreach ($data['domains'] as $value_2) {
                $values_2[] = $value_2;
            }
            $object->setDomains($values_2);
        }
        elseif (\array_key_exists('domains', $data) && $data['domains'] === null) {
            $object->setDomains(null);
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        if (!$data->isInitialized('operation')) {
            throw new \MessageBird\Exception\RequestValidationException('required field EmailCompetitiveExploreEstimateRequest.operation missing');
        }
        $dataArray['operation'] = $data->getOperation();
        if ($data->isInitialized('domain') && null !== $data->getDomain()) {
            $dataArray['domain'] = $data->getDomain();
        }
        if ($data->isInitialized('metrics') && null !== $data->getMetrics()) {
            $values = [];
            foreach ($data->getMetrics() as $value) {
                $values[] = $value;
            }
            $dataArray['metrics'] = $values;
        }
        if ($data->isInitialized('ip') && null !== $data->getIp()) {
            $dataArray['ip'] = $data->getIp();
        }
        if ($data->isInitialized('startIp') && null !== $data->getStartIp()) {
            $dataArray['start_ip'] = $data->getStartIp();
        }
        if ($data->isInitialized('lastBlock') && null !== $data->getLastBlock()) {
            $dataArray['last_block'] = $data->getLastBlock();
        }
        if ($data->isInitialized('from') && null !== $data->getFrom()) {
            $dataArray['from'] = $data->getFrom()->format('Y-m-d');
        }
        if ($data->isInitialized('to') && null !== $data->getTo()) {
            $dataArray['to'] = $data->getTo()->format('Y-m-d');
        }
        if ($data->isInitialized('campaignId') && null !== $data->getCampaignId()) {
            $dataArray['campaign_id'] = $data->getCampaignId();
        }
        if ($data->isInitialized('subject') && null !== $data->getSubject()) {
            $dataArray['subject'] = $data->getSubject();
        }
        if ($data->isInitialized('body') && null !== $data->getBody()) {
            $dataArray['body'] = $data->getBody();
        }
        if ($data->isInitialized('brandId') && null !== $data->getBrandId()) {
            $dataArray['brand_id'] = $data->getBrandId();
        }
        if ($data->isInitialized('sendingDomain') && null !== $data->getSendingDomain()) {
            $dataArray['sending_domain'] = $data->getSendingDomain();
        }
        if ($data->isInitialized('fromAddress') && null !== $data->getFromAddress()) {
            $dataArray['from_address'] = $data->getFromAddress();
        }
        if ($data->isInitialized('industryId') && null !== $data->getIndustryId()) {
            $dataArray['industry_id'] = $data->getIndustryId();
        }
        if ($data->isInitialized('espId') && null !== $data->getEspId()) {
            $dataArray['esp_id'] = $data->getEspId();
        }
        if ($data->isInitialized('onlyCommercial') && null !== $data->getOnlyCommercial()) {
            $dataArray['only_commercial'] = $data->getOnlyCommercial();
        }
        if ($data->isInitialized('with') && null !== $data->getWith()) {
            $values_1 = [];
            foreach ($data->getWith() as $value_1) {
                $values_1[] = $value_1;
            }
            $dataArray['with'] = $values_1;
        }
        if ($data->isInitialized('domains') && null !== $data->getDomains()) {
            $values_2 = [];
            foreach ($data->getDomains() as $value_2) {
                $values_2[] = $value_2;
            }
            $dataArray['domains'] = $values_2;
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\MessageBird\Wire\Model\EmailCompetitiveExploreEstimateRequest::class => false];
    }
}
