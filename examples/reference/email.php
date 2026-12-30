<?php

// HAND-WRITTEN example source for the GENERATED email methods. Each
// `bird:snippet` region is the single source of truth for that key: the
// surfacegen PHP writer injects it (unmarked) as the @example on the generated
// method, and the docs pipeline extracts it for the API-reference code tabs.
// The scenarios mirror the other SDKs' email examples, covering the family and
// its stats / mailboxes / threads sub-resources.
//
// An address (from/to/cc/bcc/reply_to) accepts any of: a plain string
// ("jane@x.com"), an RFC 5322 mailbox string ("Jane <jane@x.com>"), an
// ["email" => ..., "name" => ...] array, or an EmailAddress model. The core
// serializer normalizes every form to the same wire object.
//
// Every stats read takes its window as an untyped query array: jane emits no
// query type, so `from`/`to`/`sort`/`limit` are plain keys here.

declare(strict_types=1);

use MessageBird\Bird;
use MessageBird\Exception\ApiException;
use MessageBird\Exception\ConnectionException;
use MessageBird\RequestOptions;
use MessageBird\Wire\Model\EmailAddress;
use MessageBird\Wire\Model\EmailCompetitiveExploreEstimateRequest;
use MessageBird\Wire\Model\EmailCompetitiveExploreResearchRequest;
use MessageBird\Wire\Model\EmailThreadLabelsUpdate;
use MessageBird\Wire\Model\EmailMessageSendRequest;
use MessageBird\Wire\Model\EmailMessageSendRequestTemplate;
use MessageBird\Wire\Model\EmailTemplateSubmit;
use MessageBird\Wire\Model\EmailThreadMessageReplyRequest;
use MessageBird\Wire\Model\EmailThreadUpdateRequest;
use MessageBird\Wire\Model\MailboxCreate;
use MessageBird\Wire\Model\MailboxUpdate;
use MessageBird\Wire\Model\ReceiveRuleCreate;

$bird = new Bird(getenv('BIRD_API_KEY') ?: '');

$content = $bird->email->content('em_01krdgeqcxet5s7t44vh8rt9mg', [
    'recipient_id' => 'er_01krdgeqcxet5s7t44vh8rt9mg',
]);
echo $content->getHtml(), ' ', $content->getText();

foreach ($bird->email->recipients('em_01krdgeqcxet5s7t44vh8rt9mg') as $recipient) {
    echo $recipient->getId(), ' ', $recipient->getSubject();
}


$message = $bird->email->send(
    from: 'Bird <onboarding@messagebird.dev>',
    to: ['delivered@messagebird.dev'],
    subject: 'Hello from Bird',
    html: '<p>My first Bird email.</p>',
);
echo $message->getId(), ' ', $message->getStatus();

$message = $bird->email->send(
    from: 'Bird <onboarding@messagebird.dev>',
    to: ['delivered@messagebird.dev'],
    category: 'transactional',
    template: (new EmailMessageSendRequestTemplate())
        ->setSlug('welcome-email')
        ->setParameters(['first_name' => 'Jane']),
);
echo $message->getId(), ' ', $message->getStatus();

$message = $bird->email->send(
    from: 'Bird <onboarding@messagebird.dev>',
    to: ['bounce+signup-flow@messagebird.dev'],
    subject: 'Sandbox bounce test',
    html: '<p>This message will hard-bounce.</p>',
);
echo $message->getId(), ' ', $message->getStatus();

$batch = $bird->email->sendBatch(messages: [
    (new EmailMessageSendRequest())
        ->setFrom((new EmailAddress())->setEmail('onboarding@messagebird.dev')->setName('Bird'))
        ->setTo([(new EmailAddress())->setEmail('delivered@messagebird.dev')])
        ->setSubject('Hello from Bird')
        ->setHtml('<p>My first Bird email.</p>'),
    (new EmailMessageSendRequest())
        ->setFrom((new EmailAddress())->setEmail('onboarding@messagebird.dev')->setName('Bird'))
        ->setTo([(new EmailAddress())->setEmail('someone-else@messagebird.dev')])
        ->setSubject('Hello again from Bird')
        ->setText('My second Bird email.'),
]);
foreach ($batch->getData() ?? [] as $item) {
    echo $item->getId(), ' ', $item->getStatus(), "\n";
}

$message = $bird->email->get('em_01krdgeqcxet5s7t44vh8rt9mg');
echo $message->getStatus();
echo $message->getSubject(), ' ', $message->getSubjectRecipientId();

foreach ($bird->email->list(['status' => 'delivered']) as $message) {
    echo $message->getId(), "\n";
}

$page = $bird->email->list(['status' => 'delivered'])->fetch();
foreach ($page->data as $message) {
    echo $message->getId(), "\n";
}
$next = $page->nextCursor; // pass back as starting_after to fetch the next page

$bird->email->cancel('em_01krdgeqcxet5s7t44vh8rt9mg');

$health = $bird->email->health(['from' => '2026-05-01', 'to' => '2026-05-31']);
echo $health->getStatus(), "\n";
foreach ($health->getSignals() ?? [] as $signal) {
    echo $signal->getMetric(), ' ', $signal->getValue(), ' ', $signal->getStatus(), "\n";
}

$summary = $bird->email->stats->summary(['from' => '2026-05-01', 'to' => '2026-05-31']);
echo $summary->getSendsAccepted(), ' ', $summary->getDelivery()?->getDelivered();

$series = $bird->email->stats->daily(['from' => '2026-05-01', 'to' => '2026-05-31']);
foreach ($series->getData() ?? [] as $row) {
    echo $row->getBucket(), ' ', $row->getDelivery()?->getDelivered(), "\n";
}

$series = $bird->email->stats->hourly(['from' => '2026-05-01', 'to' => '2026-05-02']);
foreach ($series->getData() ?? [] as $row) {
    echo $row->getBucket(), ' ', $row->getDelivery()?->getDelivered(), "\n";
}

