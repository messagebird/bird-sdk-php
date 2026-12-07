<?php

namespace MessageBird\Wire\Model;

/**
 * The message an Apple Pay request sends: the payment bubble and its image, the reply bubble that replaces it once the customer finishes the Apple Pay sheet, and the label beside the total on the sheet. Only a template holds it. An Apple Pay request renders the template and sends it. A message send does not accept it. Amounts, the currency, line items and shipping options come from the payment request, never from the template. The template can set the contact details Apple Pay asks for and the fallback link, for a request that leaves them out. These belong to the template: every language, and every read of a language, uses the default language's. A language keeps the values it was saved with, so making it the default makes those the template's. Bird fills the variables `amount`, `currency_code` and `order_reference` from the payment request. `amount` is the request's `amount` with its currency's minor-unit digits, such as `120.00`. It leaves out shipping options and later checkout updates, so the total the Apple Pay sheet asks the customer to pay can differ from it. Show it only as `{{ amount }}` or `{{ amount | money: currency_code }}`. Bird rejects a template that uses it any other way. Use `currency_code` and `order_reference` as text, or `currency_code` as the currency of `money`.
 */
class AMBTemplateVersionLanguageApplePay extends AMBApplePayMessage
{
}
