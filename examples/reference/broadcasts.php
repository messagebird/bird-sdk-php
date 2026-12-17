<?php

// HAND-WRITTEN example source for the broadcasts methods. Each
// `bird:snippet` region is the single source of truth for that key: the
// surfacegen PHP writer injects it (unmarked) as the @example on the generated
// method, and the docs pipeline extracts it for the API-reference code tabs.
// The scenarios mirror the other SDKs' broadcasts examples.

declare(strict_types=1);

use MessageBird\Bird;
use MessageBird\Wire\Model\EmailBroadcastResume;

$bird = new Bird(getenv('BIRD_API_KEY') ?: '');

$broadcast = $bird->broadcasts->create(
    from: 'newsletter@example.com',
    audienceId: 'adn_01krdgeqcxet5s7t44vh8rt9mg',
    template: 'emt_01krdgeqcxet5s7t44vh8rt9mg',
    parameters: ['title' => 'Welcome', 'offer' => 'OCTOBER20', 'discount' => 20, 'featured' => false],
    parameterBindings: ['full_name' => '{{ bird.contact.first_name }} {{ bird.contact.last_name }}'],
);
echo $broadcast->getId(), ' ', $broadcast->getStatus(); // "eb_…" "draft"

$broadcast = $bird->broadcasts->get('eb_01krdgeqcxet5s7t44vh8rt9mg');
echo $broadcast->getStatus(), ' ', $broadcast->getSentCount(), ' ', $broadcast->getDeliveredCount();

$broadcast = $bird->broadcasts->update(
    'eb_01krdgeqcxet5s7t44vh8rt9mg',
    ['template' => ['id' => 'emt_01krdgeqcxet5s7t44vh8rt9mg', 'parameters' => new \stdClass()]],
);
echo $broadcast->getStatus();

$bird->broadcasts->delete('eb_01krdgeqcxet5s7t44vh8rt9mg');

foreach ($bird->broadcasts->list(['status' => ['sent']]) as $broadcast) {
    echo $broadcast->getId(), ' ', $broadcast->getStatus(), PHP_EOL;
}

$broadcast = $bird->broadcasts->send('eb_01krdgeqcxet5s7t44vh8rt9mg');
echo $broadcast->getStatus(); // "accepted"

$broadcast = $bird->broadcasts->cancel('eb_01krdgeqcxet5s7t44vh8rt9mg');
echo $broadcast->getStatus(); // "canceling" or "canceled"

// Confirm only after verifying the content remaining recipients will receive and started_at. Leave unverifiable content paused.
$broadcast = $bird->broadcasts->resume(
    'eb_01krdgeqcxet5s7t44vh8rt9mg',
    (new EmailBroadcastResume())->setConfirm(true),
);
echo $broadcast->getStatus(); // "sending"

$quota = $bird->broadcasts->sendQuota('eb_01krdgeqcxet5s7t44vh8rt9mg');
if ($quota->getAllowed() < $quota->getRecipients()) {
    echo $quota->getLimitedBy(), ' allowance covers only ', $quota->getAllowed();
}

$counts = $bird->broadcasts->counts('eb_01krdgeqcxet5s7t44vh8rt9mg');
echo $counts->getTotal(), ' ', $counts->getAddressable(), ' ', $counts->getSendable();

foreach ($bird->broadcasts->listRecipients('eb_01krdgeqcxet5s7t44vh8rt9mg') as $recipient) {
    echo $recipient->getRecipient(), ' ', $recipient->getStatus(), PHP_EOL;
}

$events = $bird->broadcasts->listEvents('eb_01krdgeqcxet5s7t44vh8rt9mg', ['type' => 'email.bounced']);
foreach ($events as $event) {
    echo $event->getType(), ' ', $event->getRecipientId(), ' ', $event->getBounceType(), PHP_EOL;
}

$links = $bird->broadcasts->listClickedLinks('eb_01krdgeqcxet5s7t44vh8rt9mg');
foreach ($links->getData() ?? [] as $link) {
    echo $link->getUrl(), ' ', $link->getClickCount(), ' ', $link->getRecipientCount(), PHP_EOL;
}

$params = ['template' => ['parameters' => ['title' => 'Welcome', 'offer' => 'OCTOBER20', 'discount' => 20, 'featured' => false]]];
$result = $bird->broadcasts->validate('eb_01krdgeqcxet5s7t44vh8rt9mg', $params);
echo json_encode($result->getReadyForAdmission()), json_encode($result->getProblems());

$params = ['template' => ['parameters' => ['title' => 'Welcome', 'offer' => 'OCTOBER20', 'discount' => 20, 'featured' => false]], 'contact_id' => 'con_01krdgeqcxet5s7t44vh8rt9mg'];
$preview = $bird->broadcasts->preview('eb_01krdgeqcxet5s7t44vh8rt9mg', $params);
echo $preview->getSubject(), ' ', $preview->getPreviewFingerprint();

$params = ['template' => ['parameters' => ['title' => 'Welcome', 'offer' => 'OCTOBER20', 'discount' => 20, 'featured' => false]], 'contact_id' => 'con_01krdgeqcxet5s7t44vh8rt9mg'];
$preview = $bird->broadcasts->preview('eb_01krdgeqcxet5s7t44vh8rt9mg', $params);
$accepted = $bird->broadcasts->test('eb_01krdgeqcxet5s7t44vh8rt9mg', $params + ['to' => 'member@example.com', 'preview_fingerprint' => $preview->getPreviewFingerprint()], new \MessageBird\RequestOptions(idempotencyKey: 'broadcast-preview-intent-1'));
echo $accepted->getId(), ' ', $accepted->getStatus();

$discovery = $bird->email->templates->parameters('emt_01krdgeqcxet5s7t44vh8rt9mg');
echo json_encode($discovery->getParameters()), json_encode($discovery->getVariables());
