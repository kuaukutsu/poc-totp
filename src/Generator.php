<?php

declare(strict_types=1);

namespace kuaukutsu\poc\totp;

use Override;
use TypeError;
use ParagonIE\ConstantTime\Base32;

/**
 * @api
 */
final readonly class Generator implements TotpGenerator
{
    /**
     * @psalm-suppress MissingThrowsDocblock
     */
    public function __construct(private Config $config = new Config()) {}

    #[Override]
    public function now(string $secretRaw): string
    {
        return $this->at($secretRaw, time());
    }

    #[Override]
    public function at(string $secretRaw, int $timestamp): string
    {
        return $this->hotp(
            $secretRaw,
            $this->config->timeCounter($timestamp),
        );
    }

    #[Override]
    public function verify(
        string $code,
        string $secretRaw,
        int $timestamp,
        int $window = 1,
    ): bool {
        $counter = $this->config->timeCounter($timestamp);

        for ($i = -$window; $i <= $window; ++$i) {
            $candidate = $this->hotp($secretRaw, $counter + $i);
            if (hash_equals($candidate, $code)) {
                return true;
            }
        }

        return false;
    }

    /**
     * @param non-empty-string $label
     * @param non-empty-string $issuer
     * @param non-empty-string $secretRaw
     * @return non-empty-string
     * @throws TypeError
     */
    public function generateUri(string $label, string $issuer, string $secretRaw): string
    {
        $labelEnc = rawurlencode($label);
        $issuerEnc = rawurlencode($issuer);

        $params = [
            'secret' => Base32::encode($secretRaw),
            'issuer' => $issuerEnc,
            'algorithm' => $this->config->algorithm->name,
            'digits' => $this->config->digits,
            'period' => $this->config->period,
        ];

        return 'otpauth://totp/' . $labelEnc . '?' . http_build_query($params, '', '&', PHP_QUERY_RFC3986);
    }

    /**
     * @param non-empty-string $secretRaw
     * @return non-empty-string
     * @infection-ignore-all
     */
    private function hotp(string $secretRaw, int $counter): string
    {
        $binCounter = pack('N*', 0) . pack('N*', $counter);

        $hash = hash_hmac(
            $this->config->algorithm->value,
            $binCounter,
            $secretRaw,
            true,
        );

        $offset = ord($hash[strlen($hash) - 1]) & 0x0F;

        /** @var non-empty-array<int> $part */
        $part = unpack('N', substr($hash, $offset, 4));
        $value = $part[1] & 0x7FFFFFFF;

        $mod = 10 ** $this->config->digits;
        $code = (string) ($value % $mod);

        return str_pad($code, $this->config->digits, '0', STR_PAD_LEFT);
    }
}
