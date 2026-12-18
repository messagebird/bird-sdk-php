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
class VoiceRegistrationNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \MessageBird\Wire\Model\VoiceRegistration::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \MessageBird\Wire\Model\VoiceRegistration::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \MessageBird\Wire\Model\VoiceRegistration();
        if (null === $data || false === \is_array($data)) {
            return $object;
        }
        if (isset($data['$ref']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('connected', $data) && \is_int($data['connected'])) {
            $data['connected'] = (bool) $data['connected'];
        }
        if (\array_key_exists('accepting_calls', $data) && \is_int($data['accepting_calls'])) {
            $data['accepting_calls'] = (bool) $data['accepting_calls'];
        }
        if (\array_key_exists('id', $data) && $data['id'] !== null) {
            $object->setId($data['id']);
            unset($data['id']);
        }
        elseif (\array_key_exists('id', $data) && $data['id'] === null) {
            $object->setId(null);
        }
        if (\array_key_exists('connected', $data) && $data['connected'] !== null) {
            $object->setConnected($data['connected']);
            unset($data['connected']);
        }
        elseif (\array_key_exists('connected', $data) && $data['connected'] === null) {
            $object->setConnected(null);
        }
        if (\array_key_exists('ring_groups', $data) && $data['ring_groups'] !== null) {
            $values = [];
            foreach ($data['ring_groups'] as $value) {
                $values[] = $this->denormalizer->denormalize($value, \MessageBird\Wire\Model\VoiceRingGroupSummary::class, 'json', $context);
            }
            $object->setRingGroups($values);
            unset($data['ring_groups']);
        }
        elseif (\array_key_exists('ring_groups', $data) && $data['ring_groups'] === null) {
            $object->setRingGroups(null);
        }
        if (\array_key_exists('created_at', $data) && $data['created_at'] !== null) {
            $object->setCreatedAt(new \DateTime($data['created_at']));
            unset($data['created_at']);
        }
        elseif (\array_key_exists('created_at', $data) && $data['created_at'] === null) {
            $object->setCreatedAt(null);
        }
        if (\array_key_exists('expires_at', $data) && $data['expires_at'] !== null) {
            $object->setExpiresAt(new \DateTime($data['expires_at']));
            unset($data['expires_at']);
        }
        elseif (\array_key_exists('expires_at', $data) && $data['expires_at'] === null) {
            $object->setExpiresAt(null);
        }
        if (\array_key_exists('type', $data) && $data['type'] !== null) {
            $object->setType($data['type']);
            unset($data['type']);
        }
        elseif (\array_key_exists('type', $data) && $data['type'] === null) {
            $object->setType(null);
        }
        if (\array_key_exists('user_id', $data) && $data['user_id'] !== null) {
            $object->setUserId($data['user_id']);
            unset($data['user_id']);
        }
        elseif (\array_key_exists('user_id', $data) && $data['user_id'] === null) {
            $object->setUserId(null);
        }
        if (\array_key_exists('device', $data) && $data['device'] !== null) {
            $object->setDevice($this->denormalizer->denormalize($data['device'], \MessageBird\Wire\Model\VoiceRegistrationDevice::class, 'json', $context));
            unset($data['device']);
        }
        elseif (\array_key_exists('device', $data) && $data['device'] === null) {
            $object->setDevice(null);
        }
        if (\array_key_exists('accepting_calls', $data) && $data['accepting_calls'] !== null) {
            $object->setAcceptingCalls($data['accepting_calls']);
            unset($data['accepting_calls']);
        }
        elseif (\array_key_exists('accepting_calls', $data) && $data['accepting_calls'] === null) {
            $object->setAcceptingCalls(null);
        }
        if (\array_key_exists('not_accepting_reason', $data) && $data['not_accepting_reason'] !== null) {
            $object->setNotAcceptingReason($data['not_accepting_reason']);
            unset($data['not_accepting_reason']);
        }
        elseif (\array_key_exists('not_accepting_reason', $data) && $data['not_accepting_reason'] === null) {
            $object->setNotAcceptingReason(null);
        }
        if (\array_key_exists('missed_calls', $data) && $data['missed_calls'] !== null) {
            $object->setMissedCalls($data['missed_calls']);
            unset($data['missed_calls']);
        }
        elseif (\array_key_exists('missed_calls', $data) && $data['missed_calls'] === null) {
            $object->setMissedCalls(null);
        }
        if (\array_key_exists('active_call_id', $data) && $data['active_call_id'] !== null) {
            $object->setActiveCallId($data['active_call_id']);
            unset($data['active_call_id']);
        }
        elseif (\array_key_exists('active_call_id', $data) && $data['active_call_id'] === null) {
            $object->setActiveCallId(null);
        }
        if (\array_key_exists('sip_user_id', $data) && $data['sip_user_id'] !== null) {
            $object->setSipUserId($data['sip_user_id']);
            unset($data['sip_user_id']);
        }
        elseif (\array_key_exists('sip_user_id', $data) && $data['sip_user_id'] === null) {
            $object->setSipUserId(null);
        }
        if (\array_key_exists('trunk_id', $data) && $data['trunk_id'] !== null) {
            $object->setTrunkId($data['trunk_id']);
            unset($data['trunk_id']);
        }
        elseif (\array_key_exists('trunk_id', $data) && $data['trunk_id'] === null) {
            $object->setTrunkId(null);
        }
        if (\array_key_exists('transport', $data) && $data['transport'] !== null) {
            $object->setTransport($data['transport']);
            unset($data['transport']);
        }
        elseif (\array_key_exists('transport', $data) && $data['transport'] === null) {
            $object->setTransport(null);
        }
        if (\array_key_exists('credential_expires_at', $data) && $data['credential_expires_at'] !== null) {
            $object->setCredentialExpiresAt(new \DateTime($data['credential_expires_at']));
            unset($data['credential_expires_at']);
        }
        elseif (\array_key_exists('credential_expires_at', $data) && $data['credential_expires_at'] === null) {
            $object->setCredentialExpiresAt(null);
        }
        if (\array_key_exists('deliverable_until', $data) && $data['deliverable_until'] !== null) {
            $object->setDeliverableUntil(new \DateTime($data['deliverable_until']));
            unset($data['deliverable_until']);
        }
        elseif (\array_key_exists('deliverable_until', $data) && $data['deliverable_until'] === null) {
            $object->setDeliverableUntil(null);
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
        if (!$data->isInitialized('id')) {
            throw new \MessageBird\Exception\RequestValidationException('required field VoiceRegistration.id missing');
        }
        $dataArray['id'] = $data->getId();
        if (!$data->isInitialized('connected')) {
            throw new \MessageBird\Exception\RequestValidationException('required field VoiceRegistration.connected missing');
        }
        $dataArray['connected'] = $data->getConnected();
        if (!$data->isInitialized('ringGroups')) {
            throw new \MessageBird\Exception\RequestValidationException('required field VoiceRegistration.ring_groups missing');
        }
        $values = [];
        foreach ($data->getRingGroups() as $value) {
            $values[] = $this->normalizer->normalize($value, 'json', $context);
        }
        $dataArray['ring_groups'] = $values;
        if (!$data->isInitialized('createdAt')) {
            throw new \MessageBird\Exception\RequestValidationException('required field VoiceRegistration.created_at missing');
        }
        $dataArray['created_at'] = $data->getCreatedAt()->format('Y-m-d\TH:i:sP');
        if (!$data->isInitialized('expiresAt')) {
            throw new \MessageBird\Exception\RequestValidationException('required field VoiceRegistration.expires_at missing');
        }
        $dataArray['expires_at'] = $data->getExpiresAt()->format('Y-m-d\TH:i:sP');
        if (!$data->isInitialized('type')) {
            throw new \MessageBird\Exception\RequestValidationException('required field VoiceRegistration.type missing');
        }
        $dataArray['type'] = $data->getType();
        if ($data->isInitialized('userId') && null !== $data->getUserId()) {
            $dataArray['user_id'] = $data->getUserId();
        }
        if ($data->isInitialized('device') && null !== $data->getDevice()) {
            $dataArray['device'] = $this->normalizer->normalize($data->getDevice(), 'json', $context);
        }
        if ($data->isInitialized('acceptingCalls') && null !== $data->getAcceptingCalls()) {
            $dataArray['accepting_calls'] = $data->getAcceptingCalls();
        }
        if ($data->isInitialized('notAcceptingReason')) {
            $dataArray['not_accepting_reason'] = $data->getNotAcceptingReason();
        }
        if ($data->isInitialized('missedCalls') && null !== $data->getMissedCalls()) {
            $dataArray['missed_calls'] = $data->getMissedCalls();
        }
        if ($data->isInitialized('activeCallId')) {
            $dataArray['active_call_id'] = $data->getActiveCallId();
        }
        if ($data->isInitialized('sipUserId') && null !== $data->getSipUserId()) {
            $dataArray['sip_user_id'] = $data->getSipUserId();
        }
        if ($data->isInitialized('trunkId') && null !== $data->getTrunkId()) {
            $dataArray['trunk_id'] = $data->getTrunkId();
        }
        if ($data->isInitialized('transport') && null !== $data->getTransport()) {
            $dataArray['transport'] = $data->getTransport();
        }
        if ($data->isInitialized('credentialExpiresAt') && null !== $data->getCredentialExpiresAt()) {
            $dataArray['credential_expires_at'] = $data->getCredentialExpiresAt()->format('Y-m-d\TH:i:sP');
        }
        if ($data->isInitialized('deliverableUntil') && null !== $data->getDeliverableUntil()) {
            $dataArray['deliverable_until'] = $data->getDeliverableUntil()->format('Y-m-d\TH:i:sP');
        }
        foreach ($data as $key => $value_1) {
            if (preg_match('/.*/', (string) $key)) {
                $dataArray[$key] = $value_1;
            }
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\MessageBird\Wire\Model\VoiceRegistration::class => false];
    }
}
