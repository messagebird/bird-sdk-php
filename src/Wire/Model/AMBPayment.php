<?php

namespace MessageBird\Wire\Model;

class AMBPayment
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
     * @var string|null
     */
    protected $id;
    /**
     * @var string|null
     */
    protected $conversationId;
    /**
     * @var string|null
     */
    protected $businessAccountId;
    /**
     * @var string|null
     */
    protected $connectionId;
    /**
     * @var string|null
     */
    protected $provider;
    /**
     * Isolates provider test data from live merchant payments.
     *
     * @var string|null
     */
    protected $environment;
    /**
     * True when the local test simulator produced this lifecycle. A simulated success is not provider or device verification.
     *
     * @var bool|null
     */
    protected $simulated;
    /**
     * @var string|null
     */
    protected $method;
    /**
     * Human-readable payment description shown in the Messages bubble, limited to 256 UTF-8 bytes. Optional for compatibility with existing requests.
     *
     * @var string|null
     */
    protected $description;
    /**
     * @var string|null
     */
    protected $orderReference;
    /**
     * Requested amount in exact decimal units of the payment currency, before any shipping option. It is a whole number of minor units, at most 99,999,999 minor units. Extra trailing zeroes are allowed. The customer pays `total_amount`.
     * 
     *
     * @var string|null
     */
    protected $amount;
    /**
     * What the customer pays: the checkout's line items plus the chosen shipping option. Until a payment succeeds, including one that fails, expires or is cancelled, it is the line items plus the option the customer last picked, or the first. Equals `amount` when the request offered no shipping options and no checkout update changed it. Can be absent from a replayed response or event, and then the customer pays `amount`.
     * 
     *
     * @var string|null
     */
    protected $totalAmount;
    /**
     * @var string|null
     */
    protected $currencyCode;
    /**
     * The shipping contact details the payment asked for, from the request or its template. Omitted when none.
     *
     * @var list<string>|null
     */
    protected $shippingContactFields;
    /**
     * The billing contact details the payment asked for, from the request or its template. Omitted when none.
     *
     * @var list<string>|null
     */
    protected $billingContactFields;
    /**
     * The checkout the Apple Pay sheet shows. Version 0 is the request's line items and shipping options. Each sheet change Bird saves adds one, whether an answer from the checkout update URL or the customer's pick of a shipping option.
     *
     * @var AMBPaymentCheckout|null
     */
    protected $checkout;
    /**
     * The page Apple opens for devices without Apple Pay, the request's or its template's rendered link. Omitted when none.
     *
     * @var string|null
     */
    protected $fallbackUrl;
    /**
     * The shipping option the customer paid with. Null until the payment succeeds or when the request offered none, and left out of the `amb.payment.updated` event then.
     *
     * @var AMBPaymentShippingMethod|null
     */
    protected $shippingMethod;
    /**
     * The shipping contact the customer confirmed. Returned only by List conversation payments once the payment succeeds. Null in create responses, when the payment asked for none, or when Apple returned none of the requested details. Never in the `amb.payment.updated` event.
     *
     * @var AMBPaymentShippingContact|null
     */
    protected $shippingContact;
    /**
     * The billing contact the customer confirmed. Returned only by List conversation payments once the payment succeeds. Null in create responses, when the payment asked for none, or when Apple returned none of the requested details. Never in the `amb.payment.updated` event.
     *
     * @var AMBPaymentBillingContact|null
     */
    protected $billingContact;
    /**
     * Payment request status:
     * 
     * - `pending`: Awaiting a payment attempt. A retryable decline returns the
     *   request to this status so the customer can try again before it expires.
     * - `processing`: A payment attempt is in progress or its provider outcome is
     *   unresolved. Wait for reconciliation before requesting another payment.
     * - `succeeded`: The provider confirmed payment of `total_amount` in the
     *   payment currency. Terminal.
     * - `failed`: The request stopped because of a non-retryable payment or
     *   dispatch failure. See `last_error` for the reason. Terminal.
     * - `expired`: The request expired while awaiting a payment attempt. Terminal.
     * - `cancelled`: The provider cancelled the payment, or the payment connection
     *   was disconnected before payment could proceed. Terminal.
     * 
     *
     * @var string|null
     */
    protected $status;
    /**
     * @var string|null
     */
    protected $messageId;
    /**
     * @var \DateTime|null
     */
    protected $expiresAt;
    /**
     * @var AMBPaymentLastError|null
     */
    protected $lastError;
    /**
     * @var \DateTime|null
     */
    protected $verifiedAt;
    /**
     * Provider merchant account reference recorded for this payment. Omitted when unavailable.
     *
     * @var string|null
     */
    protected $providerAccountReference;
    /**
     * Read-only diagnostic reference for the connected provider transaction.
     *
     * @var string|null
     */
    protected $providerReference;
    /**
     * @var \DateTime|null
     */
    protected $createdAt;
    /**
     * @var \DateTime|null
     */
    protected $updatedAt;
    /**
     * @var int|null
     */
    protected $version;
    /**
     * @return string|null
     */
    public function getId(): ?string
    {
        return $this->id;
    }
    /**
     * @param string|null $id
     *
     * @return self
     */
    public function setId(?string $id): self
    {
        $this->initialized['id'] = true;
        $this->id = $id;
        return $this;
    }
    /**
     * @return string|null
     */
    public function getConversationId(): ?string
    {
        return $this->conversationId;
    }
    /**
     * @param string|null $conversationId
     *
     * @return self
     */
    public function setConversationId(?string $conversationId): self
    {
        $this->initialized['conversationId'] = true;
        $this->conversationId = $conversationId;
        return $this;
    }
    /**
     * @return string|null
     */
    public function getBusinessAccountId(): ?string
    {
        return $this->businessAccountId;
    }
    /**
     * @param string|null $businessAccountId
     *
     * @return self
     */
    public function setBusinessAccountId(?string $businessAccountId): self
    {
        $this->initialized['businessAccountId'] = true;
        $this->businessAccountId = $businessAccountId;
        return $this;
    }
    /**
     * @return string|null
     */
    public function getConnectionId(): ?string
    {
        return $this->connectionId;
    }
    /**
     * @param string|null $connectionId
     *
     * @return self
     */
    public function setConnectionId(?string $connectionId): self
    {
        $this->initialized['connectionId'] = true;
        $this->connectionId = $connectionId;
        return $this;
    }
    /**
     * @return string|null
     */
    public function getProvider(): ?string
    {
        return $this->provider;
    }
    /**
     * @param string|null $provider
     *
     * @return self
     */
    public function setProvider(?string $provider): self
    {
        $this->initialized['provider'] = true;
        $this->provider = $provider;
        return $this;
    }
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
     * True when the local test simulator produced this lifecycle. A simulated success is not provider or device verification.
     *
     * @return bool|null
     */
    public function getSimulated(): ?bool
    {
        return $this->simulated;
    }
    /**
     * True when the local test simulator produced this lifecycle. A simulated success is not provider or device verification.
     *
     * @param bool|null $simulated
     *
     * @return self
     */
    public function setSimulated(?bool $simulated): self
    {
        $this->initialized['simulated'] = true;
        $this->simulated = $simulated;
        return $this;
    }
    /**
     * @return string|null
     */
    public function getMethod(): ?string
    {
        return $this->method;
    }
    /**
     * @param string|null $method
     *
     * @return self
     */
    public function setMethod(?string $method): self
    {
        $this->initialized['method'] = true;
        $this->method = $method;
        return $this;
    }
    /**
     * Human-readable payment description shown in the Messages bubble, limited to 256 UTF-8 bytes. Optional for compatibility with existing requests.
     *
     * @return string|null
     */
    public function getDescription(): ?string
    {
        return $this->description;
    }
    /**
     * Human-readable payment description shown in the Messages bubble, limited to 256 UTF-8 bytes. Optional for compatibility with existing requests.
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
     * @return string|null
     */
    public function getOrderReference(): ?string
    {
        return $this->orderReference;
    }
    /**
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
     * Requested amount in exact decimal units of the payment currency, before any shipping option. It is a whole number of minor units, at most 99,999,999 minor units. Extra trailing zeroes are allowed. The customer pays `total_amount`.
     * 
     *
     * @return string|null
     */
    public function getAmount(): ?string
    {
        return $this->amount;
    }
    /**
     * Requested amount in exact decimal units of the payment currency, before any shipping option. It is a whole number of minor units, at most 99,999,999 minor units. Extra trailing zeroes are allowed. The customer pays `total_amount`.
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
     * What the customer pays: the checkout's line items plus the chosen shipping option. Until a payment succeeds, including one that fails, expires or is cancelled, it is the line items plus the option the customer last picked, or the first. Equals `amount` when the request offered no shipping options and no checkout update changed it. Can be absent from a replayed response or event, and then the customer pays `amount`.
     * 
     *
     * @return string|null
     */
    public function getTotalAmount(): ?string
    {
        return $this->totalAmount;
    }
    /**
     * What the customer pays: the checkout's line items plus the chosen shipping option. Until a payment succeeds, including one that fails, expires or is cancelled, it is the line items plus the option the customer last picked, or the first. Equals `amount` when the request offered no shipping options and no checkout update changed it. Can be absent from a replayed response or event, and then the customer pays `amount`.
     *
     * @param string|null $totalAmount
     *
     * @return self
     */
    public function setTotalAmount(?string $totalAmount): self
    {
        $this->initialized['totalAmount'] = true;
        $this->totalAmount = $totalAmount;
        return $this;
    }
    /**
     * @return string|null
     */
    public function getCurrencyCode(): ?string
    {
        return $this->currencyCode;
    }
    /**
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
     * The shipping contact details the payment asked for, from the request or its template. Omitted when none.
     *
     * @return list<string>|null
     */
    public function getShippingContactFields(): ?array
    {
        return $this->shippingContactFields;
    }
    /**
     * The shipping contact details the payment asked for, from the request or its template. Omitted when none.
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
     * The billing contact details the payment asked for, from the request or its template. Omitted when none.
     *
     * @return list<string>|null
     */
    public function getBillingContactFields(): ?array
    {
        return $this->billingContactFields;
    }
    /**
     * The billing contact details the payment asked for, from the request or its template. Omitted when none.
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
     * The checkout the Apple Pay sheet shows. Version 0 is the request's line items and shipping options. Each sheet change Bird saves adds one, whether an answer from the checkout update URL or the customer's pick of a shipping option.
     *
     * @return AMBPaymentCheckout|null
     */
    public function getCheckout(): ?AMBPaymentCheckout
    {
        return $this->checkout;
    }
    /**
     * The checkout the Apple Pay sheet shows. Version 0 is the request's line items and shipping options. Each sheet change Bird saves adds one, whether an answer from the checkout update URL or the customer's pick of a shipping option.
     *
     * @param AMBPaymentCheckout|null $checkout
     *
     * @return self
     */
    public function setCheckout(?AMBPaymentCheckout $checkout): self
    {
        $this->initialized['checkout'] = true;
        $this->checkout = $checkout;
        return $this;
    }
    /**
     * The page Apple opens for devices without Apple Pay, the request's or its template's rendered link. Omitted when none.
     *
     * @return string|null
     */
    public function getFallbackUrl(): ?string
    {
        return $this->fallbackUrl;
    }
    /**
     * The page Apple opens for devices without Apple Pay, the request's or its template's rendered link. Omitted when none.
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
     * The shipping option the customer paid with. Null until the payment succeeds or when the request offered none, and left out of the `amb.payment.updated` event then.
     *
     * @return AMBPaymentShippingMethod|null
     */
    public function getShippingMethod(): ?AMBPaymentShippingMethod
    {
        return $this->shippingMethod;
    }
    /**
     * The shipping option the customer paid with. Null until the payment succeeds or when the request offered none, and left out of the `amb.payment.updated` event then.
     *
     * @param AMBPaymentShippingMethod|null $shippingMethod
     *
     * @return self
     */
    public function setShippingMethod(?AMBPaymentShippingMethod $shippingMethod): self
    {
        $this->initialized['shippingMethod'] = true;
        $this->shippingMethod = $shippingMethod;
        return $this;
    }
    /**
     * The shipping contact the customer confirmed. Returned only by List conversation payments once the payment succeeds. Null in create responses, when the payment asked for none, or when Apple returned none of the requested details. Never in the `amb.payment.updated` event.
     *
     * @return AMBPaymentShippingContact|null
     */
    public function getShippingContact(): ?AMBPaymentShippingContact
    {
        return $this->shippingContact;
    }
    /**
     * The shipping contact the customer confirmed. Returned only by List conversation payments once the payment succeeds. Null in create responses, when the payment asked for none, or when Apple returned none of the requested details. Never in the `amb.payment.updated` event.
     *
     * @param AMBPaymentShippingContact|null $shippingContact
     *
     * @return self
     */
    public function setShippingContact(?AMBPaymentShippingContact $shippingContact): self
    {
        $this->initialized['shippingContact'] = true;
        $this->shippingContact = $shippingContact;
        return $this;
    }
    /**
     * The billing contact the customer confirmed. Returned only by List conversation payments once the payment succeeds. Null in create responses, when the payment asked for none, or when Apple returned none of the requested details. Never in the `amb.payment.updated` event.
     *
     * @return AMBPaymentBillingContact|null
     */
    public function getBillingContact(): ?AMBPaymentBillingContact
    {
        return $this->billingContact;
    }
    /**
     * The billing contact the customer confirmed. Returned only by List conversation payments once the payment succeeds. Null in create responses, when the payment asked for none, or when Apple returned none of the requested details. Never in the `amb.payment.updated` event.
     *
     * @param AMBPaymentBillingContact|null $billingContact
     *
     * @return self
     */
    public function setBillingContact(?AMBPaymentBillingContact $billingContact): self
    {
        $this->initialized['billingContact'] = true;
        $this->billingContact = $billingContact;
        return $this;
    }
    /**
     * Payment request status:
     * 
     * - `pending`: Awaiting a payment attempt. A retryable decline returns the
     *   request to this status so the customer can try again before it expires.
     * - `processing`: A payment attempt is in progress or its provider outcome is
     *   unresolved. Wait for reconciliation before requesting another payment.
     * - `succeeded`: The provider confirmed payment of `total_amount` in the
     *   payment currency. Terminal.
     * - `failed`: The request stopped because of a non-retryable payment or
     *   dispatch failure. See `last_error` for the reason. Terminal.
     * - `expired`: The request expired while awaiting a payment attempt. Terminal.
     * - `cancelled`: The provider cancelled the payment, or the payment connection
     *   was disconnected before payment could proceed. Terminal.
     * 
     *
     * @return string|null
     */
    public function getStatus(): ?string
    {
        return $this->status;
    }
    /**
    * Payment request status:
    
    - `pending`: Awaiting a payment attempt. A retryable decline returns the
     request to this status so the customer can try again before it expires.
    - `processing`: A payment attempt is in progress or its provider outcome is
     unresolved. Wait for reconciliation before requesting another payment.
    - `succeeded`: The provider confirmed payment of `total_amount` in the
     payment currency. Terminal.
    - `failed`: The request stopped because of a non-retryable payment or
     dispatch failure. See `last_error` for the reason. Terminal.
    - `expired`: The request expired while awaiting a payment attempt. Terminal.
    - `cancelled`: The provider cancelled the payment, or the payment connection
     was disconnected before payment could proceed. Terminal.
    
    *
    * @param string|null $status
    *
    * @return self
    */
    public function setStatus(?string $status): self
    {
        $this->initialized['status'] = true;
        $this->status = $status;
        return $this;
    }
    /**
     * @return string|null
     */
    public function getMessageId(): ?string
    {
        return $this->messageId;
    }
    /**
     * @param string|null $messageId
     *
     * @return self
     */
    public function setMessageId(?string $messageId): self
    {
        $this->initialized['messageId'] = true;
        $this->messageId = $messageId;
        return $this;
    }
    /**
     * @return \DateTime|null
     */
    public function getExpiresAt(): ?\DateTime
    {
        return $this->expiresAt;
    }
    /**
     * @param \DateTime|null $expiresAt
     *
     * @return self
     */
    public function setExpiresAt(?\DateTime $expiresAt): self
    {
        $this->initialized['expiresAt'] = true;
        $this->expiresAt = $expiresAt;
        return $this;
    }
    /**
     * @return AMBPaymentLastError|null
     */
    public function getLastError(): ?AMBPaymentLastError
    {
        return $this->lastError;
    }
    /**
     * @param AMBPaymentLastError|null $lastError
     *
     * @return self
     */
    public function setLastError(?AMBPaymentLastError $lastError): self
    {
        $this->initialized['lastError'] = true;
        $this->lastError = $lastError;
        return $this;
    }
    /**
     * @return \DateTime|null
     */
    public function getVerifiedAt(): ?\DateTime
    {
        return $this->verifiedAt;
    }
    /**
     * @param \DateTime|null $verifiedAt
     *
     * @return self
     */
    public function setVerifiedAt(?\DateTime $verifiedAt): self
    {
        $this->initialized['verifiedAt'] = true;
        $this->verifiedAt = $verifiedAt;
        return $this;
    }
    /**
     * Provider merchant account reference recorded for this payment. Omitted when unavailable.
     *
     * @return string|null
     */
    public function getProviderAccountReference(): ?string
    {
        return $this->providerAccountReference;
    }
    /**
     * Provider merchant account reference recorded for this payment. Omitted when unavailable.
     *
     * @param string|null $providerAccountReference
     *
     * @return self
     */
    public function setProviderAccountReference(?string $providerAccountReference): self
    {
        $this->initialized['providerAccountReference'] = true;
        $this->providerAccountReference = $providerAccountReference;
        return $this;
    }
    /**
     * Read-only diagnostic reference for the connected provider transaction.
     *
     * @return string|null
     */
    public function getProviderReference(): ?string
    {
        return $this->providerReference;
    }
    /**
     * Read-only diagnostic reference for the connected provider transaction.
     *
     * @param string|null $providerReference
     *
     * @return self
     */
    public function setProviderReference(?string $providerReference): self
    {
        $this->initialized['providerReference'] = true;
        $this->providerReference = $providerReference;
        return $this;
    }
    /**
     * @return \DateTime|null
     */
    public function getCreatedAt(): ?\DateTime
    {
        return $this->createdAt;
    }
    /**
     * @param \DateTime|null $createdAt
     *
     * @return self
     */
    public function setCreatedAt(?\DateTime $createdAt): self
    {
        $this->initialized['createdAt'] = true;
        $this->createdAt = $createdAt;
        return $this;
    }
    /**
     * @return \DateTime|null
     */
    public function getUpdatedAt(): ?\DateTime
    {
        return $this->updatedAt;
    }
    /**
     * @param \DateTime|null $updatedAt
     *
     * @return self
     */
    public function setUpdatedAt(?\DateTime $updatedAt): self
    {
        $this->initialized['updatedAt'] = true;
        $this->updatedAt = $updatedAt;
        return $this;
    }
    /**
     * @return int|null
     */
    public function getVersion(): ?int
    {
        return $this->version;
    }
    /**
     * @param int|null $version
     *
     * @return self
     */
    public function setVersion(?int $version): self
    {
        $this->initialized['version'] = true;
        $this->version = $version;
        return $this;
    }
}