$stats = $bird->email->stats->byTag([
    'from' => '2026-05-01',
    'to' => '2026-05-31',
    'sort' => 'delivered',
    'limit' => 10,
]);
foreach ($stats->getData() ?? [] as $row) {
    echo $row->getTag(), ' ', $row->getDelivery()?->getDelivered(), "\n";
}

$stats = $bird->email->stats->byCategory(['from' => '2026-05-01', 'to' => '2026-05-31']);
foreach ($stats->getData() ?? [] as $row) {
    echo $row->getCategory(), ' ', $row->getDelivery()?->getDelivered(), "\n";
}

$stats = $bird->email->stats->bySendingIp([
    'from' => '2026-05-01',
    'to' => '2026-05-31',
    'sort' => 'bounces.block',
    'limit' => 20,
]);
foreach ($stats->getData() ?? [] as $row) {
    echo $row->getSendingIp(), ' ', $row->getDelivery()?->getDelivered(), "\n";
}

$stats = $bird->email->stats->bySendingDomain([
    'from' => '2026-05-01',
    'to' => '2026-05-31',
    'sort' => 'delivery_rate',
    'limit' => 25,
]);
foreach ($stats->getData() ?? [] as $row) {
    echo $row->getSendingDomain(), ' ', $row->getDelivery()?->getDeliveryRate(), "\n";
}

$stats = $bird->email->stats->byRecipientDomain([
    'from' => '2026-05-01',
    'to' => '2026-05-31',
    'sort' => 'bounce_rate',
    'limit' => 25,
]);
foreach ($stats->getData() ?? [] as $row) {
    echo $row->getRecipientDomain(), ' ', $row->getDelivery()?->getBounceRate(), "\n";
}

$stats = $bird->email->stats->byMailboxProvider([
    'from' => '2026-05-01',
    'to' => '2026-05-31',
    'limit' => 25,
]);
foreach ($stats->getData() ?? [] as $row) {
    echo $row->getMailboxProvider(), ' ', $row->getDelivery()?->getDelivered(), "\n";
}

$stats = $bird->email->stats->byMailboxProviderRegion([
    'from' => '2026-05-01',
    'to' => '2026-05-31',
    'limit' => 25,
]);
foreach ($stats->getData() ?? [] as $row) {
    echo $row->getMailboxProvider(), ' ', $row->getMailboxProviderRegion(), ' ', $row->getDelivery()?->getDelivered(), "\n";
}

$stats = $bird->email->stats->byTemplate([
    'from' => '2026-05-01',
    'to' => '2026-05-31',
    'sort' => 'open_rate',
    'limit' => 25,
]);
foreach ($stats->getData() ?? [] as $row) {
    echo $row->getTemplateId(), ' ', $row->getEngagement()?->getOpenRate(), "\n";
}

$stats = $bird->email->stats->byBrand([
    'sort' => 'open_rate',
    'limit' => 25,
]);
foreach ($stats->getData() ?? [] as $row) {
    echo $row->getBrandId(), ' ', $row->getEngagement()?->getOpenRate(), "\n";
}

$stats = $bird->email->stats->byLocation([
    'from' => '2026-05-01',
    'to' => '2026-05-31',
    'limit' => 25,
]);
foreach ($stats->getData() ?? [] as $row) {
    echo $row->getCountry(), ' ', $row->getEngagement()?->getUniqueOpens(), "\n";
}

$stats = $bird->email->stats->byClient([
    'from' => '2026-05-01',
    'to' => '2026-05-31',
    'limit' => 25,
]);
foreach ($stats->getData() ?? [] as $row) {
    echo $row->getEmailClient(), ' ', $row->getEngagement()?->getUniqueOpens(), "\n";
}

$stats = $bird->email->stats->byBounceCode([
    'from' => '2026-05-01',
    'to' => '2026-05-31',
    'sort' => 'bounced',
    'limit' => 25,
]);
foreach ($stats->getData() ?? [] as $row) {
    echo $row->getSmtpErrorCode(), ' ', $row->getBounced(), "\n";
}

$stats = $bird->email->stats->byComplaintType(['from' => '2026-05-01', 'to' => '2026-05-31']);
foreach ($stats->getData() ?? [] as $row) {
    echo $row->getFeedbackType(), ' ', $row->getComplained(), "\n";
}

$stats = $bird->email->stats->byBroadcast([
    'from' => '2026-05-01',
    'to' => '2026-05-31',
    'sort' => 'click_rate',
    'limit' => 25,
]);
foreach ($stats->getData() ?? [] as $row) {
    echo $row->getBroadcastId(), ' ', $row->getEngagement()?->getClickRate(), "\n";
}

$mailbox = $bird->email->mailboxes->create(
    (new MailboxCreate())
        ->setName('Acme Support'),
);
echo $mailbox->getId(), ' ', $mailbox->getAddress();

$mailbox = $bird->email->mailboxes->get('mbx_01krdgeqcxet5s7t44vh8rt9mg');
echo $mailbox->getAddress(), ' ', $mailbox->getState();

foreach ($bird->email->mailboxes->list() as $mailbox) {
    echo $mailbox->getId(), ' ', $mailbox->getAddress(), "\n";
}

$bird->email->mailboxes->update(
    'mbx_01krdgeqcxet5s7t44vh8rt9mg',
    (new MailboxUpdate())->setName('Acme Help'),
);

$bird->email->mailboxes->delete('mbx_01krdgeqcxet5s7t44vh8rt9mg');

$mailbox = $bird->email->mailboxes->restore('mbx_01krdgeqcxet5s7t44vh8rt9mg');
echo $mailbox->getState();

$mailbox = $bird->email->mailboxes->resume('mbx_01krdgeqcxet5s7t44vh8rt9mg');
echo $mailbox->getState();

$mailbox = $bird->email->mailboxes->forwardingAddress->create('mbx_01krdgeqcxet5s7t44vh8rt9mg');
echo $mailbox->getForwardingAddress();

$stats = $bird->email->mailboxes->stats(
    'mbx_01krdgeqcxet5s7t44vh8rt9mg',
    ['from' => '2026-05-01', 'to' => '2026-05-31'],
);
echo $stats->getSummary()?->getReceived();

