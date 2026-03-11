<?php

declare(strict_types=1);

namespace kuaukutsu\poc\totp;

use InvalidArgumentException;

/**
 * @infection-ignore-all
 */
final readonly class Config
{
    /**
     * @param positive-int $period seconds
     * @param positive-int $digits between 6-8;
     * @param non-negative-int $t0 seconds
     * @throws InvalidArgumentException
     */
    public function __construct(
        public int $period = 30,
        public int $digits = 6,
        public HashAlgorithm $algorithm = HashAlgorithm::SHA1,
        public int $t0 = 0,
    ) {
        if ($this->digits < 6 || $this->digits > 8) {
            throw new InvalidArgumentException('digits must be between 6 and 8');
        }
        if ($this->period <= 0) {
            throw new InvalidArgumentException('period must be positive');
        }
    }

    /**
     * @note RFC 6238: T= | (CurrentTime−T0)/X |
     * @param positive-int $timestamp
     * @return positive-int
     */
    public function timeCounter(int $timestamp): int
    {
        /**
         * @var positive-int
         */
        return intdiv($timestamp - $this->t0, $this->period);
    }
}
