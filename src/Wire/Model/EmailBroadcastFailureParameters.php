<?php

namespace MessageBird\Wire\Model;

/**
 * Why a broadcast stopped because its template inputs could not be prepared or rendered. It names fields and contacts and never includes input or contact values.
 */
class EmailBroadcastFailureParameters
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
     * What a broadcast input diagnostic found.
     * 
     * - `parameter_json_invalid`: the request body or an input map is not valid JSON.
     * - `parameter_map_invalid`: `template.parameters`, `template.parameter_overrides`, `template.parameter_bindings` or `template.parameter_binding_overrides` is not a JSON object of input names.
     * - `parameter_name_invalid`: an input name is not a bare name outside the `bird` namespace.
     * - `parameter_value_unsupported`: an input value is an object or a list. Values must be a string, number, boolean or null.
     * - `parameter_liquid_unsupported`: an input value the email uses contains Liquid, such as `{{` or `{%`. Values are sent as written, so the broadcast can't send. To fill it from contact fields, move it to `template.parameter_bindings` or `template.parameter_binding_overrides` instead, or put the Liquid in the template.
     * - `parameter_binding_invalid`: a value in `template.parameter_bindings` or `template.parameter_binding_overrides` can't be used. For example, it isn't text, leaves a `{{` open, uses a tag such as `{% if %}`, or reads something outside `bird.contact`. During validation, it can also mean the template uses the input as something other than plain output at the problem's `site`, such as in `{% if %}`, a loop, an assignment or with a property. In a preview or test, it can also mean the value couldn't be filled for the chosen contact.
     * - `parameter_source_conflict`: an input has both a fixed value and a contact-field value for the same language.
     * - `parameter_duplicate_key`: an input name, or two spellings of one language tag, appears twice.
     * - `parameter_bytes_exceeded`: an input map is larger than 16384 UTF-8 bytes.
     * - `parameter_names_exceeded`: the fixed values, the contact-field values and every language's entries together hold more than 128 distinct names.
     * - `parameter_depth_exceeded`: an input value is nested too deeply.
     * - `parameter_language_invalid`: a `template.parameter_overrides` or `template.parameter_binding_overrides` key is not a valid BCP-47 language tag.
     * - `parameter_required`: the template or envelope uses an input that has no value.
     * - `sensitive_input_unsupported`: the template uses an input it marks sensitive, which a broadcast cannot supply.
     * - `render_profile_unsupported`: the template uses a Liquid operation that rendering with broadcast inputs does not support.
     * - `rendered_envelope_invalid`: the rendered subject, sender name, reply-to addresses or a header is not valid for an email, for example because it contains a line break.
     * - `contact_property_unknown`: the template or a contact-field value reads a contact property this workspace has not defined. When only a contact-field value reads it, `pointer` names that value's input.
     * - `template_unavailable`: the broadcast has no template, or its template no longer exists or has no published version.
     * - `language_unavailable`: the published version has no content in the selected language.
     * - `sender_unavailable`: the broadcast cannot send from its `from` address or IP pool.
     * - `brand_unavailable`: the saved Brand is archived or unavailable for selection. Preview with an available Brand override before sending a test.
     * - `audience_unavailable`: the broadcast's audience cannot be used for this send.
     * - `recipient_render_failed`: content could not be rendered for a recipient while the broadcast was sending.
     * - `render_budget_exceeded`: rendering went over a limit, named by `budget` with its `limit`.
     * - `transport_missing`: the saved content of a prepared broadcast is unavailable. Contact Bird support.
     * - `transport_invalid`: the saved content of a prepared broadcast no longer matches what was prepared. Contact Bird support.
     * - `seed_example_value_missing`: automatic seeding has no example contact, and the template requires the contact field at `pointer`, which has no fallback value. Choose an example contact or give the field a fallback value. Seed copies are not sent until then.
     * - `seeding_not_configured`: automatic seeding is on, but the workspace's automatic seeding settings are not saved or are turned off. Save them before sending, or no seed copies are sent.
     * - `seed_tests_exhausted`: automatic seeding is on, but the organization has no seed tests left this period, so no seed copies are sent.
     * 
     *
     * @var string|null
     */
    protected $code;
    /**
     * Where a broadcast input diagnostic was found.
     * 
     * - `request`: in the inputs this request supplied, before the template was checked.
     * - `validation`: while checking the inputs against the current published template, as validate, preview and send do.
     * - `execution`: while the broadcast was being prepared or sent. This phase appears on `failure_parameters`.
     * 
     *
     * @var string|null
     */
    protected $phase;
    /**
     * A JSON pointer to the broadcast field the failure is about, such as `/template/parameters/first_name` or `/template`.
     *
     * @var string|null
     */
    protected $pointer;
    /**
     * @var string|null
     */
    protected $observedVersionId;
    /**
     * Up to 20 of the problems found. A recipient problem names its contact in `contact_id`.
     *
     * @var list<EmailBroadcastParameterProblem>|null
     */
    protected $problems;
    /**
     * How many recipients failed to render, including those not listed in `problems`. It can be `0` when the broadcast failed while it was being prepared, before any recipient was rendered.
     *
     * @var int|null
     */
    protected $failureCount;
    /**
     * What a broadcast input diagnostic found.
     * 
     * - `parameter_json_invalid`: the request body or an input map is not valid JSON.
     * - `parameter_map_invalid`: `template.parameters`, `template.parameter_overrides`, `template.parameter_bindings` or `template.parameter_binding_overrides` is not a JSON object of input names.
     * - `parameter_name_invalid`: an input name is not a bare name outside the `bird` namespace.
     * - `parameter_value_unsupported`: an input value is an object or a list. Values must be a string, number, boolean or null.
     * - `parameter_liquid_unsupported`: an input value the email uses contains Liquid, such as `{{` or `{%`. Values are sent as written, so the broadcast can't send. To fill it from contact fields, move it to `template.parameter_bindings` or `template.parameter_binding_overrides` instead, or put the Liquid in the template.
     * - `parameter_binding_invalid`: a value in `template.parameter_bindings` or `template.parameter_binding_overrides` can't be used. For example, it isn't text, leaves a `{{` open, uses a tag such as `{% if %}`, or reads something outside `bird.contact`. During validation, it can also mean the template uses the input as something other than plain output at the problem's `site`, such as in `{% if %}`, a loop, an assignment or with a property. In a preview or test, it can also mean the value couldn't be filled for the chosen contact.
     * - `parameter_source_conflict`: an input has both a fixed value and a contact-field value for the same language.
     * - `parameter_duplicate_key`: an input name, or two spellings of one language tag, appears twice.
     * - `parameter_bytes_exceeded`: an input map is larger than 16384 UTF-8 bytes.
     * - `parameter_names_exceeded`: the fixed values, the contact-field values and every language's entries together hold more than 128 distinct names.
     * - `parameter_depth_exceeded`: an input value is nested too deeply.
     * - `parameter_language_invalid`: a `template.parameter_overrides` or `template.parameter_binding_overrides` key is not a valid BCP-47 language tag.
     * - `parameter_required`: the template or envelope uses an input that has no value.
     * - `sensitive_input_unsupported`: the template uses an input it marks sensitive, which a broadcast cannot supply.
     * - `render_profile_unsupported`: the template uses a Liquid operation that rendering with broadcast inputs does not support.
     * - `rendered_envelope_invalid`: the rendered subject, sender name, reply-to addresses or a header is not valid for an email, for example because it contains a line break.
     * - `contact_property_unknown`: the template or a contact-field value reads a contact property this workspace has not defined. When only a contact-field value reads it, `pointer` names that value's input.
     * - `template_unavailable`: the broadcast has no template, or its template no longer exists or has no published version.
     * - `language_unavailable`: the published version has no content in the selected language.
     * - `sender_unavailable`: the broadcast cannot send from its `from` address or IP pool.
     * - `brand_unavailable`: the saved Brand is archived or unavailable for selection. Preview with an available Brand override before sending a test.
     * - `audience_unavailable`: the broadcast's audience cannot be used for this send.
     * - `recipient_render_failed`: content could not be rendered for a recipient while the broadcast was sending.
     * - `render_budget_exceeded`: rendering went over a limit, named by `budget` with its `limit`.
     * - `transport_missing`: the saved content of a prepared broadcast is unavailable. Contact Bird support.
     * - `transport_invalid`: the saved content of a prepared broadcast no longer matches what was prepared. Contact Bird support.
     * - `seed_example_value_missing`: automatic seeding has no example contact, and the template requires the contact field at `pointer`, which has no fallback value. Choose an example contact or give the field a fallback value. Seed copies are not sent until then.
     * - `seeding_not_configured`: automatic seeding is on, but the workspace's automatic seeding settings are not saved or are turned off. Save them before sending, or no seed copies are sent.
     * - `seed_tests_exhausted`: automatic seeding is on, but the organization has no seed tests left this period, so no seed copies are sent.
     * 
     *
     * @return string|null
     */
    public function getCode(): ?string
    {
        return $this->code;
    }
    /**
    * What a broadcast input diagnostic found.
    
    - `parameter_json_invalid`: the request body or an input map is not valid JSON.
    - `parameter_map_invalid`: `template.parameters`, `template.parameter_overrides`, `template.parameter_bindings` or `template.parameter_binding_overrides` is not a JSON object of input names.
    - `parameter_name_invalid`: an input name is not a bare name outside the `bird` namespace.
    - `parameter_value_unsupported`: an input value is an object or a list. Values must be a string, number, boolean or null.
    - `parameter_liquid_unsupported`: an input value the email uses contains Liquid, such as `{{` or `{%`. Values are sent as written, so the broadcast can't send. To fill it from contact fields, move it to `template.parameter_bindings` or `template.parameter_binding_overrides` instead, or put the Liquid in the template.
    - `parameter_binding_invalid`: a value in `template.parameter_bindings` or `template.parameter_binding_overrides` can't be used. For example, it isn't text, leaves a `{{` open, uses a tag such as `{% if %}`, or reads something outside `bird.contact`. During validation, it can also mean the template uses the input as something other than plain output at the problem's `site`, such as in `{% if %}`, a loop, an assignment or with a property. In a preview or test, it can also mean the value couldn't be filled for the chosen contact.
    - `parameter_source_conflict`: an input has both a fixed value and a contact-field value for the same language.
    - `parameter_duplicate_key`: an input name, or two spellings of one language tag, appears twice.
    - `parameter_bytes_exceeded`: an input map is larger than 16384 UTF-8 bytes.
    - `parameter_names_exceeded`: the fixed values, the contact-field values and every language's entries together hold more than 128 distinct names.
    - `parameter_depth_exceeded`: an input value is nested too deeply.
    - `parameter_language_invalid`: a `template.parameter_overrides` or `template.parameter_binding_overrides` key is not a valid BCP-47 language tag.
    - `parameter_required`: the template or envelope uses an input that has no value.
    - `sensitive_input_unsupported`: the template uses an input it marks sensitive, which a broadcast cannot supply.
    - `render_profile_unsupported`: the template uses a Liquid operation that rendering with broadcast inputs does not support.
    - `rendered_envelope_invalid`: the rendered subject, sender name, reply-to addresses or a header is not valid for an email, for example because it contains a line break.
    - `contact_property_unknown`: the template or a contact-field value reads a contact property this workspace has not defined. When only a contact-field value reads it, `pointer` names that value's input.
    - `template_unavailable`: the broadcast has no template, or its template no longer exists or has no published version.
    - `language_unavailable`: the published version has no content in the selected language.
    - `sender_unavailable`: the broadcast cannot send from its `from` address or IP pool.
    - `brand_unavailable`: the saved Brand is archived or unavailable for selection. Preview with an available Brand override before sending a test.
    - `audience_unavailable`: the broadcast's audience cannot be used for this send.
    - `recipient_render_failed`: content could not be rendered for a recipient while the broadcast was sending.
    - `render_budget_exceeded`: rendering went over a limit, named by `budget` with its `limit`.
    - `transport_missing`: the saved content of a prepared broadcast is unavailable. Contact Bird support.
    - `transport_invalid`: the saved content of a prepared broadcast no longer matches what was prepared. Contact Bird support.
    - `seed_example_value_missing`: automatic seeding has no example contact, and the template requires the contact field at `pointer`, which has no fallback value. Choose an example contact or give the field a fallback value. Seed copies are not sent until then.
    - `seeding_not_configured`: automatic seeding is on, but the workspace's automatic seeding settings are not saved or are turned off. Save them before sending, or no seed copies are sent.
    - `seed_tests_exhausted`: automatic seeding is on, but the organization has no seed tests left this period, so no seed copies are sent.
    
    *
    * @param string|null $code
    *
    * @return self
    */
    public function setCode(?string $code): self
    {
        $this->initialized['code'] = true;
        $this->code = $code;
        return $this;
    }
    /**
     * Where a broadcast input diagnostic was found.
     * 
     * - `request`: in the inputs this request supplied, before the template was checked.
     * - `validation`: while checking the inputs against the current published template, as validate, preview and send do.
     * - `execution`: while the broadcast was being prepared or sent. This phase appears on `failure_parameters`.
     * 
     *
     * @return string|null
     */
    public function getPhase(): ?string
    {
        return $this->phase;
    }
    /**
    * Where a broadcast input diagnostic was found.
    
    - `request`: in the inputs this request supplied, before the template was checked.
    - `validation`: while checking the inputs against the current published template, as validate, preview and send do.
    - `execution`: while the broadcast was being prepared or sent. This phase appears on `failure_parameters`.
    
    *
    * @param string|null $phase
    *
    * @return self
    */
    public function setPhase(?string $phase): self
    {
        $this->initialized['phase'] = true;
        $this->phase = $phase;
        return $this;
    }
    /**
     * A JSON pointer to the broadcast field the failure is about, such as `/template/parameters/first_name` or `/template`.
     *
     * @return string|null
     */
    public function getPointer(): ?string
    {
        return $this->pointer;
    }
    /**
     * A JSON pointer to the broadcast field the failure is about, such as `/template/parameters/first_name` or `/template`.
     *
     * @param string|null $pointer
     *
     * @return self
     */
    public function setPointer(?string $pointer): self
    {
        $this->initialized['pointer'] = true;
        $this->pointer = $pointer;
        return $this;
    }
    /**
     * @return string|null
     */
    public function getObservedVersionId(): ?string
    {
        return $this->observedVersionId;
    }
    /**
     * @param string|null $observedVersionId
     *
     * @return self
     */
    public function setObservedVersionId(?string $observedVersionId): self
    {
        $this->initialized['observedVersionId'] = true;
        $this->observedVersionId = $observedVersionId;
        return $this;
    }
    /**
     * Up to 20 of the problems found. A recipient problem names its contact in `contact_id`.
     *
     * @return list<EmailBroadcastParameterProblem>|null
     */
    public function getProblems(): ?array
    {
        return $this->problems;
    }
    /**
     * Up to 20 of the problems found. A recipient problem names its contact in `contact_id`.
     *
     * @param list<EmailBroadcastParameterProblem>|null $problems
     *
     * @return self
     */
    public function setProblems(?array $problems): self
    {
        $this->initialized['problems'] = true;
        $this->problems = $problems;
        return $this;
    }
    /**
     * How many recipients failed to render, including those not listed in `problems`. It can be `0` when the broadcast failed while it was being prepared, before any recipient was rendered.
     *
     * @return int|null
     */
    public function getFailureCount(): ?int
    {
        return $this->failureCount;
    }
    /**
     * How many recipients failed to render, including those not listed in `problems`. It can be `0` when the broadcast failed while it was being prepared, before any recipient was rendered.
     *
     * @param int|null $failureCount
     *
     * @return self
     */
    public function setFailureCount(?int $failureCount): self
    {
        $this->initialized['failureCount'] = true;
        $this->failureCount = $failureCount;
        return $this;
    }
}