$rule = $bird->email->mailboxes->receiveRules->create(
    'mbx_01krdgeqcxet5s7t44vh8rt9mg',
    (new ReceiveRuleCreate())
        ->setAction('block')
        ->setEntry('spam@example.com')
        ->setNote('Repeated spam'),
);
echo $rule->getId();

foreach ($bird->email->mailboxes->receiveRules->list('mbx_01krdgeqcxet5s7t44vh8rt9mg') as $rule) {
    echo $rule->getAction(), ' ', $rule->getEntry(), "\n";
}

$bird->email->mailboxes->receiveRules->delete(
    'mbx_01krdgeqcxet5s7t44vh8rt9mg',
    'rul_01krdgeqcxet5s7t44vh8rt9mg',
);

foreach ($bird->email->threads->list(['mailbox_id' => 'mbx_01krdgeqcxet5s7t44vh8rt9mg']) as $thread) {
    echo $thread->getId(), ' ', $thread->getSubject(), "\n";
}

$thread = $bird->email->threads->get('thr_01krdgeqcxet5s7t44vh8rt9mg');
echo $thread->getSubject(), ' ', $thread->getMessageCount();

$bird->email->threads->update(
    'thr_01krdgeqcxet5s7t44vh8rt9mg',
    (new EmailThreadUpdateRequest())
        ->setLabels((new EmailThreadLabelsUpdate())->setAdd(['escalated']))
        ->setContactId('con_01krdgeqcxet5s7t44vh8rt9mg'),
);

$thread = $bird->email->threads->restore('thr_01krdgeqcxet5s7t44vh8rt9mg');
echo $thread->getId();

$bird->email->threads->delete('thr_01krdgeqcxet5s7t44vh8rt9mg');

foreach ($bird->email->threads->messages->list('thr_01krdgeqcxet5s7t44vh8rt9mg') as $message) {
    echo $message->getId(), ' ', $message->getDirection(), "\n";
}

$message = $bird->email->threads->messages->get(
    'thr_01krdgeqcxet5s7t44vh8rt9mg',
    'rem_01krdgeqcxet5s7t44vh8rt9mg',
);
echo $message->getFrom(), ' ', $message->getSubject();

$body = $bird->email->threads->messages->body(
    'thr_01krdgeqcxet5s7t44vh8rt9mg',
    'rem_01krdgeqcxet5s7t44vh8rt9mg',
);
echo $body->getText() ?? $body->getHtml();

$attachments = $bird->email->threads->messages->attachments(
    'thr_01krdgeqcxet5s7t44vh8rt9mg',
    'rem_01krdgeqcxet5s7t44vh8rt9mg',
);
foreach ($attachments->getData() ?? [] as $attachment) {
    echo $attachment->getFilename(), "\n";
}

$reply = $bird->email->threads->messages->reply(
    'thr_01krdgeqcxet5s7t44vh8rt9mg',
    'rem_01krdgeqcxet5s7t44vh8rt9mg',
    (new EmailThreadMessageReplyRequest())
        ->setText('Thanks, looking into it now.')
        ->setReplyAll(true),
);
echo $reply->getId();

try {
    $bird->email->send(
        from: 'Bird <onboarding@messagebird.dev>',
        to: ['delivered@messagebird.dev'],
        subject: 'Hello from Bird',
        html: '<p>My first Bird email.</p>',
    );
} catch (ApiException $e) {
    // The server returned an error response. $status is the HTTP status, $type
    // the coarse category, $errorCode the stable E##### code, and $requestId
    // the ID to quote when you contact support.
    echo $e->status, ' ', $e->errorCode ?? $e->type ?? 'error', ' ', $e->requestId ?? '';
} catch (ConnectionException $e) {
    // All retry attempts failed, so no HTTP response is available.
    echo 'transport error: ', $e->getMessage();
}

$bird->email->send(
    from: 'Bird <onboarding@messagebird.dev>',
    to: ['delivered@messagebird.dev'],
    subject: 'Hello from Bird',
    html: '<p>My first Bird email.</p>',
    options: new RequestOptions(idempotencyKey: 'order-1234', maxRetries: 0),
);

foreach ($bird->email->templates->list(['scope' => 'workspace']) as $template) {
    echo $template->getSlug(), ' ', $template->getName(), "\n";
}

$template = $bird->email->templates->create(
    slug: 'welcome-email',
    category: 'transactional',
    source: 'html',
    languages: [
        'en' => [
            'subject' => 'Welcome, {{ first_name }}',
            'preview_text' => 'Your account is ready',
            'html' => "<!DOCTYPE html>\n<html>\n<body>\n<p>Hi {{ first_name }}, thanks for signing up.</p>\n</body>\n</html>\n",
        ],
    ],
);
echo $template->getId(), ' ', $template->getDraftVersionId();

$language = $bird->email->templates->versions->languages->get(
    'TEMPLATE_ID',
    'DRAFT_VERSION_ID',
    'en',
);
echo $language->getContent()?->getHtml();

$templateId = 'TEMPLATE_ID';
$draftVersionId = 'DRAFT_VERSION_ID';
$check = $bird->email->templates->versions->submit(
    $templateId,
    $draftVersionId,
    (new EmailTemplateSubmit())->setValidateOnly(true),
);
foreach ($check->getErrors() ?? [] as $problem) {
    echo $problem->getLanguage(), ' ', $problem->getField(), ' ', $problem->getMessage(), "\n";
}
if ($check->getValid() === true) {
    $result = $bird->email->templates->versions->submit($templateId, $draftVersionId, new EmailTemplateSubmit());
    echo $result->getVersion()?->getVersionNumber();
}

// Requires competitive:read permission in the target workspace.
$report = $bird->email->competitive->brands->search(['q' => 'Everlane']);
var_dump($report->getData());

// Requires competitive:read permission in the target workspace.
$report = $bird->email->competitive->watchlist->get(['range' => 30]);
var_dump($report->getData());

