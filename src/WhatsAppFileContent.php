<?php

declare(strict_types=1);

namespace MessageBird;

/**
 * The bytes of a stored WhatsApp file. $contentType and $filename are what the
 * server declared for it.
 */
final class WhatsAppFileContent
{
    public function __construct(
        public readonly string $data,
        public readonly string $contentType,
        public readonly ?string $filename,
    ) {
    }
}
