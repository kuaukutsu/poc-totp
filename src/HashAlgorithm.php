<?php

declare(strict_types=1);

namespace kuaukutsu\poc\totp;

/**
 * @note RFC 6238: SHA1, SHA256, SHA512
 */
enum HashAlgorithm: string
{
    case SHA1   = 'sha1';
    case SHA256 = 'sha256';
    case SHA512 = 'sha512';
}