// Requires competitive:write permission in the target workspace.
$matches = $bird->email->competitive->brands->search(['q' => 'Everlane']);
$brandId = null;
foreach ($matches->getData() ?? [] as $match) {
    if ($match->getName() === 'Everlane') {
        $brandId = $match->getBrandId();
        break;
    }
}
if ($brandId === null) {
    throw new \RuntimeException('No exact Everlane match');
}
$params = (new \MessageBird\Wire\Model\EmailCompetitiveWatchlistBrandCreate())->setBrandId($brandId);
$entry = $bird->email->competitive->watchlist->brands->create($params);
echo $entry->getId();

// Requires competitive:read permission in the target workspace.
$watchlist = $bird->email->competitive->watchlist->get(['range' => 30]);
$watchlistBrandId = null;
foreach ($watchlist->getData() ?? [] as $row) {
    if ($row->getName() === 'Everlane' && $row->getWatchlistBrandId() !== null) {
        $watchlistBrandId = $row->getWatchlistBrandId();
        break;
    }
}
if ($watchlistBrandId === null) {
    throw new \RuntimeException('Add Everlane to the watchlist first');
}
$report = $bird->email->competitive->watchlist->brands->get($watchlistBrandId, ['range' => 30]);
var_dump($report);

// Requires competitive:read permission in the target workspace.
$watchlist = $bird->email->competitive->watchlist->get(['range' => 30]);
$watchlistBrandId = null;
foreach ($watchlist->getData() ?? [] as $row) {
    if ($row->getName() === 'Everlane' && $row->getWatchlistBrandId() !== null) {
        $watchlistBrandId = $row->getWatchlistBrandId();
        break;
    }
}
if ($watchlistBrandId === null) {
    throw new \RuntimeException('Add Everlane to the watchlist first');
}
$report = $bird->email->competitive->watchlist->brands->sendTime($watchlistBrandId, ['timezone' => 'UTC']);
var_dump($report);

// Requires competitive:write permission in the target workspace.
$watchlist = $bird->email->competitive->watchlist->get(['range' => 30]);
$watchlistBrandId = null;
foreach ($watchlist->getData() ?? [] as $row) {
    if ($row->getName() === 'Everlane' && $row->getWatchlistBrandId() !== null) {
        $watchlistBrandId = $row->getWatchlistBrandId();
        break;
    }
}
if ($watchlistBrandId === null) {
    throw new \RuntimeException('Add Everlane to the watchlist first');
}
$bird->email->competitive->watchlist->brands->delete($watchlistBrandId);

// Requires competitive:read permission in the target workspace.
$report = $bird->email->competitive->watchlist->notable(['range' => 30]);
var_dump($report);

// Requires competitive:read permission in the target workspace.
$watchlist = $bird->email->competitive->watchlist->get(['range' => 30]);
$watchlistBrandId = null;
foreach ($watchlist->getData() ?? [] as $row) {
    if ($row->getName() === 'Everlane' && $row->getWatchlistBrandId() !== null) {
        $watchlistBrandId = $row->getWatchlistBrandId();
        break;
    }
}
if ($watchlistBrandId === null) {
    throw new \RuntimeException('Add Everlane to the watchlist first');
}
$report = $bird->email->competitive->volumeSeries(['range' => 30, 'brand_ids' => [$watchlistBrandId]]);
var_dump($report);

// Requires competitive:read permission in the target workspace.
$estimate = $bird->email->competitive->pricingEstimate(['operation' => 'watchlist']);
var_dump($estimate);

// Requires competitive:read permission in the target workspace.
$declaration = $bird->email->competitive->declaration->get();
var_dump($declaration);

// Requires competitive:read permission in the target workspace.
$found = $bird->email->competitive->declaration->suggestions();
foreach ($found->getSuggestions() ?? [] as $company) {
    echo $company->getCompanyId(), ' ', $company->getCompanyName(), PHP_EOL;
}

// Requires competitive:write permission in the target workspace.
$found = $bird->email->competitive->declaration->suggestions();
$company = null;
foreach ($found->getSuggestions() ?? [] as $suggestion) {
    if ($suggestion->getCompanyName() === 'Acme Group') {
        $company = $suggestion;
        break;
    }
}
if ($company === null) {
    throw new \RuntimeException('Acme Group is not among the suggestions');
}
$params = (new \MessageBird\Wire\Model\EmailCompetitiveDeclarationUpdate())
    ->setStatus('in_panel')
    ->setCompanyId($company->getCompanyId())
    ->setAnchorDomain(($company->getAnchorDomains() ?? [])[0]);
$declaration = $bird->email->competitive->declaration->set($params);
var_dump($declaration);

// Requires competitive:read permission in the target workspace.
$found = $bird->email->competitive->explore->search(['q' => 'J Crew']);
foreach ($found->getBrands() ?? [] as $brand) {
    echo $brand->getBrandId(), ' ', $brand->getName(), PHP_EOL;
}

// Requires competitive:read permission in the target workspace.
$brand = $bird->email->competitive->explore->brands->get('7558');
foreach ($brand->getDomains() ?? [] as $domain) {
    echo $domain->getDomain(), ' ', $domain->getProjectedVolume(), PHP_EOL;
}

// Requires competitive:read permission in the target workspace.
foreach ($bird->email->competitive->explore->companies->brands->list('5048', ['limit' => 25]) as $brand) {
    echo $brand->getBrandId(), ' ', $brand->getName(), PHP_EOL;
}

// Requires competitive:read permission in the target workspace.
// An industry can hold over a thousand brands; this stops after the first hundred.
$seen = 0;
foreach ($bird->email->competitive->explore->industries->brands->list('8', ['limit' => 100]) as $brand) {
    echo $brand->getBrandId(), ' ', $brand->getName(), PHP_EOL;
    if (++$seen === 100) {
        break;
    }
}

// Requires competitive:read permission in the target workspace.
$request = (new EmailCompetitiveExploreEstimateRequest())
    ->setOperation('measure')
    ->setDomain('e.jcrew.com')
    ->setMetrics(['volume', 'placement']);
