<?php

namespace MessageBird\Wire\Model;

/**
 * The template a broadcast sends, the exact version of it the broadcast is fixed to, and which of that version's languages goes out.
 * 
 * `parameters`, `parameter_overrides`, `parameter_bindings` and `parameter_binding_overrides` are returned on customer detail and mutation responses when the caller has email_management read permission, and omitted without that permission and from list responses. They are also omitted from staff-only responses. Broadcasts created before parameters existed return `parameters` as an empty object. `parameter_bindings` is returned as an empty object when it has no saved entries. `parameter_overrides` and `parameter_binding_overrides` are also omitted for a broadcast that has never sent them; an empty object means language rules apply with no overrides in that map.
 */
class EmailBroadcastTemplate extends \ArrayObject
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
     * The BCP-47 language tag selected for the whole audience, such as `en` or `pt-BR`. `null` means no language is selected, so the broadcast uses the published version's default language, unless the template has `language_source_required` set. Send `template.language` in an update to change or clear the selection.
     * 
     *
     * @var string|null
     */
    protected $language;
    /**
     * The template version this broadcast is fixed to. It is chosen when the broadcast is prepared for sending, so publishing a new version while the broadcast is going out cannot change what the rest of the recipients get. Null until the broadcast is prepared.
     * 
     *
     * @var string|null
     */
    protected $versionId;
    /**
     * Complete template input map. Each value is a string, number, boolean or null and is used exactly as given, so text containing braces or code-like syntax is never evaluated. A value the template uses that opens Liquid (`{{`, or `{%` not followed by a digit) stops the broadcast from sending. Objects and lists are not accepted. For contact data, use bird.contact.first_name in the template, or set the input in `parameter_bindings` to fill it for each recipient. Names must be bare input names outside the bird namespace. Omission retains the map unless the template ID changes, which clears it; an empty object clears it, and null is invalid. The compact map is limited to 16384 UTF-8 bytes and 128 names, counted together with `parameter_overrides`, `parameter_bindings` and `parameter_binding_overrides`. Individual email parameters keep their own format.
     *
     * @var array<string, mixed>|null
     */
    protected $parameters;
    /**
     * Complete map of per-language parameter values, keyed by a BCP-47 language tag of at most 35 characters such as `es` or `pt-BR`. Each language holds only the names whose value differs for that language. A name absent from both override maps uses its value from `parameters` or `parameter_bindings`, including later changes. A supplied value applies even when it is `""`, `0`, `false`, or `null`. Supplying the same name in both this map and `parameter_binding_overrides` for one language returns `E04126`. To restore the base value, remove the name from both. Sending either override map, even as `{}`, applies language rules to the broadcast. Supply the inputs the default language's content, sender name, reply-to, or headers use in `parameters` or `parameter_bindings`. An input used only in the selected language may come from that language's entry. Without either override map, the selected language determines the required inputs. Values for the default language, or for a language the broadcast does not send, are kept but not used. Omission retains the map unless the template ID changes, which clears it; an empty object removes every override, null is invalid and a language with no names is removed. Tags are stored in canonical BCP-47 form, so two spellings of one tag are refused. The compact map is limited to 16384 UTF-8 bytes, and `parameters`, `parameter_bindings` and every language of both override maps together are limited to 128 distinct names.
     * 
     *
     * @var array<string, array<string, mixed>>|null
     */
    protected $parameterOverrides;
    /**
     * Template inputs to fill for each recipient from their contact fields, keyed by input name. Each
     * value is text that inserts contact fields, such as
     * `{{ bird.contact.first_name }} {{ bird.contact.last_name }}`. You can use filters such as
     * `default` or `upcase`. Tags such as `{% if %}` and reads outside `bird.contact` are rejected.
     * 
     * When a contact field has no value, its fallback value is used. Without a fallback, the field
     * renders empty, as it does in the template. If the whole result is empty or only spaces, the input
     * is sent empty.
     * 
     * Each input takes either a fixed value in `parameters` or a contact-field value here. Send the complete map
     * each time. If you leave it out, the saved map stays until you change the template, which clears
     * it. Send `{}` to clear it. `null` is rejected. The map can be up to 16384 bytes as compact JSON,
     * and each value up to 2000 characters.
     * 
     *
     * @var array<string, string>|null
     */
    protected $parameterBindings;
    /**
     * Contact-field expressions for specific languages. Key each language by a BCP-47 tag of up to
     * 35 characters, such as `es` or `pt-BR`. Within each language, key each expression by the
     * input name. A language override replaces the base value for the same name. To use the base
     * value, leave the input out of both override maps for that language.
     * An entry for the template's default language, or for a language the broadcast does
     * not send, is kept but not used. A language with no names is removed. Within one language, each input takes either a fixed value in
     * `parameter_overrides` or a contact-field value here.
     * 
     * Sending this map, even as `{}`, turns on language rules for the broadcast. Send the complete map
     * each time. If you leave it out, the saved map stays until you change the template, which clears
     * it. Send `{}` to remove every language. `null` is rejected. Use one spelling per tag. Tags are
     * stored in canonical BCP-47 form, so two spellings of the same tag are rejected. The map can be up
     * to 16384 bytes as compact JSON. `parameters`, `parameter_bindings`, and both override maps
     * share a limit of 128 distinct input names, counting a name once across languages.
     * 
     *
     * @var array<string, array<string, string>>|null
     */
    protected $parameterBindingOverrides;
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
     * The BCP-47 language tag selected for the whole audience, such as `en` or `pt-BR`. `null` means no language is selected, so the broadcast uses the published version's default language, unless the template has `language_source_required` set. Send `template.language` in an update to change or clear the selection.
     * 
     *
     * @return string|null
     */
    public function getLanguage(): ?string
    {
        return $this->language;
    }
    /**
     * The BCP-47 language tag selected for the whole audience, such as `en` or `pt-BR`. `null` means no language is selected, so the broadcast uses the published version's default language, unless the template has `language_source_required` set. Send `template.language` in an update to change or clear the selection.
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
     * The template version this broadcast is fixed to. It is chosen when the broadcast is prepared for sending, so publishing a new version while the broadcast is going out cannot change what the rest of the recipients get. Null until the broadcast is prepared.
     * 
     *
     * @return string|null
     */
    public function getVersionId(): ?string
    {
        return $this->versionId;
    }
    /**
     * The template version this broadcast is fixed to. It is chosen when the broadcast is prepared for sending, so publishing a new version while the broadcast is going out cannot change what the rest of the recipients get. Null until the broadcast is prepared.
     *
     * @param string|null $versionId
     *
     * @return self
     */
    public function setVersionId(?string $versionId): self
    {
        $this->initialized['versionId'] = true;
        $this->versionId = $versionId;
        return $this;
    }
    /**
     * Complete template input map. Each value is a string, number, boolean or null and is used exactly as given, so text containing braces or code-like syntax is never evaluated. A value the template uses that opens Liquid (`{{`, or `{%` not followed by a digit) stops the broadcast from sending. Objects and lists are not accepted. For contact data, use bird.contact.first_name in the template, or set the input in `parameter_bindings` to fill it for each recipient. Names must be bare input names outside the bird namespace. Omission retains the map unless the template ID changes, which clears it; an empty object clears it, and null is invalid. The compact map is limited to 16384 UTF-8 bytes and 128 names, counted together with `parameter_overrides`, `parameter_bindings` and `parameter_binding_overrides`. Individual email parameters keep their own format.
     *
     * @return array<string, mixed>|null
     */
    public function getParameters(): ?iterable
    {
        return $this->parameters;
    }
    /**
     * Complete template input map. Each value is a string, number, boolean or null and is used exactly as given, so text containing braces or code-like syntax is never evaluated. A value the template uses that opens Liquid (`{{`, or `{%` not followed by a digit) stops the broadcast from sending. Objects and lists are not accepted. For contact data, use bird.contact.first_name in the template, or set the input in `parameter_bindings` to fill it for each recipient. Names must be bare input names outside the bird namespace. Omission retains the map unless the template ID changes, which clears it; an empty object clears it, and null is invalid. The compact map is limited to 16384 UTF-8 bytes and 128 names, counted together with `parameter_overrides`, `parameter_bindings` and `parameter_binding_overrides`. Individual email parameters keep their own format.
     *
     * @param array<string, mixed>|null $parameters
     *
     * @return self
     */
    public function setParameters(?iterable $parameters): self
    {
        $this->initialized['parameters'] = true;
        $this->parameters = $parameters;
        return $this;
    }
    /**
     * Complete map of per-language parameter values, keyed by a BCP-47 language tag of at most 35 characters such as `es` or `pt-BR`. Each language holds only the names whose value differs for that language. A name absent from both override maps uses its value from `parameters` or `parameter_bindings`, including later changes. A supplied value applies even when it is `""`, `0`, `false`, or `null`. Supplying the same name in both this map and `parameter_binding_overrides` for one language returns `E04126`. To restore the base value, remove the name from both. Sending either override map, even as `{}`, applies language rules to the broadcast. Supply the inputs the default language's content, sender name, reply-to, or headers use in `parameters` or `parameter_bindings`. An input used only in the selected language may come from that language's entry. Without either override map, the selected language determines the required inputs. Values for the default language, or for a language the broadcast does not send, are kept but not used. Omission retains the map unless the template ID changes, which clears it; an empty object removes every override, null is invalid and a language with no names is removed. Tags are stored in canonical BCP-47 form, so two spellings of one tag are refused. The compact map is limited to 16384 UTF-8 bytes, and `parameters`, `parameter_bindings` and every language of both override maps together are limited to 128 distinct names.
     * 
     *
     * @return array<string, array<string, mixed>>|null
     */
    public function getParameterOverrides(): ?iterable
    {
        return $this->parameterOverrides;
    }
    /**
     * Complete map of per-language parameter values, keyed by a BCP-47 language tag of at most 35 characters such as `es` or `pt-BR`. Each language holds only the names whose value differs for that language. A name absent from both override maps uses its value from `parameters` or `parameter_bindings`, including later changes. A supplied value applies even when it is `""`, `0`, `false`, or `null`. Supplying the same name in both this map and `parameter_binding_overrides` for one language returns `E04126`. To restore the base value, remove the name from both. Sending either override map, even as `{}`, applies language rules to the broadcast. Supply the inputs the default language's content, sender name, reply-to, or headers use in `parameters` or `parameter_bindings`. An input used only in the selected language may come from that language's entry. Without either override map, the selected language determines the required inputs. Values for the default language, or for a language the broadcast does not send, are kept but not used. Omission retains the map unless the template ID changes, which clears it; an empty object removes every override, null is invalid and a language with no names is removed. Tags are stored in canonical BCP-47 form, so two spellings of one tag are refused. The compact map is limited to 16384 UTF-8 bytes, and `parameters`, `parameter_bindings` and every language of both override maps together are limited to 128 distinct names.
     *
     * @param array<string, array<string, mixed>>|null $parameterOverrides
     *
     * @return self
     */
    public function setParameterOverrides(?iterable $parameterOverrides): self
    {
        $this->initialized['parameterOverrides'] = true;
        $this->parameterOverrides = $parameterOverrides;
        return $this;
    }
    /**
     * Template inputs to fill for each recipient from their contact fields, keyed by input name. Each
     * value is text that inserts contact fields, such as
     * `{{ bird.contact.first_name }} {{ bird.contact.last_name }}`. You can use filters such as
     * `default` or `upcase`. Tags such as `{% if %}` and reads outside `bird.contact` are rejected.
     * 
     * When a contact field has no value, its fallback value is used. Without a fallback, the field
     * renders empty, as it does in the template. If the whole result is empty or only spaces, the input
     * is sent empty.
     * 
     * Each input takes either a fixed value in `parameters` or a contact-field value here. Send the complete map
     * each time. If you leave it out, the saved map stays until you change the template, which clears
     * it. Send `{}` to clear it. `null` is rejected. The map can be up to 16384 bytes as compact JSON,
     * and each value up to 2000 characters.
     * 
     *
     * @return array<string, string>|null
     */
    public function getParameterBindings(): ?iterable
    {
        return $this->parameterBindings;
    }
    /**
    * Template inputs to fill for each recipient from their contact fields, keyed by input name. Each
    value is text that inserts contact fields, such as
    `{{ bird.contact.first_name }} {{ bird.contact.last_name }}`. You can use filters such as
    `default` or `upcase`. Tags such as `{% if %}` and reads outside `bird.contact` are rejected.
    
    When a contact field has no value, its fallback value is used. Without a fallback, the field
    renders empty, as it does in the template. If the whole result is empty or only spaces, the input
    is sent empty.
    
    Each input takes either a fixed value in `parameters` or a contact-field value here. Send the complete map
    each time. If you leave it out, the saved map stays until you change the template, which clears
    it. Send `{}` to clear it. `null` is rejected. The map can be up to 16384 bytes as compact JSON,
    and each value up to 2000 characters.
    
    *
    * @param array<string, string>|null $parameterBindings
    *
    * @return self
    */
    public function setParameterBindings(?iterable $parameterBindings): self
    {
        $this->initialized['parameterBindings'] = true;
        $this->parameterBindings = $parameterBindings;
        return $this;
    }
    /**
     * Contact-field expressions for specific languages. Key each language by a BCP-47 tag of up to
     * 35 characters, such as `es` or `pt-BR`. Within each language, key each expression by the
     * input name. A language override replaces the base value for the same name. To use the base
     * value, leave the input out of both override maps for that language.
     * An entry for the template's default language, or for a language the broadcast does
     * not send, is kept but not used. A language with no names is removed. Within one language, each input takes either a fixed value in
     * `parameter_overrides` or a contact-field value here.
     * 
     * Sending this map, even as `{}`, turns on language rules for the broadcast. Send the complete map
     * each time. If you leave it out, the saved map stays until you change the template, which clears
     * it. Send `{}` to remove every language. `null` is rejected. Use one spelling per tag. Tags are
     * stored in canonical BCP-47 form, so two spellings of the same tag are rejected. The map can be up
     * to 16384 bytes as compact JSON. `parameters`, `parameter_bindings`, and both override maps
     * share a limit of 128 distinct input names, counting a name once across languages.
     * 
     *
     * @return array<string, array<string, string>>|null
     */
    public function getParameterBindingOverrides(): ?iterable
    {
        return $this->parameterBindingOverrides;
    }
    /**
    * Contact-field expressions for specific languages. Key each language by a BCP-47 tag of up to
    35 characters, such as `es` or `pt-BR`. Within each language, key each expression by the
    input name. A language override replaces the base value for the same name. To use the base
    value, leave the input out of both override maps for that language.
    An entry for the template's default language, or for a language the broadcast does
    not send, is kept but not used. A language with no names is removed. Within one language, each input takes either a fixed value in
    `parameter_overrides` or a contact-field value here.
    
    Sending this map, even as `{}`, turns on language rules for the broadcast. Send the complete map
    each time. If you leave it out, the saved map stays until you change the template, which clears
    it. Send `{}` to remove every language. `null` is rejected. Use one spelling per tag. Tags are
    stored in canonical BCP-47 form, so two spellings of the same tag are rejected. The map can be up
    to 16384 bytes as compact JSON. `parameters`, `parameter_bindings`, and both override maps
    share a limit of 128 distinct input names, counting a name once across languages.
    
    *
    * @param array<string, array<string, string>>|null $parameterBindingOverrides
    *
    * @return self
    */
    public function setParameterBindingOverrides(?iterable $parameterBindingOverrides): self
    {
        $this->initialized['parameterBindingOverrides'] = true;
        $this->parameterBindingOverrides = $parameterBindingOverrides;
        return $this;
    }
}
