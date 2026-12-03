<?php

declare(strict_types=1);

namespace MessageBird\Resources;

use MessageBird\Core\Multipart;
use MessageBird\RequestOptions;
use MessageBird\WhatsAppFileContent;
use MessageBird\Wire\Model\WhatsAppFile;

/**
 * Files stored for WhatsApp messages. Reached as `$bird->whatsapp->files`.
 * Get is generated; the upload and the byte read are written here because one
 * sends a multipart body and the other returns raw bytes.
 */
final class WhatsappFiles extends WhatsappFilesBase
{
    /**
     * Upload a file of up to 100 MB for the number in $from and get back a
     * `waf_` file to send by id: pass its id as the `file_id` of an image,
     * video, audio, sticker or document send, or of a template's media header,
     * from that same number. One upload serves any number of recipients for 30
     * days, and a send within 24 hours of the expiry is refused.
     *
     * $name defaults to $filename. $mimeType defaults to the type the server
     * detects from the contents; send it for an Office document or for AAC,
     * AMR, M4A or 3GPP media. Each call stores a new file; a retry reuses the
     * call's idempotency key, so it returns the first file instead of
     * uploading again.
     */
    public function create(
        string $from,
        string $contents,
        string $filename,
        ?string $name = null,
        ?string $mimeType = null,
        ?RequestOptions $options = null,
    ): WhatsAppFile {
        // The server's limit; refusing here saves uploading a file it would answer with 413.
        if (\strlen($contents) > 100 * 1024 * 1024) {
            throw new \InvalidArgumentException('WhatsApp file exceeds 104,857,600 bytes');
        }
        // The server streams the file part, so it reads only the fields sent
        // before it: from, name and mime_type go first.
        $fields = ['from' => $from];
        if ($name !== null) {
            $fields['name'] = $name;
        }
        if ($mimeType !== null) {
            $fields['mime_type'] = $mimeType;
        }

        return $this->single('POST', '/v1/whatsapp/files', WhatsAppFile::class, Multipart::fieldsThenFile($fields, 'file', $filename, $contents), null, $options);
    }

    /**
     * Download the bytes of a stored WhatsApp file, with the content type and
     * filename it was stored under. A file past its 30-day expiry throws a 404
     * ApiException.
     */
    public function download(string $fileId, ?RequestOptions $options = null): WhatsAppFileContent
    {
        $response = $this->client->dispatchRaw(
            'GET',
            \sprintf('/v1/whatsapp/files/%s/content', rawurlencode($fileId)),
            $options,
        );
        $contentType = $response->getHeaderLine('Content-Type');

        return new WhatsAppFileContent(
            (string) $response->getBody(),
            $contentType === '' ? 'application/octet-stream' : $contentType,
            self::dispositionFilename($response->getHeaderLine('Content-Disposition')),
        );
    }
}