$estimate = $bird->email->competitive->explore->estimateRead($request);
if ($estimate->getBlockedBy() !== null) {
    echo 'the run would be refused: ', $estimate->getBlockedBy(), PHP_EOL;
}
var_dump($estimate->getPrice());

// Requires competitive:read permission in the target workspace.
// Charged one unit per metric: price it first with explore->estimate.
$measures = $bird->email->competitive->explore->domains->measures->get('e.jcrew.com', ['metrics' => ['volume', 'placement']]);
var_dump($measures->getVolume(), $measures->getPlacement());

// Requires competitive:read permission in the target workspace.
// Charged one unit per named domain the panel answers for: price it first with explore->estimate.
$overlap = $bird->email->competitive->explore->domains->overlap->get('mail.jcrew.com', ['with' => ['email.oldnavy.com', 'e.loft.com']]);
foreach ($overlap->getData() ?? [] as $row) {
    echo $row->getDomain(), ' ', $row->getOverlapRate(), PHP_EOL;
}

// Requires competitive:read permission in the target workspace.
// Charged one unit: price it first with explore->estimate.
$audiences = $bird->email->competitive->explore->domains->competingAudiences->get('mail.jcrew.com');
foreach ($audiences->getData() ?? [] as $row) {
    echo $row->getDomain(), ' ', $row->getOverlapRate(), PHP_EOL;
}

// Requires competitive:read permission in the target workspace.
// Charged one unit for the whole list: price it first with explore->estimateRead with operation domain_research and the same domains.
$request = (new EmailCompetitiveExploreResearchRequest())
    ->setDomains(['mail.jcrew.com', 'e.jcrew.com', 'news.unknown-sender.com']);
$research = $bird->email->competitive->explore->research($request);
// An average per day, repeated for every domain of a brand: never add rows.
foreach ($research->getData() ?? [] as $row) {
    foreach ($row->getBrands() ?? [] as $brand) {
        echo $row->getDomain(), ' ', $brand->getName(), ' ', $brand->getProjectedVolumeAverage(), PHP_EOL;
    }
}

// Requires competitive:read permission in the target workspace.
// Each page is charged one unit: price it first with explore->estimate, then read one page.
$page = $bird->email->competitive->explore->domains->campaigns->list('e.jcrew.com', ['limit' => 25])->fetch();
foreach ($page->data as $campaign) {
    echo $campaign->getId(), ' ', $campaign->getSubject(), PHP_EOL;
}
// The next page is another charged read: pass $page->nextCursor as starting_after to buy it.

// Requires competitive:read permission in the target workspace.
// Charged one unit: the campaign list already carries these figures.
$campaign = $bird->email->competitive->explore->campaigns->get('3914827265');
echo $campaign->getSubject(), PHP_EOL;

// Requires competitive:read permission in the target workspace.
// Reads one page, charged one unit: price it first with explore->estimate. Own campaigns
// are left out, so a page can hold fewer rows than its size.
$page = $bird->email->competitive->explore->campaigns->search(['subject' => 'winter sale', 'only_commercial' => true, 'limit' => 25])->fetch();
foreach ($page->data as $campaign) {
    echo $campaign->getSendingDomain(), ' ', $campaign->getSubject(), PHP_EOL;
}

// Requires competitive:read permission in the target workspace.
// Charged one unit: price it first with explore->estimate.
$ip = $bird->email->competitive->explore->ips->get('13.110.210.245');
var_dump($ip->getDomains(), $ip->getPlacement(), $ip->getSampleCampaigns());

// Requires competitive:read permission in the target workspace.
// Charged one unit: price it first with explore->estimate.
$total = $bird->email->competitive->explore->ipRanges->total->get('13.110.210.0', ['last_block' => 255]);
var_dump($total->getProjectedInbox(), $total->getProjectedSpam());

// Requires competitive:read permission in the target workspace.
// Charged one unit for the whole range: price it first with explore->estimate.
$scan = $bird->email->competitive->explore->ipRanges->ips->list('13.110.210.0', ['last_block' => 255]);
foreach ($scan->getData() ?? [] as $row) {
    var_dump($row->getIp(), $row->getDomains());
}

// Requires competitive:read permission in the target workspace.
$watchlist = $bird->email->competitive->watchlist->get(['range' => 30]);
$watchlistBrandId = null;
foreach ($watchlist->getData() ?? [] as $row) {
    if ($row->getName() === 'Everlane' && $row->getWatchlistBrandId() !== null) {
        $watchlistBrandId = $row->getWatchlistBrandId();
        break;
    }
}
if ($watchlistBrandId === null) {
    throw new \RuntimeException('Add Everlane to the watchlist first');
}
foreach ($bird->email->competitive->watchlist->brands->campaigns->list($watchlistBrandId, ['range' => 30, 'limit' => 25]) as $campaign) {
    echo $campaign->getId(), "\n";
}

// Requires competitive:read permission in the target workspace.
$watchlist = $bird->email->competitive->watchlist->get(['range' => 30]);
$watchlistBrandId = null;
foreach ($watchlist->getData() ?? [] as $row) {
    if ($row->getName() === 'Everlane' && $row->getWatchlistBrandId() !== null) {
        $watchlistBrandId = $row->getWatchlistBrandId();
        break;
    }
}
if ($watchlistBrandId === null) {
    throw new \RuntimeException('Add Everlane to the watchlist first');
}
$page = $bird->email->competitive->watchlist->brands->campaigns->list($watchlistBrandId, ['range' => 30, 'limit' => 1])->fetch();
$campaignId = ($page->data[0] ?? null)?->getId();
if ($campaignId === null) {
    throw new \RuntimeException('No captured campaigns');
}
$report = $bird->email->competitive->watchlist->brands->campaigns->get($watchlistBrandId, $campaignId);
var_dump($report);

// Requires inbox_insights:read permission in the target workspace.
foreach ($bird->email->inboxInsights->domains->list(['limit' => 25]) as $domain) {
    var_dump($domain->getDomain(), $domain->getMonitored());
}

