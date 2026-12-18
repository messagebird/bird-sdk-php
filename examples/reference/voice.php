<?php

declare(strict_types=1);

use MessageBird\Bird;
use MessageBird\Wire\Model\VoiceTrunkIPACLCreate;
use MessageBird\Wire\Model\DestinationSetting;
use MessageBird\Wire\Model\VoiceDestinationsUpdate;
use MessageBird\Wire\Model\VoiceNumberUpdate;
use MessageBird\Wire\Model\VoiceTrunkCreate;
use MessageBird\Wire\Model\VoiceTrunkUpdate;
use MessageBird\Wire\Model\VoiceTrunkGatewayCreate;
use MessageBird\Wire\Model\VoiceTrunkGatewayUpdate;
use MessageBird\Wire\Model\VoiceRingGroupCreate;
use MessageBird\Wire\Model\VoiceRingGroupMemberCreate;
use MessageBird\Wire\Model\VoiceRingGroupUpdate;
use MessageBird\Wire\Model\VoiceRegistrationUpdate;
use MessageBird\Wire\Model\VoiceSIPUserCreate;
use MessageBird\Wire\Model\VoiceSIPUserCredentialIssue;
use MessageBird\Wire\Model\VoiceSIPUserUpdate;
use MessageBird\Wire\Model\VoiceVerifiedNumberVerifyRequest;
use MessageBird\Wire\Model\VoiceVerifiedNumberCreate;
use MessageBird\Wire\Model\VoiceVerifiedNumberUpdate;
use MessageBird\Wire\Model\CreateVoiceCallRequest;
use MessageBird\Wire\Model\CreateVoiceCallSequenceRequest;

$bird = new Bird(getenv('BIRD_API_KEY') ?: '');

$call = $bird->voice->legs->get('vcl_01k0p3v9wera3v6q6xw3e9y2mh');
// A call still ringing or connected carries no economics yet.
echo $call->getStatus(), ' ', $call->getDurationMs() ?? 'in flight';

foreach ($bird->voice->legs->list() as $leg) {
    echo $leg->getId(), ' ', $leg->getStatus(), "\n";
}

foreach ($bird->voice->trunks->list() as $trunk) {
    // A trunk with no allow list and no session credentials admits nothing.
    echo $trunk->getId(), ' ', $trunk->getDomain() ?? 'no domain yet', "\n";
}

$trunk = $bird->voice->trunks->update(
    'spt_01krdgeqcxet5s7t44vh8rt9mg',
    // Each list replaces the previous one, so send what you want to end up with.
    (new VoiceTrunkUpdate())->setIpAcls([
        (new VoiceTrunkIPACLCreate())->setCidr('203.0.113.0/24')->setDescription('Amsterdam PBX'),
    ]),
);
echo count($trunk->getIpAcls() ?? []), "\n";

$destinations = $bird->voice->destinations->list();
foreach ($destinations->getData() ?? [] as $destination) {
    echo $destination->getCountryCode(), ' ', $destination->getEnabled() ? 'on' : 'off', "\n";
}

$credential = $bird->voice->sessionCredentials->create();
// The password is returned once. Until expires_at it can place billed calls.
echo $credential->getUsername(), ' ', $credential->getRealm(), "\n";

$trunk = $bird->voice->trunks->create(
    (new VoiceTrunkCreate())->setName('Lisbon office')->setSipTrunkingEnabled(true)->setDidDeliveryEnabled(true),
);
echo $trunk->getId(), ' ', $trunk->getDomain(), "\n";

$trunk = $bird->voice->trunks->get('trunk-id');
echo $trunk->getName(), ' ', $trunk->getDidDeliveryEnabled() ? 'in' : '-', "\n";

$bird->voice->trunks->delete('trunk-id');

$gateways = $bird->voice->trunks->gateways->list('TRUNK_ID');
foreach ($gateways->getData() ?? [] as $gateway) {
    echo $gateway->getId(), ' ', $gateway->getPriority(), "\n";
}

$gateway = $bird->voice->trunks->gateways->get('TRUNK_ID', 'GATEWAY_ID');
echo $gateway->getId(), ' ', $gateway->getPriority(), "\n";

