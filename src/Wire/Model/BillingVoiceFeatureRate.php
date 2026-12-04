<?php

namespace MessageBird\Wire\Model;

/**
 * What your organization pays for one call feature. The feature is charged separately from the rate of the call itself and from the other features.
 */
class BillingVoiceFeatureRate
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
     * A call feature that is charged separately from the call rate:
     * - `call_handling`: Bird's per-minute fee for carrying a call. A call pays it once, however many legs it has.
     * - `recording`: Recording a call's audio.
     * - `transcription`: Turning a recording into text.
     * - `text_to_speech`: Speech prepared for a call. The full length of the prepared audio is charged, including audio reused from an earlier prompt and audio the caller hangs up on before it has played.
     *
     * @var string|null
     */
    protected $item;
    /**
     * The time a rate is quoted for:
     * - `minute`: The rate is the price of one minute.
     *
     * @var string|null
     */
    protected $unit;
    /**
     * How the feature's duration is rounded before it is priced, as `{first}/{subsequent}` whole seconds. For example, `1/1` charges by the second and `60/60` charges whole minutes. To price a duration, round it up by the increment, multiply the seconds by `rate` and divide by 60. `null` when the price carries no increment.
     * 
     *
     * @var string|null
     */
    protected $increment;
    /**
     * The price of one unit on a rate card, net of tax, in `currency_code`. Every amount is a decimal string. Where the rate is made of our own fee and a third-party fee we pass on, the two are stated as well, under the names they have in `cost` on a message; a fee that does not apply is left out.
     * 
     *
     * @var BillingRate|null
     */
    protected $rate;
    /**
     * A call feature that is charged separately from the call rate:
     * - `call_handling`: Bird's per-minute fee for carrying a call. A call pays it once, however many legs it has.
     * - `recording`: Recording a call's audio.
     * - `transcription`: Turning a recording into text.
     * - `text_to_speech`: Speech prepared for a call. The full length of the prepared audio is charged, including audio reused from an earlier prompt and audio the caller hangs up on before it has played.
     *
     * @return string|null
     */
    public function getItem(): ?string
    {
        return $this->item;
    }
    /**
    * A call feature that is charged separately from the call rate:
    - `call_handling`: Bird's per-minute fee for carrying a call. A call pays it once, however many legs it has.
    - `recording`: Recording a call's audio.
    - `transcription`: Turning a recording into text.
    - `text_to_speech`: Speech prepared for a call. The full length of the prepared audio is charged, including audio reused from an earlier prompt and audio the caller hangs up on before it has played.
    *
    * @param string|null $item
    *
    * @return self
    */
    public function setItem(?string $item): self
    {
        $this->initialized['item'] = true;
        $this->item = $item;
        return $this;
    }
    /**
     * The time a rate is quoted for:
     * - `minute`: The rate is the price of one minute.
     *
     * @return string|null
     */
    public function getUnit(): ?string
    {
        return $this->unit;
    }
    /**
    * The time a rate is quoted for:
    - `minute`: The rate is the price of one minute.
    *
    * @param string|null $unit
    *
    * @return self
    */
    public function setUnit(?string $unit): self
    {
        $this->initialized['unit'] = true;
        $this->unit = $unit;
        return $this;
    }
    /**
     * How the feature's duration is rounded before it is priced, as `{first}/{subsequent}` whole seconds. For example, `1/1` charges by the second and `60/60` charges whole minutes. To price a duration, round it up by the increment, multiply the seconds by `rate` and divide by 60. `null` when the price carries no increment.
     * 
     *
     * @return string|null
     */
    public function getIncrement(): ?string
    {
        return $this->increment;
    }
    /**
     * How the feature's duration is rounded before it is priced, as `{first}/{subsequent}` whole seconds. For example, `1/1` charges by the second and `60/60` charges whole minutes. To price a duration, round it up by the increment, multiply the seconds by `rate` and divide by 60. `null` when the price carries no increment.
     *
     * @param string|null $increment
     *
     * @return self
     */
    public function setIncrement(?string $increment): self
    {
        $this->initialized['increment'] = true;
        $this->increment = $increment;
        return $this;
    }
    /**
     * The price of one unit on a rate card, net of tax, in `currency_code`. Every amount is a decimal string. Where the rate is made of our own fee and a third-party fee we pass on, the two are stated as well, under the names they have in `cost` on a message; a fee that does not apply is left out.
     * 
     *
     * @return BillingRate|null
     */
    public function getRate(): ?BillingRate
    {
        return $this->rate;
    }
    /**
     * The price of one unit on a rate card, net of tax, in `currency_code`. Every amount is a decimal string. Where the rate is made of our own fee and a third-party fee we pass on, the two are stated as well, under the names they have in `cost` on a message; a fee that does not apply is left out.
     *
     * @param BillingRate|null $rate
     *
     * @return self
     */
    public function setRate(?BillingRate $rate): self
    {
        $this->initialized['rate'] = true;
        $this->rate = $rate;
        return $this;
    }
}
