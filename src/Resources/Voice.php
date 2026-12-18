<?php

declare(strict_types=1);

namespace MessageBird\Resources;

use MessageBird\Bird;

final class Voice
{
    public readonly VoiceLegs $legs;
    public readonly VoiceCalls $calls;

    public readonly VoiceTrunks $trunks;

    public readonly VoiceNumbers $numbers;

    public readonly VoiceSettingsResource $settings;

    public readonly VoiceVerifiedNumbers $verifiedNumbers;

    public readonly VoiceDestinations $destinations;

    public readonly VoiceSessionCredentials $sessionCredentials;

    public readonly VoiceRingGroups $ringGroups;

    public readonly VoiceSipUsers $sipUsers;

    public readonly VoiceRegistrations $registrations;


    public function __construct(Bird $client)
    {
        $this->legs = new VoiceLegs($client);
        $this->trunks = new VoiceTrunks($client);
        $this->numbers = new VoiceNumbers($client);
        $this->settings = new VoiceSettingsResource($client);
        $this->verifiedNumbers = new VoiceVerifiedNumbers($client);
        $this->destinations = new VoiceDestinations($client);
        $this->sessionCredentials = new VoiceSessionCredentials($client);
        $this->calls = new VoiceCalls($client);
        $this->ringGroups = new VoiceRingGroups($client);
        $this->sipUsers = new VoiceSipUsers($client);
        $this->registrations = new VoiceRegistrations($client);
    }
}