$gateway = $bird->voice->trunks->gateways->create(
    'TRUNK_ID',
    (new VoiceTrunkGatewayCreate())
        ->setSipUri('sip:pbx.example.com:5060')
        ->setPriority(0)
        ->setDestinationFormat('1234#{number}'),
);
echo $gateway->getId(), ' ', $gateway->getPriority(), "\n";

$gateway = $bird->voice->trunks->gateways->update(
    'TRUNK_ID', 'GATEWAY_ID', (new VoiceTrunkGatewayUpdate())->setPriority(10),
);
echo $gateway->getId(), ' ', $gateway->getPriority(), "\n";

$bird->voice->trunks->gateways->delete('TRUNK_ID', 'GATEWAY_ID');

$groups = $bird->voice->ringGroups->list();
foreach ($groups->getData() ?? [] as $group) {
    echo $group->getId(), ' ', $group->getName(), ' ', $group->getOnlineMemberCount(), "\n";
}

$group = $bird->voice->ringGroups->get('RING_GROUP_ID');
echo $group->getId(), ' ', $group->getName(), ' ', $group->getOnlineMemberCount(), "\n";

$group = $bird->voice->ringGroups->create((new VoiceRingGroupCreate())->setName('Support'));
echo $group->getId(), ' ', $group->getName(), "\n";

$group = $bird->voice->ringGroups->update('RING_GROUP_ID', (new VoiceRingGroupUpdate())->setName('Tier 2 support'));
echo $group->getId(), ' ', $group->getName(), "\n";

$bird->voice->ringGroups->delete('RING_GROUP_ID');

$members = $bird->voice->ringGroups->members->list('RING_GROUP_ID');
foreach ($members->getData() ?? [] as $member) {
    echo $member->getUserId(), "\n";
}

$member = $bird->voice->ringGroups->members->create('RING_GROUP_ID', (new VoiceRingGroupMemberCreate())->setUserId('USER_ID'));
echo $member->getUserId(), "\n";

$bird->voice->ringGroups->members->delete('RING_GROUP_ID', 'USER_ID');

foreach ($bird->voice->numbers->list() as $number) {
    echo $number->getId(), ' ', $number->getPhoneNumber(), "\n";
}

$number = $bird->voice->numbers->get('number-id');
echo $number->getPhoneNumber(), "\n";

$number = $bird->voice->numbers->update('number-id', (new VoiceNumberUpdate())->setName('Support line'));
echo $number->getId(), ' ', $number->getName() ?? '', "\n";

foreach ($bird->voice->verifiedNumbers->list() as $verifiedNumber) {
    echo $verifiedNumber->getId(), ' ', $verifiedNumber->getPhoneNumber(), "\n";
}

$verifiedNumber = $bird->voice->verifiedNumbers->get('vvn_01krdgeqcxet5s7t44vh8rt9mg');
echo $verifiedNumber->getPhoneNumber(), ' ', $verifiedNumber->getStatus(), "\n";

$verifiedNumber = $bird->voice->verifiedNumbers->verify(
    'vvn_01krdgeqcxet5s7t44vh8rt9mg', (new VoiceVerifiedNumberVerifyRequest())->setCode('123456'),
);
echo $verifiedNumber->getId(), ' ', $verifiedNumber->getStatus(), "\n";

// This places a verification call to the number that reads out a code.
$verifiedNumber = $bird->voice->verifiedNumbers->create(
    (new VoiceVerifiedNumberCreate())->setPhoneNumber('+14155551234')->setName('Support line'),
);
echo $verifiedNumber->getId(), ' ', $verifiedNumber->getStatus(), "\n";

$verifiedNumber = $bird->voice->verifiedNumbers->update(
    'vvn_01krdgeqcxet5s7t44vh8rt9mg', (new VoiceVerifiedNumberUpdate())->setName('Sales line'),
);
echo $verifiedNumber->getName(), "\n";

$bird->voice->verifiedNumbers->delete('vvn_01krdgeqcxet5s7t44vh8rt9mg');

