<?php

// HAND-WRITTEN example source for the GENERATED verify methods. Each
// `bird:snippet` region is the single source of truth for that key (the op's
// x-snippet-key): the surfacegen PHP writer injects it as the @example on the
// generated method, and the docs pipeline extracts it for the API-reference
// code tabs. The two-step flow lives under `$bird->verify->verifications`
// (create then check).

declare(strict_types=1);

use MessageBird\Bird;
use MessageBird\RequestOptions;
use MessageBird\Wire\Model\FlashCallCreateRequest;
use MessageBird\Wire\Model\FlashCallCheckRequest;
use MessageBird\Wire\Model\FlashCallTo;
use MessageBird\Wire\Model\VerificationCheckRequest;
use MessageBird\Wire\Model\VerificationCreateRequest;
use MessageBird\Wire\Model\VerificationFlashCallSetupUpdate;
use MessageBird\Wire\Model\VerificationNextChannelRequest;
use MessageBird\Wire\Model\VerificationTo;

$bird = new Bird(getenv('BIRD_API_KEY') ?: '');

$verification = $bird->verify->verifications->create(
    (new VerificationCreateRequest())->setTo((new VerificationTo())->setPhoneNumber('+15551234567')),
);
echo $verification->getId(), ' ', $verification->getStatus();

$result = $bird->verify->verifications->check(
    (new VerificationCheckRequest())
        ->setTo((new VerificationTo())->setPhoneNumber('+15551234567'))
        ->setCode('123456'),
);
echo $result->getSuccess() ? 'verified' : 'failed';

$verification = $bird->verify->verifications->nextChannel(
    (new VerificationNextChannelRequest())->setTo((new VerificationTo())->setPhoneNumber('+15551234567')),
);
echo $verification->getLastChannel();

// Save a unique key and the first request time. Reuse the key for retries
// within three hours of that first request. Later retries or lost responses
// do not restart the window. An expired key can place another billable call.
$verification = $bird->verify->flashCalls->create(
    (new FlashCallCreateRequest())->setTo((new FlashCallTo())->setPhoneNumber('+14155552671')),
    new RequestOptions(idempotencyKey: 'signup-flash-123'),
);
echo $verification->getId();

$result = $bird->verify->flashCalls->check(
    (new FlashCallCheckRequest())
        ->setTo((new FlashCallTo())->setPhoneNumber('+14155552671'))
        ->setCode('0042'),
);
echo $result->getSuccess() ? 'verified' : 'not verified';

$settings = $bird->verify->flashCalls->settings->get();
echo $settings->getEnabled() ? 'enabled' : 'disabled';

$verification = $bird->verify->verifications->get('vrf_01krdgeqcxet5s7t44vh8rt9mg');
echo $verification->getStatus();

// For an uncertain request at 10:00 UTC, include the preceding 120 seconds.
// Iteration follows pagination. Do not filter by the last-used channel.
foreach ($bird->verify->verifications->list([
    'phone_number' => '+14155552671',
    'created_after' => '2026-12-15T09:58:00Z',
    'created_before' => '2026-12-15T10:01:00Z',
    'limit' => 100,
]) as $verification) {
    foreach ($verification->getChannels() ?? [] as $entry) {
        if ($entry->getChannel() === 'flash_call') {
            echo $verification->getId(), ' ', $verification->getStatus(), ' ', json_encode($verification->getMetadata()), "\n";
            break;
        }
    }
}
// Correlate candidates with saved metadata or events. An empty or ambiguous
// result does not prove no call occurred. Reads can lag recent changes.

// Use a key with verify_management:write. Omit the limit to keep it.
$settings = $bird->verify->flashCalls->settings->update(
    (new VerificationFlashCallSetupUpdate())->setAllowedCountries(['US']),
);
echo json_encode($settings->getAllowedCountries());
