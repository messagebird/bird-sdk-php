<?php

namespace MessageBird\Wire\Model;

class WhatsAppNumberCreate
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
     * The number you hold with us to connect to WhatsApp, as its id in GET /v1/numbers (`nda_` prefix). This is not the WhatsApp number's own `wan_` id that update and delete take. It must be a number of your own, not one you share with other workspaces: WhatsApp takes exclusive ownership of it. It must also be able to receive a text or a call, because WhatsApp verifies ownership by sending a code over one of them.
     * 
     *
     * @var string|null
     */
    protected $numberId;
    /**
     * Your workspace's own label for the number while we prepare it, used until you finish connecting it. Leave it out and the number's own phone number stands in. Finishing embedded signup replaces it with the label given there, and renaming the number afterwards sets the one that lasts. This has no bearing on what WhatsApp displays to people the number messages.
     * 
     *
     * @var string|null
     */
    protected $name;
    /**
     * A country where WhatsApp can store a business phone number's message content at rest, as its two-letter ISO 3166 code.
     * 
     *
     * @var string|null
     */
    protected $dataLocalizationRegion;
    /**
     * The number you hold with us to connect to WhatsApp, as its id in GET /v1/numbers (`nda_` prefix). This is not the WhatsApp number's own `wan_` id that update and delete take. It must be a number of your own, not one you share with other workspaces: WhatsApp takes exclusive ownership of it. It must also be able to receive a text or a call, because WhatsApp verifies ownership by sending a code over one of them.
     * 
     *
     * @return string|null
     */
    public function getNumberId(): ?string
    {
        return $this->numberId;
    }
    /**
     * The number you hold with us to connect to WhatsApp, as its id in GET /v1/numbers (`nda_` prefix). This is not the WhatsApp number's own `wan_` id that update and delete take. It must be a number of your own, not one you share with other workspaces: WhatsApp takes exclusive ownership of it. It must also be able to receive a text or a call, because WhatsApp verifies ownership by sending a code over one of them.
     *
     * @param string|null $numberId
     *
     * @return self
     */
    public function setNumberId(?string $numberId): self
    {
        $this->initialized['numberId'] = true;
        $this->numberId = $numberId;
        return $this;
    }
    /**
     * Your workspace's own label for the number while we prepare it, used until you finish connecting it. Leave it out and the number's own phone number stands in. Finishing embedded signup replaces it with the label given there, and renaming the number afterwards sets the one that lasts. This has no bearing on what WhatsApp displays to people the number messages.
     * 
     *
     * @return string|null
     */
    public function getName(): ?string
    {
        return $this->name;
    }
    /**
     * Your workspace's own label for the number while we prepare it, used until you finish connecting it. Leave it out and the number's own phone number stands in. Finishing embedded signup replaces it with the label given there, and renaming the number afterwards sets the one that lasts. This has no bearing on what WhatsApp displays to people the number messages.
     *
     * @param string|null $name
     *
     * @return self
     */
    public function setName(?string $name): self
    {
        $this->initialized['name'] = true;
        $this->name = $name;
        return $this;
    }
    /**
     * A country where WhatsApp can store a business phone number's message content at rest, as its two-letter ISO 3166 code.
     * 
     *
     * @return string|null
     */
    public function getDataLocalizationRegion(): ?string
    {
        return $this->dataLocalizationRegion;
    }
    /**
     * A country where WhatsApp can store a business phone number's message content at rest, as its two-letter ISO 3166 code.
     *
     * @param string|null $dataLocalizationRegion
     *
     * @return self
     */
    public function setDataLocalizationRegion(?string $dataLocalizationRegion): self
    {
        $this->initialized['dataLocalizationRegion'] = true;
        $this->dataLocalizationRegion = $dataLocalizationRegion;
        return $this;
    }
}
