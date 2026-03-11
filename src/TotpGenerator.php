<?php

declare(strict_types=1);

namespace kuaukutsu\poc\totp;

use InvalidArgumentException;

interface TotpGenerator
{
    /**
     * @param non-empty-string $secretRaw бинарный секрет
     * @return non-empty-string
     */
    public function now(string $secretRaw): string;

    /**
     * @param non-empty-string $secretRaw бинарный секрет
     * @param positive-int $timestamp
     * @return non-empty-string
     */
    public function at(string $secretRaw, int $timestamp): string;

    /**
     * @param non-empty-string $code
     * @param non-empty-string $secretRaw бинарный секрет
     * @param positive-int $timestamp
     * @param positive-int $window second
     */
    public function verify(
        string $code,
        string $secretRaw,
        int $timestamp,
        int $window = 1,
    ): bool;
}
