<?php

declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';

use MessageBird\Bird;
use MessageBird\RequestOptions;
use MessageBird\Wire\Model\FlashCallCheckRequest;
use MessageBird\Wire\Model\FlashCallCreateRequest;
use MessageBird\Wire\Model\FlashCallTo;

$bird = new Bird(getenv('BIRD_API_KEY') ?: '');
$phone = getenv('BIRD_FLASH_PHONE');
if (!$phone) {
    throw new RuntimeException('Set BIRD_FLASH_PHONE to a number you control.');
}
$to = (new FlashCallTo())->setPhoneNumber($phone);
$code = getenv('BIRD_FLASH_CODE');
if ($code !== false && $code !== '') {
    $result = $bird->verify->flashCalls->check((new FlashCallCheckRequest())->setTo($to)->setCode($code));
    echo $result->getSuccess() ? 'verified' : 'not verified';
} else {
    $settings = $bird->verify->flashCalls->settings->get();
    if (!$settings->getEnabled()) {
        throw new RuntimeException('Ask Bird to enable Flash Call for this organization.');
    }
    $idempotencyKey = getenv('BIRD_FLASH_IDEMPOTENCY_KEY');
    if (!$idempotencyKey) {
        throw new RuntimeException('Set BIRD_FLASH_IDEMPOTENCY_KEY to a unique key for this call and retain it for retries.');
    }
    // Save the first request time with the key. Retry only within three hours
    // of that first request. Later retries or lost responses do not restart
    // the window. An expired key can place another billable call.
    // After the deadline, reconcile by recipient and creation time before creating again.
    $verification = $bird->verify->flashCalls->create(
        (new FlashCallCreateRequest())->setTo($to),
        new RequestOptions(idempotencyKey: $idempotencyKey),
    );
    echo $verification->getId(), "\n";
    echo $verification->getFlashCall()?->getCallerPrefix(), ' ', $verification->getFlashCall()?->getCodeLength(), "\n";
    // Save the ID to recover status after a lost check response. Run again with
    // BIRD_FLASH_CODE set to the caller number or suffix, preserving leading zeroes.
}