$destinations = $bird->voice->destinations->update(
    (new VoiceDestinationsUpdate())->setDestinations([
        (new DestinationSetting())->setCountryCode('PT')->setEnabled(true),
    ]),
);
echo count($destinations->getData() ?? []), "\n";

$call = $bird->voice->calls->create(
    (new CreateVoiceCallRequest())
        ->setFrom('+12025550100')
        ->setTo('+12025550101')
        ->setSequence(
            (new CreateVoiceCallSequenceRequest())
                ->setId('vsq_01krdgeqcxet5s7t44vh8rt9mg')
                ->setEntryNodeId('start')
                ->setTriggerData([]),
        ),
);
echo $call->getId(), ' ', $call->getInitialLegId();

$inventory = $bird->voice->calls->recordings->list('vcs_01krdgeqcxet5s7t44vh8rt9mg');
foreach ($inventory->getRecordings() ?? [] as $recording) {
    echo $recording->getLegId(), ' ', $recording->getId(), PHP_EOL;
}

$transcript = $bird->voice->calls->transcript('vcs_01krdgeqcxet5s7t44vh8rt9mg');
foreach ($transcript->getCues() ?? [] as $cue) {
    echo $cue->getText(), PHP_EOL;
}

$audio = $bird->voice->legs->recordings->audio(
    'vcl_01krdgeqcxet5s7t44vh8rt9mg',
    'vrc_01krdgeqcxet5s7t44vh8rt9mg',
);
file_put_contents('recording.wav', $audio->data);

foreach ($bird->voice->sipUsers->list(['external_id' => 'agent-1042']) as $user) {
    echo $user->getId(), ' ', $user->getExternalId(), ' ', $user->getEnabled() ? 'enabled' : 'disabled', "\n";
}

$user = $bird->voice->sipUsers->get('vsu_01krdgeqcxet5s7t44vh8rt9mg');
echo $user->getExternalId(), ' ', $user->getCredentialVersion(), "\n";

$user = $bird->voice->sipUsers->create((new VoiceSIPUserCreate())->setExternalId('agent-1042')->setDisplayName('Ada Lovelace'));
echo $user->getId(), ' ', $user->getExternalId(), "\n";

// Disabling refuses registration and removes the user's current registrations.
$user = $bird->voice->sipUsers->update('vsu_01krdgeqcxet5s7t44vh8rt9mg', (new VoiceSIPUserUpdate())->setEnabled(false));
echo $user->getId(), ' ', $user->getEnabled() ? 'enabled' : 'disabled', "\n";

// Remove the user from its ring groups in the dashboard first.
$bird->voice->sipUsers->delete('vsu_01krdgeqcxet5s7t44vh8rt9mg');

// A static credential is for a phone: enter username, password and domain, and leave its Auth ID blank.
$credential = $bird->voice->sipUsers->issueCredential(
    'vsu_01krdgeqcxet5s7t44vh8rt9mg',
    (new VoiceSIPUserCredentialIssue())->setType('static')->setTrunkId('spt_01kxp5bb9qf878642atrf0xy5r'),
);
// The password is returned once: hand it to the phone's owner privately, never in logs.
echo $credential->getUsername(), ' ', $credential->getDomain(), "\n";

// Every static password stops working; issue a new one for the user's phones.
$user = $bird->voice->sipUsers->revokeCredentials('vsu_01krdgeqcxet5s7t44vh8rt9mg');
echo $user->getCredentialVersion(), "\n";

foreach ($bird->voice->registrations->list(['sip_user_id' => 'vsu_01krdgeqcxet5s7t44vh8rt9mg']) as $registration) {
    echo $registration->getId(), ' ', $registration->getType(), "\n";
}

$registration = $bird->voice->registrations->get('vur_01krdgeqcxet5s7t44vh8rt9mg');
echo $registration->getId(), ' ', $registration->getType(), "\n";

// Only a signed-in user can change their own browser-phone registration; an API key acts for no user and gets 403 Forbidden.
$registration = $bird->voice->registrations->update('vur_01krdgeqcxet5s7t44vh8rt9mg', (new VoiceRegistrationUpdate())->setAcceptingCalls(false));
echo $registration->getId(), ' ', $registration->getType(), "\n";
