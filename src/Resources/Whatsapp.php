<?php

declare(strict_types=1);

namespace MessageBird\Resources;

use MessageBird\Bird;
use MessageBird\RequestOptions;
use MessageBird\Wire\Model\Tag;
use MessageBird\Wire\Model\WhatsAppContactCardSend;
use MessageBird\Wire\Model\WhatsAppMessage;
use MessageBird\Wire\Model\WhatsAppMessageSendRequest;
use MessageBird\Wire\Model\WhatsAppMessageSendRequestAudio;
use MessageBird\Wire\Model\WhatsAppMessageSendRequestDocument;
use MessageBird\Wire\Model\WhatsAppMessageSendRequestImage;
use MessageBird\Wire\Model\WhatsAppMessageSendRequestInteractive;
use MessageBird\Wire\Model\WhatsAppMessageSendRequestLocation;
use MessageBird\Wire\Model\WhatsAppMessageSendRequestSticker;
use MessageBird\Wire\Model\WhatsAppMessageSendRequestTemplate;
use MessageBird\Wire\Model\WhatsAppMessageSendRequestText;
use MessageBird\Wire\Model\WhatsAppMessageSendRequestVideo;
use MessageBird\Wire\Model\WhatsAppMessageTemplateComponent;

/**
 * The WhatsApp channel. get, list, and listEvents are generated on WhatsappBase;
 * this parent hand-writes the flagship `send`, sugaring the template handle into
 * the nested template object, and adds the nested `$bird->whatsapp->messages`,
 * `$bird->whatsapp->templates`, `$bird->whatsapp->files` and
 * `$bird->whatsapp->reaction`.
 */
final class Whatsapp extends WhatsappBase
{
    public readonly WhatsappStats $stats;
    public readonly WhatsappMessages $messages;

    public readonly WhatsappTemplates $templates;

    public readonly WhatsappGroups $groups;

    public readonly WhatsappReaction $reaction;

    public readonly WhatsappNumbers $numbers;

    public readonly WhatsappBusinessAccounts $businessAccounts;

    public readonly WhatsappKeywordRules $keywordRules;

    public readonly WhatsappSuppressions $suppressions;

    public readonly WhatsappCallingPermissions $callingPermissions;

    public readonly WhatsappAgents $agents;

    public readonly WhatsappConversations $conversations;

    public readonly WhatsappFiles $files;

    public function __construct(Bird $client)
    {
        parent::__construct($client);
        $this->stats = new WhatsappStats($client);
        $this->messages = new WhatsappMessages($client);
        $this->templates = new WhatsappTemplates($client);
        $this->groups = new WhatsappGroups($client);
        $this->reaction = new WhatsappReaction($client);
        $this->numbers = new WhatsappNumbers($client);
        $this->businessAccounts = new WhatsappBusinessAccounts($client);
        $this->keywordRules = new WhatsappKeywordRules($client);
        $this->suppressions = new WhatsappSuppressions($client);
        $this->callingPermissions = new WhatsappCallingPermissions($client);
        $this->agents = new WhatsappAgents($client);
        $this->conversations = new WhatsappConversations($client);
        $this->files = new WhatsappFiles($client);
    }

    /**
     * Send one WhatsApp message and return the created message.
     *
     * A send carries one kind of content: a template or one free-form message
     * type ($interactive gives the recipient options to tap, and $contactCards
     * carries up to five contact cards, where each card's name needs
     * formattedName plus at least one other part and an E.164 phone number adds
     * a chat button). Media content, like a template's media header, takes a
     * `url` or the `file_id` of a file uploaded with
     * $bird->whatsapp->files->create() from the same $from. Free-form content is
     * deliverable only inside an open 24-hour customer service window. Sends
     * require $from except for a Bird-managed template or a WhatsApp group
     * (`wag_…`), where $from must be omitted. Pass
     * $inReplyToMessageId to quote an earlier message from the same
     * conversation. $bidMultiplier scales a marketing language's maximum price
     * for this message only. $parameters fills the template by name instead of
     * $components; a language with parameter bindings takes only $parameters.
     *
     * @param string|null                                 $template   the template's id (`wat_…`) or its stable handle (e.g. `bird_otp`)
     * @param list<WhatsAppMessageTemplateComponent>|null $components fills the template's placeholders
     * @param array<string, mixed>|null                   $parameters the template's inputs by name, instead of $components
     * @param list<WhatsAppContactCardSend>|null          $contactCards
     * @param list<Tag>|null                              $tags
     * @param array<string, mixed>|null                   $metadata
     */
    public function send(
        string $to,
        ?string $template = null,
        ?string $language = null,
        ?array $components = null,
        ?string $from = null,
        ?WhatsAppMessageSendRequestText $text = null,
        ?WhatsAppMessageSendRequestImage $image = null,
        ?WhatsAppMessageSendRequestVideo $video = null,
        ?WhatsAppMessageSendRequestAudio $audio = null,
        ?WhatsAppMessageSendRequestSticker $sticker = null,
        ?WhatsAppMessageSendRequestDocument $document = null,
        ?WhatsAppMessageSendRequestLocation $location = null,
        ?WhatsAppMessageSendRequestInteractive $interactive = null,
        ?array $contactCards = null,
        ?string $inReplyToMessageId = null,
        ?array $tags = null,
        ?array $metadata = null,
        ?RequestOptions $options = null,
        // Last, so a caller passing every earlier argument positionally keeps working.
        ?float $bidMultiplier = null,
        ?array $parameters = null,
    ): WhatsAppMessage {
        $request = (new WhatsAppMessageSendRequest())->setTo($to);
        if ($template !== null || $language !== null || $components !== null || $parameters !== null || $bidMultiplier !== null) {
            $tmpl = new WhatsAppMessageSendRequestTemplate();
            // A wat_-prefixed value is the id; anything else is the slug handle.
            if ($template !== null && str_starts_with($template, 'wat_')) {
                $tmpl->setId($template);
            } elseif ($template !== null) {
                $tmpl->setSlug($template);
            }
            if ($language !== null) {
                $tmpl->setLanguage($language);
            }
            if ($components !== null) {
                $tmpl->setComponents($components);
            }
            if ($parameters !== null) {
                $tmpl->setParameters($parameters);
            }
            if ($bidMultiplier !== null) {
                $tmpl->setBidMultiplier($bidMultiplier);
            }
            $request->setTemplate($tmpl);
        }
        if ($from !== null) {
            $request->setFrom($from);
        }
        if ($text !== null) {
            $request->setText($text);
        }
        if ($image !== null) {
            $request->setImage($image);
        }
        if ($video !== null) {
            $request->setVideo($video);
        }
        if ($audio !== null) {
            $request->setAudio($audio);
        }
        if ($sticker !== null) {
            $request->setSticker($sticker);
        }
        if ($document !== null) {
            $request->setDocument($document);
        }
        if ($location !== null) {
            $request->setLocation($location);
        }
        if ($interactive !== null) {
            $request->setInteractive($interactive);
        }
        if ($contactCards !== null) {
            $request->setContactCards($contactCards);
        }
        if ($inReplyToMessageId !== null) {
            $request->setInReplyToMessageId($inReplyToMessageId);
        }
        if ($tags !== null) {
            $request->setTags($tags);
        }
        if ($metadata !== null) {
            $request->setMetadata($metadata);
        }

        return $this->single('POST', '/v1/whatsapp/messages', WhatsAppMessage::class, $request, null, $options);
    }
}
