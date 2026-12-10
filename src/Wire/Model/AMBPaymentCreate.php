<?php

namespace MessageBird\Wire\Model;

class AMBPaymentCreate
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
     * Isolates provider test data from live merchant payments.
     *
     * @var string|null
     */
    protected $environment;
    /**
     * Human-readable payment description shown in the Messages bubble, limited to 256 UTF-8 bytes. Optional for compatibility with existing requests. Sending it with `template`, which sets the bubble, returns `422`.
     *
     * @var string|null
     */
    protected $description;
    /**
     * Your reference for the order, such as your order number. Bird refuses the request while the business already has an unresolved or successful payment for the same reference in the same environment.
     *
     * @var string|null
     */
    protected $orderReference;
    /**
     * Positive order amount in exact decimal units of the payment currency, before any shipping option. It must be a whole number of minor units, at most 99,999,999 minor units, and equal the sum of `line_items` when supplied. Extra trailing zeroes are allowed.
     * 
     *
     * @var string|null
     */
    protected $amount;
    /**
     * The payment currency as an upper-case ISO 4217 code, such as `USD` or `EUR`.
     *
     * @var string|null
     */
    protected $currencyCode;
    /**
     * Label shown beside the total on the Apple Pay sheet, limited to 100 characters and 256 UTF-8 bytes. Defaults to the configured merchant display name; separate from the message description. With `template`, the sheet shows the template's `total_label`, or the merchant display name when the template has none, and sending `total_label` as well returns `422`.
     *
     * @var string|null
     */
    protected $totalLabel;
    /**
     * @var list<AMBPaymentLineItem>|null
     */
    protected $lineItems;
    /**
     * Shipping contact details Apple Pay asks the customer to confirm, filled from their Wallet. With `template`, leaving it out uses the template's `shipping_contact_fields`, and an empty list asks for none. Once the payment succeeds, List conversation payments returns them as `shipping_contact`. The payment provider records the name, phone number and address as the payment's shipping details, and the email as its billing email. Stripe records shipping details only when both `name` and `postal_address` are asked for.
     *
     * @var list<string>|null
     */
    protected $shippingContactFields;
    /**
     * Billing contact details Apple Pay asks the customer to confirm. With `template`, leaving it out uses the template's `billing_contact_fields`, and an empty list asks for none. Accepts only `postal_address` and `name`, the details Apple Pay returns on the billing contact. Once the payment succeeds, List conversation payments returns them as `billing_contact`, and the payment provider records them as the payment's billing details.
     *
     * @var list<string>|null
     */
    protected $billingContactFields;
    /**
     * Shipping options the customer chooses from on the Apple Pay sheet. The first is the default. With options, `amount` and `line_items` cover the order before shipping, the customer pays the line items plus the chosen option, and `line_items` holds at most 19 lines. The configuration's checkout update URL can replace the options and line items while the customer is on the sheet. Each option's total must stay within 99,999,999 minor units and be chargeable by the connection's provider. Controlled test payments can't offer options.
     * 
     *
     * @var list<AMBPaymentShippingMethod>|null
     */
    protected $shippingMethods;
    /**
     * HTTPS page Apple opens when the customer's device can't pay with Apple Pay, such as your web checkout. With `template`, leaving it out uses the template's `fallback_url`. If that link doesn't render as an HTTPS URL of at most 2,048 bytes without user information, for example because of the `order_reference`, the request returns `422` naming `apple_pay.fallback_url`; send your own `fallback_url` instead.
     *
     * @var string|null
     */
    protected $fallbackUrl;
    /**
     * The Apple Pay message template whose bubbles, image and total label the request sends, and whose contact fields and fallback link it takes for the ones it leaves out. The template must be a published Apple Pay message. Bird renders it when it accepts the request, so a template change after Bird queues the message does not alter it. Omit it to send Bird's bubble, titled with `description` or, without one, the total label.
     * 
     *
     * @var AMBPaymentCreateTemplate|null
     */
    protected $template;
    /**
     * Isolates provider test data from live merchant payments.
     *
     * @return string|null
     */
    public function getEnvironment(): ?string
    {
        return $this->environment;
    }
    /**
     * Isolates provider test data from live merchant payments.
     *
     * @param string|null $environment
     *
     * @return self
     */
    public function setEnvironment(?string $environment): self
    {
        $this->initialized['environment'] = true;
        $this->environment = $environment;
        return $this;
    }
    /**
     * Human-readable payment description shown in the Messages bubble, limited to 256 UTF-8 bytes. Optional for compatibility with existing requests. Sending it with `template`, which sets the bubble, returns `422`.
     *
     * @return string|null
     */
    public function getDescription(): ?string
    {
        return $this->description;
    }
    /**
     * Human-readable payment description shown in the Messages bubble, limited to 256 UTF-8 bytes. Optional for compatibility with existing requests. Sending it with `template`, which sets the bubble, returns `422`.
     *
     * @param string|null $description
     *
     * @return self
     */
    public function setDescription(?string $description): self
    {
        $this->initialized['description'] = true;
        $this->description = $description;
        return $this;
    }
    /**
     * Your reference for the order, such as your order number. Bird refuses the request while the business already has an unresolved or successful payment for the same reference in the same environment.
     *
     * @return string|null
     */
    public function getOrderReference(): ?string
    {
        return $this->orderReference;
    }
    /**
     * Your reference for the order, such as your order number. Bird refuses the request while the business already has an unresolved or successful payment for the same reference in the same environment.
     *
     * @param string|null $orderReference
     *
     * @return self
     */
    public function setOrderReference(?string $orderReference): self
    {
        $this->initialized['orderReference'] = true;
        $this->orderReference = $orderReference;
        return $this;
    }
    /**
     * Positive order amount in exact decimal units of the payment currency, before any shipping option. It must be a whole number of minor units, at most 99,999,999 minor units, and equal the sum of `line_items` when supplied. Extra trailing zeroes are allowed.
     * 
     *
     * @return string|null
     */
    public function getAmount(): ?string
    {
        return $this->amount;
    }
    /**
     * Positive order amount in exact decimal units of the payment currency, before any shipping option. It must be a whole number of minor units, at most 99,999,999 minor units, and equal the sum of `line_items` when supplied. Extra trailing zeroes are allowed.
     *
     * @param string|null $amount
     *
     * @return self
     */
    public function setAmount(?string $amount): self
    {
        $this->initialized['amount'] = true;
        $this->amount = $amount;
        return $this;
    }
    /**
     * The payment currency as an upper-case ISO 4217 code, such as `USD` or `EUR`.
     *
     * @return string|null
     */
    public function getCurrencyCode(): ?string
    {
        return $this->currencyCode;
    }
    /**
     * The payment currency as an upper-case ISO 4217 code, such as `USD` or `EUR`.
     *
     * @param string|null $currencyCode
     *
     * @return self
     */
    public function setCurrencyCode(?string $currencyCode): self
    {
        $this->initialized['currencyCode'] = true;
        $this->currencyCode = $currencyCode;
        return $this;
    }
    /**
     * Label shown beside the total on the Apple Pay sheet, limited to 100 characters and 256 UTF-8 bytes. Defaults to the configured merchant display name; separate from the message description. With `template`, the sheet shows the template's `total_label`, or the merchant display name when the template has none, and sending `total_label` as well returns `422`.
     *
     * @return string|null
     */
    public function getTotalLabel(): ?string
    {
        return $this->totalLabel;
    }
    /**
     * Label shown beside the total on the Apple Pay sheet, limited to 100 characters and 256 UTF-8 bytes. Defaults to the configured merchant display name; separate from the message description. With `template`, the sheet shows the template's `total_label`, or the merchant display name when the template has none, and sending `total_label` as well returns `422`.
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
     * @return list<AMBPaymentLineItem>|null
     */
    public function getLineItems(): ?array
    {
        return $this->lineItems;
    }
    /**
     * @param list<AMBPaymentLineItem>|null $lineItems
     *
     * @return self
     */
    public function setLineItems(?array $lineItems): self
    {
        $this->initialized['lineItems'] = true;
        $this->lineItems = $lineItems;
        return $this;
    }
    /**
     * Shipping contact details Apple Pay asks the customer to confirm, filled from their Wallet. With `template`, leaving it out uses the template's `shipping_contact_fields`, and an empty list asks for none. Once the payment succeeds, List conversation payments returns them as `shipping_contact`. The payment provider records the name, phone number and address as the payment's shipping details, and the email as its billing email. Stripe records shipping details only when both `name` and `postal_address` are asked for.
     *
     * @return list<string>|null
     */
    public function getShippingContactFields(): ?array
    {
        return $this->shippingContactFields;
    }
    /**
     * Shipping contact details Apple Pay asks the customer to confirm, filled from their Wallet. With `template`, leaving it out uses the template's `shipping_contact_fields`, and an empty list asks for none. Once the payment succeeds, List conversation payments returns them as `shipping_contact`. The payment provider records the name, phone number and address as the payment's shipping details, and the email as its billing email. Stripe records shipping details only when both `name` and `postal_address` are asked for.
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
     * Billing contact details Apple Pay asks the customer to confirm. With `template`, leaving it out uses the template's `billing_contact_fields`, and an empty list asks for none. Accepts only `postal_address` and `name`, the details Apple Pay returns on the billing contact. Once the payment succeeds, List conversation payments returns them as `billing_contact`, and the payment provider records them as the payment's billing details.
     *
     * @return list<string>|null
     */
    public function getBillingContactFields(): ?array
    {
        return $this->billingContactFields;
    }
    /**
     * Billing contact details Apple Pay asks the customer to confirm. With `template`, leaving it out uses the template's `billing_contact_fields`, and an empty list asks for none. Accepts only `postal_address` and `name`, the details Apple Pay returns on the billing contact. Once the payment succeeds, List conversation payments returns them as `billing_contact`, and the payment provider records them as the payment's billing details.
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
     * Shipping options the customer chooses from on the Apple Pay sheet. The first is the default. With options, `amount` and `line_items` cover the order before shipping, the customer pays the line items plus the chosen option, and `line_items` holds at most 19 lines. The configuration's checkout update URL can replace the options and line items while the customer is on the sheet. Each option's total must stay within 99,999,999 minor units and be chargeable by the connection's provider. Controlled test payments can't offer options.
     * 
     *
     * @return list<AMBPaymentShippingMethod>|null
     */
    public function getShippingMethods(): ?array
    {
        return $this->shippingMethods;
    }
    /**
     * Shipping options the customer chooses from on the Apple Pay sheet. The first is the default. With options, `amount` and `line_items` cover the order before shipping, the customer pays the line items plus the chosen option, and `line_items` holds at most 19 lines. The configuration's checkout update URL can replace the options and line items while the customer is on the sheet. Each option's total must stay within 99,999,999 minor units and be chargeable by the connection's provider. Controlled test payments can't offer options.
     *
     * @param list<AMBPaymentShippingMethod>|null $shippingMethods
     *
     * @return self
     */
    public function setShippingMethods(?array $shippingMethods): self
    {
        $this->initialized['shippingMethods'] = true;
        $this->shippingMethods = $shippingMethods;
        return $this;
    }
    /**
     * HTTPS page Apple opens when the customer's device can't pay with Apple Pay, such as your web checkout. With `template`, leaving it out uses the template's `fallback_url`. If that link doesn't render as an HTTPS URL of at most 2,048 bytes without user information, for example because of the `order_reference`, the request returns `422` naming `apple_pay.fallback_url`; send your own `fallback_url` instead.
     *
     * @return string|null
     */
    public function getFallbackUrl(): ?string
    {
        return $this->fallbackUrl;
    }
    /**
     * HTTPS page Apple opens when the customer's device can't pay with Apple Pay, such as your web checkout. With `template`, leaving it out uses the template's `fallback_url`. If that link doesn't render as an HTTPS URL of at most 2,048 bytes without user information, for example because of the `order_reference`, the request returns `422` naming `apple_pay.fallback_url`; send your own `fallback_url` instead.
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
    /**
     * The Apple Pay message template whose bubbles, image and total label the request sends, and whose contact fields and fallback link it takes for the ones it leaves out. The template must be a published Apple Pay message. Bird renders it when it accepts the request, so a template change after Bird queues the message does not alter it. Omit it to send Bird's bubble, titled with `description` or, without one, the total label.
     * 
     *
     * @return AMBPaymentCreateTemplate|null
     */
    public function getTemplate(): ?AMBPaymentCreateTemplate
    {
        return $this->template;
    }
    /**
     * The Apple Pay message template whose bubbles, image and total label the request sends, and whose contact fields and fallback link it takes for the ones it leaves out. The template must be a published Apple Pay message. Bird renders it when it accepts the request, so a template change after Bird queues the message does not alter it. Omit it to send Bird's bubble, titled with `description` or, without one, the total label.
     *
     * @param AMBPaymentCreateTemplate|AMBPaymentTemplate|array|null $template
     *
     * @return self
     */
    public function setTemplate($template): self
    {
        $this->initialized['template'] = true;
        $this->template = \MessageBird\Core\ModelWrapper::normalize($template, AMBPaymentCreateTemplate::class);
        return $this;
    }
}
