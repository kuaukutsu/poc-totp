<?php

declare(strict_types=1);

namespace kuaukutsu\poc\totp\tests;

use InvalidArgumentException;
use PHPUnit\Framework\TestCase;
use kuaukutsu\poc\totp\Config;

final class ConfigTest extends TestCase
{
    public function testTimeCounter(): void
    {
        $config = new Config();

        self::assertGreaterThan(1, $config->timeCounter(time()));
    }

    public function testDigitInvalidate(): void
    {
        $this->expectException(InvalidArgumentException::class);
        new Config(digits: 10);
    }
}