// Requires inbox_insights:write permission in the target workspace.
$sendingDomain = null;
foreach ($bird->email->inboxInsights->domains->list(['search' => 'mail.example.com']) as $domain) {
    if ($domain->getDomain() === 'mail.example.com') {
        $sendingDomain = $domain->getDomain();
        break;
    }
}
if ($sendingDomain === null) {
    throw new \RuntimeException('Verify mail.example.com in this workspace first');
}
$params = (new \MessageBird\Wire\Model\EmailInboxInsightsDomainUpdate())->setMonitored(false);
$report = $bird->email->inboxInsights->domains->update($sendingDomain, $params);
var_dump($report->getMonitored());

// Requires inbox_insights:write permission in the target workspace.
$result = $bird->email->inboxInsights->domainMonitoring->upsert();
var_dump($result->getOutcome(), $result->getDomain());

// Requires inbox_insights:read permission in the target workspace.
$sendingDomain = null;
foreach ($bird->email->inboxInsights->domains->list(['search' => 'mail.example.com']) as $domain) {
    if ($domain->getDomain() === 'mail.example.com') {
        $sendingDomain = $domain->getDomain();
        break;
    }
}
if ($sendingDomain === null) {
    throw new \RuntimeException('Verify mail.example.com in this workspace first');
}
$report = $bird->email->inboxInsights->placement(['sending_domain' => $sendingDomain]);
var_dump($report);

// Requires inbox_insights:read permission in the target workspace.
$sendingDomain = null;
foreach ($bird->email->inboxInsights->domains->list(['search' => 'mail.example.com']) as $domain) {
    if ($domain->getDomain() === 'mail.example.com') {
        $sendingDomain = $domain->getDomain();
        break;
    }
}
if ($sendingDomain === null) {
    throw new \RuntimeException('Verify mail.example.com in this workspace first');
}
$report = $bird->email->inboxInsights->authentication(['sending_domain' => $sendingDomain]);
var_dump($report);

// Requires inbox_insights:read permission in the target workspace.
$sendingDomain = null;
foreach ($bird->email->inboxInsights->domains->list(['search' => 'mail.example.com']) as $domain) {
    if ($domain->getDomain() === 'mail.example.com') {
        $sendingDomain = $domain->getDomain();
        break;
    }
}
if ($sendingDomain === null) {
    throw new \RuntimeException('Verify mail.example.com in this workspace first');
}
$report = $bird->email->inboxInsights->complaints(['sending_domain' => $sendingDomain]);
var_dump($report);

// Requires inbox_insights:read permission in the target workspace.
$sendingDomain = null;
foreach ($bird->email->inboxInsights->domains->list(['search' => 'mail.example.com']) as $domain) {
    if ($domain->getDomain() === 'mail.example.com') {
        $sendingDomain = $domain->getDomain();
        break;
    }
}
if ($sendingDomain === null) {
    throw new \RuntimeException('Verify mail.example.com in this workspace first');
}
$report = $bird->email->inboxInsights->spamTraps(['sending_domain' => $sendingDomain]);
var_dump($report);

// Requires inbox_insights:read permission in the target workspace.
$sendingDomain = null;
foreach ($bird->email->inboxInsights->domains->list(['search' => 'mail.example.com']) as $domain) {
    if ($domain->getDomain() === 'mail.example.com') {
        $sendingDomain = $domain->getDomain();
        break;
    }
}
if ($sendingDomain === null) {
    throw new \RuntimeException('Verify mail.example.com in this workspace first');
}
$report = $bird->email->inboxInsights->blocklists(['sending_domain' => $sendingDomain]);
var_dump($report);

// Requires inbox_insights:read permission in the target workspace.
$sendingDomain = null;
foreach ($bird->email->inboxInsights->domains->list(['search' => 'mail.example.com']) as $domain) {
    if ($domain->getDomain() === 'mail.example.com') {
        $sendingDomain = $domain->getDomain();
        break;
    }
}
if ($sendingDomain === null) {
    throw new \RuntimeException('Verify mail.example.com in this workspace first');
}
$report = $bird->email->inboxInsights->benchmarks->industry(['sending_domain' => $sendingDomain]);
var_dump($report);

function emailStatsQuery(Bird $bird): void
{
    $params = (new \MessageBird\Wire\Model\EmailStatsQueryRequest())
        ->setFrom('2026-09-23')
        ->setTo('2026-09-24')
        ->setMetrics(['delivered', 'bounce_rate'])
        ->setGroupBy('recipient_domain')
        ->setGrain('week')
        ->setLimit(25);
    $stats = $bird->email->stats->query($params)->fetch();
    foreach ($stats->data as $group) {
        print_r([$group->getDimensions(), $group->getMetrics(), $group->getSeries()]);
    }
}

// Requires inbox_insights:read permission in the target workspace.
$sendingDomain = null;
foreach ($bird->email->inboxInsights->domains->list(['search' => 'mail.example.com']) as $domain) {
    if ($domain->getDomain() === 'mail.example.com') {
        $sendingDomain = $domain->getDomain();
        break;
    }
}
if ($sendingDomain === null) {
    throw new \RuntimeException('Verify mail.example.com in this workspace first');
}
$report = $bird->email->inboxInsights->seedTests->configuration->get(['sending_domain' => $sendingDomain]);
var_dump($report);

// Requires inbox_insights:read permission in the target workspace. Spends no allowance.
$preview = $bird->email->inboxInsights->seedTests->preview([
    'sending_domain' => 'mail.example.com',
    'list_type' => 'private',
    'engagement_profile' => 'all',
    'regions' => ['Primary Webmail', 'Europe - UK'],
]);
foreach ($preview->getProviders() ?? [] as $provider) {
    echo $provider->getMailboxProvider(), ' ', $provider->getSeedCount(), PHP_EOL;
}

