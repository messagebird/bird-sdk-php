<?php

namespace MessageBird\Wire\Model;

/**
 * The message an Apple Pay request sends: the payment bubble and its image, the reply bubble that replaces it once the customer finishes the Apple Pay sheet, and the label beside the total on the sheet. Only a template holds it. An Apple Pay request renders the template and sends it. A message send does not accept it. Amounts, the currency, line items and shipping options come from the payment request, never from the template. The template can set the contact details Apple Pay asks for and the fallback link, for a request that leaves them out. These belong to the template: every language, and every read of a language, uses the default language's. A language keeps the values it was saved with, so making it the default makes those the template's. Bird fills the variables `amount`, `currency_code` and `order_reference` from the payment request. `amount` is the request's `amount` with its currency's minor-unit digits, such as `120.00`. It leaves out shipping options and later checkout updates, so the total the Apple Pay sheet asks the customer to pay can differ from it. Show it only as `{{ amount }}` or `{{ amount | money: currency_code }}`. Bird rejects a template that uses it any other way. Use `currency_code` and `order_reference` as text, or `currency_code` as the currency of `money`.
 */
class AMBApplePayMessage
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
     * The payment bubble the customer receives. Messages shows it in the large style, the only style Apple supports for Apple Pay.
     *
     * @var AMBApplePayReceivedMessage|null
     */
    protected $receivedMessage;
    /**
     * The bubble Messages shows after the customer completes the Apple Pay sheet. Apple's reply doesn't confirm that the payment settled, so use a title that doesn't state the outcome, such as `Payment`, the title Bird's own reply bubble has.
     *
     * @var AMBApplePayReplyMessage|null
     */
    protected $replyMessage;
    /**
     * The payment bubble's image, whose `identifier` is the bubble's `image_identifier`.
     *
     * @var list<AMBNativeImage>|null
     */
    protected $images;
    /**
     * Label beside the total on the Apple Pay sheet. Rendered, it is at most 100 characters and 256 UTF-8 bytes. Omit it to show the merchant display name. It may contain `{{ }}` placeholders.
     *
     * @var string|null
     */
    protected $totalLabel;
    /**
     * Shipping contact details Apple Pay asks the customer to confirm when a payment request that names this template leaves out `shipping_contact_fields`. A request that sends an empty list asks for none. Every language uses the default language's.
     *
     * @var list<string>|null
     */
    protected $shippingContactFields;
    /**
     * Billing contact details Apple Pay asks the customer to confirm when a payment request that names this template leaves out `billing_contact_fields`. A request that sends an empty list asks for none. Every language uses the default language's. Apple Pay returns only the postal address and name on the billing contact, so only `postal_address` and `name` are accepted.
     *
     * @var list<string>|null
     */
    protected $billingContactFields;
    /**
     * HTTPS page Apple opens when the customer's device can't pay with Apple Pay, when a payment request that names this template leaves out `fallback_url`. It may contain `{{ }}` placeholders, such as `https://shop.example.com/orders/{{ order_reference }}`, whose values are inserted as they are. Rendered, it is an HTTPS URL of at most 2,048 bytes without user information. Every language uses the default language's.
     *
     * @var string|null
     */
    protected $fallbackUrl;
    /**
     * The payment bubble the customer receives. Messages shows it in the large style, the only style Apple supports for Apple Pay.
     *
     * @return AMBApplePayReceivedMessage|null
     */
    public function getReceivedMessage(): ?AMBApplePayReceivedMessage
    {
        return $this->receivedMessage;
    }
    /**
     * The payment bubble the customer receives. Messages shows it in the large style, the only style Apple supports for Apple Pay.
     *
     * @param AMBApplePayReceivedMessage|null $receivedMessage
     *
     * @return self
     */
    public function setReceivedMessage(?AMBApplePayReceivedMessage $receivedMessage): self
    {
        $this->initialized['receivedMessage'] = true;
        $this->receivedMessage = $receivedMessage;
        return $this;
    }
    /**
     * The bubble Messages shows after the customer completes the Apple Pay sheet. Apple's reply doesn't confirm that the payment settled, so use a title that doesn't state the outcome, such as `Payment`, the title Bird's own reply bubble has.
     *
     * @return AMBApplePayReplyMessage|null
     */
    public function getReplyMessage(): ?AMBApplePayReplyMessage
    {
        return $this->replyMessage;
    }
    /**
     * The bubble Messages shows after the customer completes the Apple Pay sheet. Apple's reply doesn't confirm that the payment settled, so use a title that doesn't state the outcome, such as `Payment`, the title Bird's own reply bubble has.
     *
     * @param AMBApplePayReplyMessage|null $replyMessage
     *
     * @return self
     */
    public function setReplyMessage(?AMBApplePayReplyMessage $replyMessage): self
    {
        $this->initialized['replyMessage'] = true;
        $this->replyMessage = $replyMessage;
        return $this;
    }
    /**
     * The payment bubble's image, whose `identifier` is the bubble's `image_identifier`.
     *
     * @return list<AMBNativeImage>|null
     */
    public function getImages(): ?array
    {
        return $this->images;
    }
    /**
     * The payment bubble's image, whose `identifier` is the bubble's `image_identifier`.
     *
     * @param list<AMBNativeImage>|null $images
     *
     * @return self
     */
    public function setImages(?array $images): self
    {
        $this->initialized['images'] = true;
        $this->images = $images;
        return $this;
    }
    /**
     * Label beside the total on the Apple Pay sheet. Rendered, it is at most 100 characters and 256 UTF-8 bytes. Omit it to show the merchant display name. It may contain `{{ }}` placeholders.
     *
     * @return string|null
     */
    public function getTotalLabel(): ?string
    {
        return $this->totalLabel;
    }
    /**
     * Label beside the total on the Apple Pay sheet. Rendered, it is at most 100 characters and 256 UTF-8 bytes. Omit it to show the merchant display name. It may contain `{{ }}` placeholders.
     *
     * @param string|null $totalLabel
     *
     * @return self
     */
    public function setTotalLabel(?string $totalLabel): self
    {
        $this->initialized['totalLabel'] = true;
        $this->totalLabel = $totalLabel;
        return $this;
    }
    /**
     * Shipping contact details Apple Pay asks the customer to confirm when a payment request that names this template leaves out `shipping_contact_fields`. A request that sends an empty list asks for none. Every language uses the default language's.
     *
     * @return list<string>|null
     */
    public function getShippingContactFields(): ?array
    {
        return $this->shippingContactFields;
    }
    /**
     * Shipping contact details Apple Pay asks the customer to confirm when a payment request that names this template leaves out `shipping_contact_fields`. A request that sends an empty list asks for none. Every language uses the default language's.
     *
     * @param list<string>|null $shippingContactFields
     *
     * @return self
     */
    public function setShippingContactFields(?array $shippingContactFields): self
    {
        $this->initialized['shippingContactFields'] = true;
        $this->shippingContactFields = $shippingContactFields;
        return $this;
    }
    /**
     * Billing contact details Apple Pay asks the customer to confirm when a payment request that names this template leaves out `billing_contact_fields`. A request that sends an empty list asks for none. Every language uses the default language's. Apple Pay returns only the postal address and name on the billing contact, so only `postal_address` and `name` are accepted.
     *
     * @return list<string>|null
     */
    public function getBillingContactFields(): ?array
    {
        return $this->billingContactFields;
    }
    /**
     * Billing contact details Apple Pay asks the customer to confirm when a payment request that names this template leaves out `billing_contact_fields`. A request that sends an empty list asks for none. Every language uses the default language's. Apple Pay returns only the postal address and name on the billing contact, so only `postal_address` and `name` are accepted.
     *
     * @param list<string>|null $billingContactFields
     *
     * @return self
     */
    public function setBillingContactFields(?array $billingContactFields): self
    {
        $this->initialized['billingContactFields'] = true;
        $this->billingContactFields = $billingContactFields;
        return $this;
    }
    /**
     * HTTPS page Apple opens when the customer's device can't pay with Apple Pay, when a payment request that names this template leaves out `fallback_url`. It may contain `{{ }}` placeholders, such as `https://shop.example.com/orders/{{ order_reference }}`, whose values are inserted as they are. Rendered, it is an HTTPS URL of at most 2,048 bytes without user information. Every language uses the default language's.
     *
     * @return string|null
     */
    public function getFallbackUrl(): ?string
    {
        return $this->fallbackUrl;
    }
    /**
     * HTTPS page Apple opens when the customer's device can't pay with Apple Pay, when a payment request that names this template leaves out `fallback_url`. It may contain `{{ }}` placeholders, such as `https://shop.example.com/orders/{{ order_reference }}`, whose values are inserted as they are. Rendered, it is an HTTPS URL of at most 2,048 bytes without user information. Every language uses the default language's.
     *
     * @param string|null $fallbackUrl
     *
     * @return self
     */
    public function setFallbackUrl(?string $fallbackUrl): self
    {
        $this->initialized['fallbackUrl'] = true;
        $this->fallbackUrl = $fallbackUrl;
        return $this;
    }
}
