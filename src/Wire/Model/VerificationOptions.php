<?php

namespace MessageBird\Wire\Model;

/**
 * Per-request overrides applied to this verification only. `language` picks one of Bird's built-in translations; a custom sender that carries its own template renders the language that template stocks instead. An email template pinned to a custom email sender falls back to its own default language rather than to English (Verify only accepts templates whose language settings fall back). A WhatsApp authentication template follows its own missing-language policy: it falls back to its default or, when set to fail, refuses the send for a language it does not stock. The requested tag stays fixed for the verification.
 */
class VerificationOptions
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
     * Passcode length for this verification. Omit to use the configured length.
     *
     * @var int|null
     */
    protected $codeLength;
    /**
     * Reorder or narrow the delivery channels for this request. List channel names in the order to try them; a channel you omit is not used for this request, and a channel not already enabled for the recipient is ignored. A list that leaves no usable channel fails the request with `422`. Omit the field to use the configured order. Flash Call uses separate create and check operations. Including `flash_call` here returns `422 E13044`.
     *
     * @var list<string>|null
     */
    protected $channels;
    /**
     * A language tag in BCP-47 form, for example `en` or `pt-BR`.
     *
     * @var string|null
     */
    protected $language;
    /**
     * The website this verification's passcodes are entered on, such as `https://login.example.com`, replacing the configured origin for this verification only. Write it as `https://` and a lowercase host, with no port, path or trailing slash; an internationalized host uses its `xn--` form. Any other form is rejected with `422`, naming the form to send when there is one. Each SMS passcode then ends with a line such as `@login.example.com #123456`, which browsers read to offer the code on that site and which can add an SMS segment in languages that need Unicode encoding. Each email passcode carries an `OTP-Token` header with the code and this website, unless `autofill_top_level_origin` is set. An `android_app_hash` replaces the SMS line. A retry of a verification still in progress keeps the origin it started with.
     *
     * @var string|null
     */
    protected $autofillOrigin;
    /**
     * For a passcode entered in a cross-origin frame, such as a payment form embedded in a shop's checkout, the website of the top-level page in the browser tab. `autofill_origin` then names the frame. The SMS line names both sites, as in `@shop.example #123456 @pay.example`, and email passcodes carry no `OTP-Token` header, which can name only one site. It uses the same format as `autofill_origin`. The request is rejected with `422` when the value is not in that format, when no `autofill_origin` is set in the request or the configuration, or when it equals that origin. Autofill works only when this page embeds the frame directly.
     *
     * @var string|null
     */
    protected $autofillTopLevelOrigin;
    /**
     * The Android app that reads this verification's SMS passcodes through Google's SMS Retriever API, replacing the configured hash for this verification only. Send the 11-character app hash computed from the app's package name and signing certificate, such as `FA+9qCX9VSu`; any other form is rejected with `422`. Each SMS passcode is then a short message ending with the hash on its own line, within the API's 140-byte limit, and names no website. Email passcodes don't change: they carry the `OTP-Token` header exactly as they would without a hash. A retry of a verification still in progress keeps the hash it started with.
     *
     * @var string|null
     */
    protected $androidAppHash;
    /**
     * Passcode length for this verification. Omit to use the configured length.
     *
     * @return int|null
     */
    public function getCodeLength(): ?int
    {
        return $this->codeLength;
    }
    /**
     * Passcode length for this verification. Omit to use the configured length.
     *
     * @param int|null $codeLength
     *
     * @return self
     */
    public function setCodeLength(?int $codeLength): self
    {
        $this->initialized['codeLength'] = true;
        $this->codeLength = $codeLength;
        return $this;
    }
    /**
     * Reorder or narrow the delivery channels for this request. List channel names in the order to try them; a channel you omit is not used for this request, and a channel not already enabled for the recipient is ignored. A list that leaves no usable channel fails the request with `422`. Omit the field to use the configured order. Flash Call uses separate create and check operations. Including `flash_call` here returns `422 E13044`.
     *
     * @return list<string>|null
     */
    public function getChannels(): ?array
    {
        return $this->channels;
    }
    /**
     * Reorder or narrow the delivery channels for this request. List channel names in the order to try them; a channel you omit is not used for this request, and a channel not already enabled for the recipient is ignored. A list that leaves no usable channel fails the request with `422`. Omit the field to use the configured order. Flash Call uses separate create and check operations. Including `flash_call` here returns `422 E13044`.
     *
     * @param list<string>|null $channels
     *
     * @return self
     */
    public function setChannels(?array $channels): self
    {
        $this->initialized['channels'] = true;
        $this->channels = $channels;
        return $this;
    }
    /**
     * A language tag in BCP-47 form, for example `en` or `pt-BR`.
     *
     * @return string|null
     */
    public function getLanguage(): ?string
    {
        return $this->language;
    }
    /**
     * A language tag in BCP-47 form, for example `en` or `pt-BR`.
     *
     * @param string|null $language
     *
     * @return self
     */
    public function setLanguage(?string $language): self
    {
        $this->initialized['language'] = true;
        $this->language = $language;
        return $this;
    }
    /**
     * The website this verification's passcodes are entered on, such as `https://login.example.com`, replacing the configured origin for this verification only. Write it as `https://` and a lowercase host, with no port, path or trailing slash; an internationalized host uses its `xn--` form. Any other form is rejected with `422`, naming the form to send when there is one. Each SMS passcode then ends with a line such as `@login.example.com #123456`, which browsers read to offer the code on that site and which can add an SMS segment in languages that need Unicode encoding. Each email passcode carries an `OTP-Token` header with the code and this website, unless `autofill_top_level_origin` is set. An `android_app_hash` replaces the SMS line. A retry of a verification still in progress keeps the origin it started with.
     *
     * @return string|null
     */
    public function getAutofillOrigin(): ?string
    {
        return $this->autofillOrigin;
    }
    /**
     * The website this verification's passcodes are entered on, such as `https://login.example.com`, replacing the configured origin for this verification only. Write it as `https://` and a lowercase host, with no port, path or trailing slash; an internationalized host uses its `xn--` form. Any other form is rejected with `422`, naming the form to send when there is one. Each SMS passcode then ends with a line such as `@login.example.com #123456`, which browsers read to offer the code on that site and which can add an SMS segment in languages that need Unicode encoding. Each email passcode carries an `OTP-Token` header with the code and this website, unless `autofill_top_level_origin` is set. An `android_app_hash` replaces the SMS line. A retry of a verification still in progress keeps the origin it started with.
     *
     * @param string|null $autofillOrigin
     *
     * @return self
     */
    public function setAutofillOrigin(?string $autofillOrigin): self
    {
        $this->initialized['autofillOrigin'] = true;
        $this->autofillOrigin = $autofillOrigin;
        return $this;
    }
    /**
     * For a passcode entered in a cross-origin frame, such as a payment form embedded in a shop's checkout, the website of the top-level page in the browser tab. `autofill_origin` then names the frame. The SMS line names both sites, as in `@shop.example #123456 @pay.example`, and email passcodes carry no `OTP-Token` header, which can name only one site. It uses the same format as `autofill_origin`. The request is rejected with `422` when the value is not in that format, when no `autofill_origin` is set in the request or the configuration, or when it equals that origin. Autofill works only when this page embeds the frame directly.
     *
     * @return string|null
     */
    public function getAutofillTopLevelOrigin(): ?string
    {
        return $this->autofillTopLevelOrigin;
    }
    /**
     * For a passcode entered in a cross-origin frame, such as a payment form embedded in a shop's checkout, the website of the top-level page in the browser tab. `autofill_origin` then names the frame. The SMS line names both sites, as in `@shop.example #123456 @pay.example`, and email passcodes carry no `OTP-Token` header, which can name only one site. It uses the same format as `autofill_origin`. The request is rejected with `422` when the value is not in that format, when no `autofill_origin` is set in the request or the configuration, or when it equals that origin. Autofill works only when this page embeds the frame directly.
     *
     * @param string|null $autofillTopLevelOrigin
     *
     * @return self
     */
    public function setAutofillTopLevelOrigin(?string $autofillTopLevelOrigin): self
    {
        $this->initialized['autofillTopLevelOrigin'] = true;
        $this->autofillTopLevelOrigin = $autofillTopLevelOrigin;
        return $this;
    }
    /**
     * The Android app that reads this verification's SMS passcodes through Google's SMS Retriever API, replacing the configured hash for this verification only. Send the 11-character app hash computed from the app's package name and signing certificate, such as `FA+9qCX9VSu`; any other form is rejected with `422`. Each SMS passcode is then a short message ending with the hash on its own line, within the API's 140-byte limit, and names no website. Email passcodes don't change: they carry the `OTP-Token` header exactly as they would without a hash. A retry of a verification still in progress keeps the hash it started with.
     *
     * @return string|null
     */
    public function getAndroidAppHash(): ?string
    {
        return $this->androidAppHash;
    }
    /**
     * The Android app that reads this verification's SMS passcodes through Google's SMS Retriever API, replacing the configured hash for this verification only. Send the 11-character app hash computed from the app's package name and signing certificate, such as `FA+9qCX9VSu`; any other form is rejected with `422`. Each SMS passcode is then a short message ending with the hash on its own line, within the API's 140-byte limit, and names no website. Email passcodes don't change: they carry the `OTP-Token` header exactly as they would without a hash. A retry of a verification still in progress keeps the hash it started with.
     *
     * @param string|null $androidAppHash
     *
     * @return self
     */
    public function setAndroidAppHash(?string $androidAppHash): self
    {
        $this->initialized['androidAppHash'] = true;
        $this->androidAppHash = $androidAppHash;
        return $this;
    }
}
