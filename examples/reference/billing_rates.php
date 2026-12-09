<?php

declare(strict_types=1);

use MessageBird\Bird;

$bird = new Bird(getenv('BIRD_API_KEY') ?: '');

foreach ($bird->billingRates->smsOutbound(['country_code' => 'US']) as $rate) {
    print_r($rate);
}

foreach ($bird->billingRates->smsInbound(['country_code' => 'US']) as $rate) {
    print_r($rate);
}

foreach ($bird->billingRates->smsSenders(['country_code' => 'US']) as $rate) {
    print_r($rate);
}

foreach ($bird->billingRates->sms10dlc() as $rate) {
    print_r($rate);
}

foreach ($bird->billingRates->mmsOutbound(['country_code' => 'US']) as $rate) {
    print_r($rate);
}

foreach ($bird->billingRates->mmsInbound(['country_code' => 'US']) as $rate) {
    print_r($rate);
}

foreach ($bird->billingRates->whatsappOutbound(['country_code' => 'US']) as $rate) {
    print_r($rate);
}

foreach ($bird->billingRates->whatsappCallingOutbound(['country_code' => 'US']) as $rate) {
    print_r($rate);
}

foreach ($bird->billingRates->whatsappCallingInbound() as $rate) {
    print_r($rate);
}

foreach ($bird->billingRates->voiceOutbound(['country_code' => 'US']) as $rate) {
    print_r($rate);
}

foreach ($bird->billingRates->voiceInbound(['country_code' => 'US']) as $rate) {
    print_r($rate);
}

foreach ($bird->billingRates->voiceFeatures() as $rate) {
    print_r($rate);
}

foreach ($bird->billingRates->numbers(['country_code' => 'US']) as $rate) {
    print_r($rate);
}

foreach ($bird->billingRates->email() as $rate) {
    print_r($rate);
}

foreach ($bird->billingRates->amb() as $rate) {
    print_r($rate);
}

foreach ($bird->billingRates->lookupPhoneNumber() as $rate) {
    print_r($rate);
}

foreach ($bird->billingRates->lookupEmail() as $rate) {
    print_r($rate);
}

$networks = $bird->billingRates->operatorNetworks();
print_r($networks->getData());