// Requires inbox_insights:read permission in the target workspace.
$sendingDomain = null;
foreach ($bird->email->inboxInsights->domains->list(['search' => 'mail.example.com']) as $domain) {
    if ($domain->getDomain() === 'mail.example.com') {
        $sendingDomain = $domain->getDomain();
        break;
    }
}
if ($sendingDomain === null) {
    throw new \RuntimeException('Verify mail.example.com in this workspace first');
}
$report = $bird->email->inboxInsights->seedTests->list(['sending_domain' => $sendingDomain]);
var_dump($report);

// Requires inbox_insights:read permission in the target workspace.
$test = $bird->email->inboxInsights->seedTests->get('91901', ['sending_domain' => 'mail.example.com']);
var_dump($test);

// Requires inbox_insights:write permission in the target workspace.
$idempotencyKey = getenv('IDEMPOTENCY_KEY');
if ($idempotencyKey === false || $idempotencyKey === '') {
    throw new \RuntimeException('Set IDEMPOTENCY_KEY to a unique key for this registration and retain it for retries');
}
$sendingDomain = null;
foreach ($bird->email->inboxInsights->domains->list(['search' => 'mail.example.com']) as $domain) {
    if ($domain->getDomain() === 'mail.example.com') {
        $sendingDomain = $domain->getDomain();
        break;
    }
}
if ($sendingDomain === null) {
    throw new \RuntimeException('Verify mail.example.com in this workspace first');
}
$configuration = $bird->email->inboxInsights->seedTests->configuration->get(['sending_domain' => $sendingDomain]);
$pools = array_values(array_filter($configuration->getListTypes() ?? [], static fn ($choice) => $choice->getAvailable() === true));
$profiles = array_values(array_filter($configuration->getEngagementProfiles() ?? [], static fn ($choice) => $choice->getAvailable() === true));
$regions = $configuration->getRegions() ?? [];
$region = ($regions[0] ?? null)?->getValue();
if ($pools === [] || $profiles === [] || $region === null) {
    throw new \RuntimeException('No seed-test options available');
}
$params = (new \MessageBird\Wire\Model\EmailInboxInsightsSeedTestCreate())
    ->setSendingDomain($sendingDomain)
    ->setListType($pools[0]->getValue())
    ->setEngagementProfile($profiles[0]->getValue())
    ->setRegions([$region]);

$report = $bird->email->inboxInsights->seedTests->create($params, new RequestOptions(idempotencyKey: $idempotencyKey));
var_dump($report);

// Requires inbox_insights:read permission in the target workspace.
$settings = $bird->email->seeding->settings->get();
var_dump($settings);

// Requires inbox_insights:write permission in the target workspace.
$current = $bird->email->seeding->settings->get();
$params = (new \MessageBird\Wire\Model\AutomaticSeedingSettingsUpdate())
    ->setExpectedRevision($current->getRevision())
    ->setEnabled(true)
    ->setListType('private')
    ->setEngagementProfile('all')
    ->setRegions(['North America - US']);

$settings = $bird->email->seeding->settings->update($params);
var_dump($settings);

// Requires inbox_insights:write permission in the target workspace.
$current = $bird->email->seeding->settings->get();
$params = (new \MessageBird\Wire\Model\AutomaticSeedingRotate())
    ->setExpectedRevision($current->getRevision());

$settings = $bird->email->seeding->address->rotate($params);
var_dump($settings->getTriggerAddress());

// Requires inbox_insights:read permission in the target workspace.
foreach ($bird->email->seeding->runs->list(['limit' => 25]) as $run) {
    var_dump($run->getId());
}

// Requires inbox_insights:read permission in the target workspace.
$run = $bird->email->seeding->runs->get('esrun_01krdgeqcxet5s7t44vh8rt9mg');
var_dump($run);

// Requires inbox_insights:write permission in the target workspace.
$run = $bird->email->seeding->runs->cancel('esrun_01krdgeqcxet5s7t44vh8rt9mg');
var_dump($run);

// Requires inbox_insights:read permission in the target workspace.
foreach ($bird->email->seeding->sources->list(['limit' => 25]) as $source) {
    var_dump($source);
}

// Requires email_management:read permission in the target workspace.
foreach ($bird->email->blocks->list(['q' => 'footer', 'archived' => false]) as $block) {
    echo $block->getId(), ' ', $block->getName(), ' ', $block->getSourceLanguage(), "\n";
}

// Requires email_management:read permission in the target workspace.
$block = $bird->email->blocks->get('ebl_01krdgeqcxet5s7t44vh8rt9mg');
echo $block->getName(), ' ', $block->getRevision();

// Requires email_management:write permission in the target workspace.
$section = '<table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0"><tbody><tr>'
    . '<td lang="en" style="font-family: Arial, sans-serif; font-size: 14px; font-style: normal; font-weight: normal; '
    . 'line-height: 20px; letter-spacing: normal; text-align: left; text-transform: none; color: #333333; margin: 0; padding: 16px;">'
    . '<p style="margin: 0;">Offer valid until {{ expiry_date }}.</p></td></tr></tbody></table>';
$params = (new \MessageBird\Wire\Model\EmailBlockCreate())
    ->setName('Legal footer')
    ->setSourceLanguage('en')
    ->setFragment((new \MessageBird\Wire\Model\EmailBlockFragment())
        ->setSerializerVersion(2)
        ->setFragmentHtml($section));

$block = $bird->email->blocks->create($params);
echo $block->getId(), ' ', $block->getRevision();

// Requires email_management:write permission in the target workspace.
$blockId = 'ebl_01krdgeqcxet5s7t44vh8rt9mg';
$current = $bird->email->blocks->get($blockId);
$params = (new \MessageBird\Wire\Model\EmailBlockUpdate())
    ->setRevision($current->getRevision())
    ->setArchived(true);

$block = $bird->email->blocks->update($blockId, $params);
var_dump($block->getArchivedAt());

// Requires email_management:write permission in the target workspace.
$blockId = 'ebl_01krdgeqcxet5s7t44vh8rt9mg';
$source = $bird->email->blocks->get($blockId);
$params = (new \MessageBird\Wire\Model\EmailBlockDuplicate())
    ->setRevision($source->getRevision())
    ->setName('Legal footer (EU)');

