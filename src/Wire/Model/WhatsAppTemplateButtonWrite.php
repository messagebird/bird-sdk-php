<?php

namespace MessageBird\Wire\Model;

/**
 * One button, as written to a draft.
 */
class WhatsAppTemplateButtonWrite
{
    /**
     * @var array
     */
    protected $initialized = [];
    public function isInitialized($property): bool
    {
        return array_key_exists($property, $this->initialized);
    }
    /**
     * A button's behavior.
     * 
     * - `url`: opens a link.
     * - `quick_reply`: sends its own label back to you as an inbound message.
     * - `phone_number`: dials the number it carries.
     * - `otp`: copies a one-time passcode. It belongs only on an authentication
     *   template, and that template takes no other button type.
     * - `copy_code`: copies a coupon code to the recipient's clipboard. It belongs
     *   only on a marketing template, which takes at most one.
     * - `request_contact_info`: asks the recipient to share the phone number their
     *   WhatsApp account carries. It belongs only on a utility or marketing
     *   template, as that template's only button.
     * - `voice_call`: starts a WhatsApp call to the number that sent the message.
     *   It belongs only on a utility or marketing template, which takes at most
     *   one, and never on a carousel card. Calling must be turned on for that
     *   number.
     * 
     * Any other value is rejected.
     * 
     *
     * @var string|null
     */
    protected $type;
    /**
     * How the recipient receives the passcode. Send it only on an `otp` button. `one_tap` and `zero_tap` work only on Android, with an app that has completed WhatsApp's handshake before you send. Otherwise WhatsApp shows the copy-code button instead and reports no error.
     * 
     *
     * @var string|null
     */
    protected $otpType;
    /**
     * The button's label, which each button type treats differently.
     * 
     * - `url`, `quick_reply`, `phone_number`: your own label. Required.
     * - `otp`: omit it, whatever the `otp_type`. WhatsApp writes and
     *   translates this label itself. The template preview shows it before
     *   you submit.
     * - `copy_code`: omit it. WhatsApp fixes this label and does not let you
     *   change it.
     * - `request_contact_info`: omit it. WhatsApp fixes this label too and
     *   writes `Share Contact Info`, which is also what a submitted button
     *   reads back as, so a read button can be written back unchanged.
     * - `voice_call`: optional, up to 20 characters. WhatsApp shows
     *   `Call Now` when you omit it.
     * 
     * A draft takes any label, so this may be empty on a draft and is required
     * only before submission. A label a fixed-label button may not carry is
     * refused rather than silently replaced: the submit comes back as
     * `valid: false` with an `errors` entry naming this field, in every
     * language.
     * 
     *
     * @var string|null
     */
    protected $text;
    /**
     * The address a `url` button opens. An address with a placeholder is personalized per recipient, and one without is the same for everyone. At most one variable, and it must sit at the end of the address, written as `{{1}}`. A button address is numbered this way even on a template whose text uses named variables. A variable needs its example value in `example_parameters`. May be empty on a draft; required before submission.
     * 
     *
     * @var string|null
     */
    protected $url;
    /**
     * The number a `phone_number` button dials, in international format. Some countries publish numbers with a leading zero after the country calling code; WhatsApp strips that zero, so give a number that dials without it. May be empty on a draft; required before submission.
     * 
     *
     * @var string|null
     */
    protected $phoneNumber;
    /**
     * How long a `voice_call` button stays active, in minutes: 1,440 (1 day) to 43,200 (30 days). Send it only on a `voice_call` button; omit it to leave the duration to WhatsApp.
     * 
     *
     * @var int|null
     */
    protected $ttlMinutes;
    /**
     * The Android apps that receive the passcode, up to five. Send it only on an `otp` button whose `otp_type` is `one_tap` or `zero_tap`, where at least one app is required before submission.
     * 
     *
     * @var list<WhatsAppTemplateSupportedAppWrite>|null
     */
    protected $supportedApps;
    /**
     * Your acceptance of WhatsApp's terms for zero-tap, under which you make sure your users expect the code to be filled in automatically. Send it only on an `otp` button whose `otp_type` is `zero_tap`, where it must be `true` before submission.
     * 
     *
     * @var bool|null
     */
    protected $zeroTapTermsAccepted;
    /**
     * The value that fills the variable in `url`, which WhatsApp reviews in the filled address. Send only the value, so a `{{1}}` standing for an order number takes `A-4192`. Required whenever `url` carries a variable. Also required on a `copy_code` button as one `text` entry. The entry carries a sample coupon code of at most 20 characters for WhatsApp to review. Each recipient copies the code you provide when sending the message.
     * 
     *
     * @var list<WhatsAppTemplateExampleParameterWrite>|null
     */
    protected $exampleParameters;
    /**
     * A button's behavior.
     * 
     * - `url`: opens a link.
     * - `quick_reply`: sends its own label back to you as an inbound message.
     * - `phone_number`: dials the number it carries.
     * - `otp`: copies a one-time passcode. It belongs only on an authentication
     *   template, and that template takes no other button type.
     * - `copy_code`: copies a coupon code to the recipient's clipboard. It belongs
     *   only on a marketing template, which takes at most one.
     * - `request_contact_info`: asks the recipient to share the phone number their
     *   WhatsApp account carries. It belongs only on a utility or marketing
     *   template, as that template's only button.
     * - `voice_call`: starts a WhatsApp call to the number that sent the message.
     *   It belongs only on a utility or marketing template, which takes at most
     *   one, and never on a carousel card. Calling must be turned on for that
     *   number.
     * 
     * Any other value is rejected.
     * 
     *
     * @return string|null
     */
    public function getType(): ?string
    {
        return $this->type;
    }
    /**
    * A button's behavior.
    
    - `url`: opens a link.
    - `quick_reply`: sends its own label back to you as an inbound message.
    - `phone_number`: dials the number it carries.
    - `otp`: copies a one-time passcode. It belongs only on an authentication
     template, and that template takes no other button type.
    - `copy_code`: copies a coupon code to the recipient's clipboard. It belongs
     only on a marketing template, which takes at most one.
    - `request_contact_info`: asks the recipient to share the phone number their
     WhatsApp account carries. It belongs only on a utility or marketing
     template, as that template's only button.
    - `voice_call`: starts a WhatsApp call to the number that sent the message.
     It belongs only on a utility or marketing template, which takes at most
     one, and never on a carousel card. Calling must be turned on for that
     number.
    
    Any other value is rejected.
    
    *
    * @param string|null $type
    *
    * @return self
    */
    public function setType(?string $type): self
    {
        $this->initialized['type'] = true;
        $this->type = $type;
        return $this;
    }
    /**
     * How the recipient receives the passcode. Send it only on an `otp` button. `one_tap` and `zero_tap` work only on Android, with an app that has completed WhatsApp's handshake before you send. Otherwise WhatsApp shows the copy-code button instead and reports no error.
     * 
     *
     * @return string|null
     */
    public function getOtpType(): ?string
    {
        return $this->otpType;
    }
    /**
     * How the recipient receives the passcode. Send it only on an `otp` button. `one_tap` and `zero_tap` work only on Android, with an app that has completed WhatsApp's handshake before you send. Otherwise WhatsApp shows the copy-code button instead and reports no error.
     *
     * @param string|null $otpType
     *
     * @return self
     */
    public function setOtpType(?string $otpType): self
    {
        $this->initialized['otpType'] = true;
        $this->otpType = $otpType;
        return $this;
    }
    /**
     * The button's label, which each button type treats differently.
     * 
     * - `url`, `quick_reply`, `phone_number`: your own label. Required.
     * - `otp`: omit it, whatever the `otp_type`. WhatsApp writes and
     *   translates this label itself. The template preview shows it before
     *   you submit.
     * - `copy_code`: omit it. WhatsApp fixes this label and does not let you
     *   change it.
     * - `request_contact_info`: omit it. WhatsApp fixes this label too and
     *   writes `Share Contact Info`, which is also what a submitted button
     *   reads back as, so a read button can be written back unchanged.
     * - `voice_call`: optional, up to 20 characters. WhatsApp shows
     *   `Call Now` when you omit it.
     * 
     * A draft takes any label, so this may be empty on a draft and is required
     * only before submission. A label a fixed-label button may not carry is
     * refused rather than silently replaced: the submit comes back as
     * `valid: false` with an `errors` entry naming this field, in every
     * language.
     * 
     *
     * @return string|null
     */
    public function getText(): ?string
    {
        return $this->text;
    }
    /**
    * The button's label, which each button type treats differently.
    
    - `url`, `quick_reply`, `phone_number`: your own label. Required.
    - `otp`: omit it, whatever the `otp_type`. WhatsApp writes and
     translates this label itself. The template preview shows it before
     you submit.
    - `copy_code`: omit it. WhatsApp fixes this label and does not let you
     change it.
    - `request_contact_info`: omit it. WhatsApp fixes this label too and
     writes `Share Contact Info`, which is also what a submitted button
     reads back as, so a read button can be written back unchanged.
    - `voice_call`: optional, up to 20 characters. WhatsApp shows
     `Call Now` when you omit it.
    
    A draft takes any label, so this may be empty on a draft and is required
    only before submission. A label a fixed-label button may not carry is
    refused rather than silently replaced: the submit comes back as
    `valid: false` with an `errors` entry naming this field, in every
    language.
    
    *
    * @param string|null $text
    *
    * @return self
    */
    public function setText(?string $text): self
    {
        $this->initialized['text'] = true;
        $this->text = $text;
        return $this;
    }
    /**
     * The address a `url` button opens. An address with a placeholder is personalized per recipient, and one without is the same for everyone. At most one variable, and it must sit at the end of the address, written as `{{1}}`. A button address is numbered this way even on a template whose text uses named variables. A variable needs its example value in `example_parameters`. May be empty on a draft; required before submission.
     * 
     *
     * @return string|null
     */
    public function getUrl(): ?string
    {
        return $this->url;
    }
    /**
     * The address a `url` button opens. An address with a placeholder is personalized per recipient, and one without is the same for everyone. At most one variable, and it must sit at the end of the address, written as `{{1}}`. A button address is numbered this way even on a template whose text uses named variables. A variable needs its example value in `example_parameters`. May be empty on a draft; required before submission.
     *
     * @param string|null $url
     *
     * @return self
     */
    public function setUrl(?string $url): self
    {
        $this->initialized['url'] = true;
        $this->url = $url;
        return $this;
    }
    /**
     * The number a `phone_number` button dials, in international format. Some countries publish numbers with a leading zero after the country calling code; WhatsApp strips that zero, so give a number that dials without it. May be empty on a draft; required before submission.
     * 
     *
     * @return string|null
     */
    public function getPhoneNumber(): ?string
    {
        return $this->phoneNumber;
    }
    /**
     * The number a `phone_number` button dials, in international format. Some countries publish numbers with a leading zero after the country calling code; WhatsApp strips that zero, so give a number that dials without it. May be empty on a draft; required before submission.
     *
     * @param string|null $phoneNumber
     *
     * @return self
     */
    public function setPhoneNumber(?string $phoneNumber): self
    {
        $this->initialized['phoneNumber'] = true;
        $this->phoneNumber = $phoneNumber;
        return $this;
    }
    /**
     * How long a `voice_call` button stays active, in minutes: 1,440 (1 day) to 43,200 (30 days). Send it only on a `voice_call` button; omit it to leave the duration to WhatsApp.
     * 
     *
     * @return int|null
     */
    public function getTtlMinutes(): ?int
    {
        return $this->ttlMinutes;
    }
    /**
     * How long a `voice_call` button stays active, in minutes: 1,440 (1 day) to 43,200 (30 days). Send it only on a `voice_call` button; omit it to leave the duration to WhatsApp.
     *
     * @param int|null $ttlMinutes
     *
     * @return self
     */
    public function setTtlMinutes(?int $ttlMinutes): self
    {
        $this->initialized['ttlMinutes'] = true;
        $this->ttlMinutes = $ttlMinutes;
        return $this;
    }
    /**
     * The Android apps that receive the passcode, up to five. Send it only on an `otp` button whose `otp_type` is `one_tap` or `zero_tap`, where at least one app is required before submission.
     * 
     *
     * @return list<WhatsAppTemplateSupportedAppWrite>|null
     */
    public function getSupportedApps(): ?array
    {
        return $this->supportedApps;
    }
    /**
     * The Android apps that receive the passcode, up to five. Send it only on an `otp` button whose `otp_type` is `one_tap` or `zero_tap`, where at least one app is required before submission.
     *
     * @param list<WhatsAppTemplateSupportedAppWrite>|null $supportedApps
     *
     * @return self
     */
    public function setSupportedApps(?array $supportedApps): self
    {
        $this->initialized['supportedApps'] = true;
        $this->supportedApps = $supportedApps;
        return $this;
    }
    /**
     * Your acceptance of WhatsApp's terms for zero-tap, under which you make sure your users expect the code to be filled in automatically. Send it only on an `otp` button whose `otp_type` is `zero_tap`, where it must be `true` before submission.
     * 
     *
     * @return bool|null
     */
    public function getZeroTapTermsAccepted(): ?bool
    {
        return $this->zeroTapTermsAccepted;
    }
    /**
     * Your acceptance of WhatsApp's terms for zero-tap, under which you make sure your users expect the code to be filled in automatically. Send it only on an `otp` button whose `otp_type` is `zero_tap`, where it must be `true` before submission.
     *
     * @param bool|null $zeroTapTermsAccepted
     *
     * @return self
     */
    public function setZeroTapTermsAccepted(?bool $zeroTapTermsAccepted): self
    {
        $this->initialized['zeroTapTermsAccepted'] = true;
        $this->zeroTapTermsAccepted = $zeroTapTermsAccepted;
        return $this;
    }
    /**
     * The value that fills the variable in `url`, which WhatsApp reviews in the filled address. Send only the value, so a `{{1}}` standing for an order number takes `A-4192`. Required whenever `url` carries a variable. Also required on a `copy_code` button as one `text` entry. The entry carries a sample coupon code of at most 20 characters for WhatsApp to review. Each recipient copies the code you provide when sending the message.
     * 
     *
     * @return list<WhatsAppTemplateExampleParameterWrite>|null
     */
    public function getExampleParameters(): ?array
    {
        return $this->exampleParameters;
    }
    /**
     * The value that fills the variable in `url`, which WhatsApp reviews in the filled address. Send only the value, so a `{{1}}` standing for an order number takes `A-4192`. Required whenever `url` carries a variable. Also required on a `copy_code` button as one `text` entry. The entry carries a sample coupon code of at most 20 characters for WhatsApp to review. Each recipient copies the code you provide when sending the message.
     *
     * @param list<WhatsAppTemplateExampleParameterWrite>|null $exampleParameters
     *
     * @return self
     */
    public function setExampleParameters(?array $exampleParameters): self
    {
        $this->initialized['exampleParameters'] = true;
        $this->exampleParameters = $exampleParameters;
        return $this;
    }
}
