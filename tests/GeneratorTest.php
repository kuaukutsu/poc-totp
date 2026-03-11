<?php

declare(strict_types=1);

namespace kuaukutsu\poc\totp\tests;

use ParagonIE\ConstantTime\Base32;
use Random\RandomException;
use PHPUnit\Framework\TestCase;
use kuaukutsu\poc\totp\Config;
use kuaukutsu\poc\totp\Generator;
use kuaukutsu\poc\totp\HashAlgorithm;

final class GeneratorTest extends TestCase
{
    public function testAt(): void
    {
        /** @var non-empty-string $secret */
        $secret = Base32::decode('k6427cyf2j7aftuzlxftj7s64osb4haf');
        $timestamp = 1773235758;

        $code = (new Generator())->at($secret, $timestamp);
        self::assertEquals('557577', $code);
    }

    /**
     * @throws RandomException
     */
    public function testVerify(): void
    {
        /** @var non-empty-string $secret */
        $secret = Base32::decode('k6427cyf2j7aftuzlxftj7s64osb4haf');
        $timestamp = 1773235758;

        $generator = new Generator();
        $code = $generator->at($secret, $timestamp);

        self::assertTrue($generator->verify($code, $secret, $timestamp));

        self::assertFalse($generator->verify('123456', $secret, $timestamp));
        self::assertFalse($generator->verify($code, random_bytes(20), $timestamp));
    }

    public function testVerifyWindow(): void
    {
        /** @var non-empty-string $secret */
        $secret = Base32::decode('k6427cyf2j7aftuzlxftj7s64osb4haf');
        $timestamp = 1773235758;

        $period = 30;
        $generator = new Generator(
            new Config($period, 6, HashAlgorithm::SHA1),
        );
        $code = $generator->at($secret, $timestamp);
        $codeWithinRange = $generator->at($secret, $timestamp + $period);
        $codeOutOfRange = $generator->at($secret, $timestamp + $period + $period);

        self::assertTrue($generator->verify($code, $secret, $timestamp, 0));
        self::assertFalse($generator->verify($codeWithinRange, $secret, $timestamp, 0));

        self::assertTrue($generator->verify($code, $secret, $timestamp));
        self::assertTrue($generator->verify($codeWithinRange, $secret, $timestamp));
        self::assertFalse($generator->verify($codeOutOfRange, $secret, $timestamp));
    }

    public function testGenerateUri(): void
    {
        $config = new Config(31, 7, HashAlgorithm::SHA1);

        /** @var non-empty-string $secret */
        $secret = Base32::decode('k6427cyf2j7aftuzlxftj7s64osb4haf');
        $params = [
            'secret' => 'k6427cyf2j7aftuzlxftj7s64osb4haf',
            'issuer' => rawurlencode('test@test.test'),
            'algorithm' => HashAlgorithm::SHA1->name,
            'digits' => '7',
            'period' => '31',
        ];

        $uri = (new Generator($config))->generateUri('TOTP', 'test@test.test', $secret);
        self::assertEquals(
            'otpauth://totp/' . rawurlencode('TOTP') . '?'
            . http_build_query($params, '', '&', PHP_QUERY_RFC3986),
            $uri,
        );
    }
}