$copy = $bird->email->blocks->duplicate($blockId, $params);
echo $copy->getId();

// Requires email_management:read permission in the target workspace.
$section = '<table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0"><tbody><tr>'
    . '<td lang="en" style="font-family: Arial, sans-serif; font-size: 14px; font-style: normal; font-weight: normal; '
    . 'line-height: 20px; letter-spacing: normal; text-align: left; text-transform: none; color: #333333; margin: 0; padding: 16px;">'
    . '<p style="margin: 0;">Offer valid until {{ expiry_date }}.</p></td></tr></tbody></table>';
$params = (new \MessageBird\Wire\Model\EmailBlockFragmentValidationRequest())
    ->setLanguage('en')
    ->setFragment((new \MessageBird\Wire\Model\EmailBlockFragment())
        ->setSerializerVersion(2)
        ->setFragmentHtml($section));

$result = $bird->email->blocks->validate($params);
echo $result->getText();

// Requires email_management:write permission in the target workspace.
$blockId = 'ebl_01krdgeqcxet5s7t44vh8rt9mg';
$draft = $bird->email->blocks->languages->get($blockId, 'en');
$params = (new \MessageBird\Wire\Model\EmailBlockPublish())
    ->setLanguages([
        (new \MessageBird\Wire\Model\EmailBlockPublishLanguage())
            ->setLanguage('en')
            ->setRevision($draft->getRevision()),
    ]);

$submission = $bird->email->blocks->publish($blockId, $params);
echo $submission->getStatus();

// Requires email_management:read permission in the target workspace.
$languages = $bird->email->blocks->languages->list('ebl_01krdgeqcxet5s7t44vh8rt9mg');
foreach ($languages->getData() ?? [] as $language) {
    echo $language->getLanguage(), ' ', $language->getRevision(), "\n";
}

// Requires email_management:read permission in the target workspace.
$draft = $bird->email->blocks->languages->get('ebl_01krdgeqcxet5s7t44vh8rt9mg', 'en');
echo $draft->getAuthoringMode(), ' ', $draft->getRevision(), ' ', $draft->getFragment()?->getFragmentHtml();

// Requires email_management:write permission in the target workspace.
$section = '<table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0"><tbody><tr>'
    . '<td lang="fr" style="font-family: Arial, sans-serif; font-size: 14px; font-style: normal; font-weight: normal; '
    . 'line-height: 20px; letter-spacing: normal; text-align: left; text-transform: none; color: #333333; margin: 0; padding: 16px;">'
    . '<p style="margin: 0;">Offre valable jusqu\'au {{ expiry_date }}.</p></td></tr></tbody></table>';
$params = (new \MessageBird\Wire\Model\EmailBlockLanguageUpsert())
    ->setRevision(0)
    ->setFragment((new \MessageBird\Wire\Model\EmailBlockFragment())
        ->setSerializerVersion(2)
        ->setFragmentHtml($section));

$draft = $bird->email->blocks->languages->set('ebl_01krdgeqcxet5s7t44vh8rt9mg', 'fr', $params);
echo $draft->getRevision();

// Requires email_management:write permission in the target workspace.
$bird->email->blocks->languages->delete('ebl_01krdgeqcxet5s7t44vh8rt9mg', 'fr');

// Requires email_management:read permission in the target workspace.
foreach ($bird->email->blocks->languages->revisions->list('ebl_01krdgeqcxet5s7t44vh8rt9mg', 'en') as $revision) {
    echo $revision->getId(), ' ', $revision->getVersionNumber(), "\n";
}

// Requires email_management:read permission in the target workspace.
$revision = $bird->email->blocks->languages->revisions->get(
    'ebl_01krdgeqcxet5s7t44vh8rt9mg',
    'en',
    'ebr_01krdgeqcxet5s7t44vh8rt9mg',
);
echo $revision->getVersionNumber(), ' ', $revision->getFragment()?->getFragmentHtml();

$stats = $bird->email->stats->unsubscribes([
    'from' => '2026-12-01',
    'to' => '2026-12-28',
]);
foreach ($stats->getData() ?? [] as $row) {
    echo ($row->getTopicName() ?? 'All marketing'), ' ', $row->getUnsubscribes(), "\n";
}

foreach ($bird->email->topics->list() as $topic) {
    echo $topic->getId(), ' ', $topic->getName(), ' ', $topic->getOptOutCount(), "\n";
}

$topic = $bird->email->topics->get('etp_01krdgeqcxet5s7t44vh8rt9mg');
echo $topic->getName(), ' ', $topic->getOptOutCount(), ' ', $topic->getOptInCount();

$params = (new \MessageBird\Wire\Model\EmailTopicCreate())
    ->setName('Product newsletter')
    ->setDescription('Monthly product releases and roadmap updates.')
    ->setDefault('subscribed')
    ->setOneClick('topic')
    ->setVisibility('public');

$topic = $bird->email->topics->create($params);
echo $topic->getId(), ' ', $topic->getName();

$params = (new \MessageBird\Wire\Model\EmailTopicUpdate())
    ->setDescription('Monthly release notes and roadmap updates.')
    ->setOneClick('topic');

$topic = $bird->email->topics->update('etp_01krdgeqcxet5s7t44vh8rt9mg', $params);
echo $topic->getId(), ' ', $topic->getDescription();

$topic = $bird->email->topics->archive('etp_01krdgeqcxet5s7t44vh8rt9mg');
echo $topic->getId(), ' ', $topic->getArchivedAt()?->format(\DateTimeInterface::ATOM);

$topic = $bird->email->topics->unarchive('etp_01krdgeqcxet5s7t44vh8rt9mg');
echo $topic->getId();

$params = (new \MessageBird\Wire\Model\EmailTopicRecipientCheckRequest())
    ->setEmail('alex@example.com');

$check = $bird->email->topics->validateRecipient('etp_01krdgeqcxet5s7t44vh8rt9mg', $params);
echo ($check->getEligible() ? 'eligible' : 'ineligible'), ' ', ($check->getReason() ?? '');
