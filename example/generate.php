<?php

declare(strict_types=1);

use kuaukutsu\poc\totp\Config;
use kuaukutsu\poc\totp\Generator;
use ParagonIE\ConstantTime\Base32;

require dirname(__DIR__) . '/vendor/autoload.php';

$generator = new Generator(
    new Config(30, 6)
);

echo $generator->generateUri(
    'Application',
    'test@test.test',
    Base32::decode('k6427cyf2j7aftuzlxftj7s64osb4haf'),
), PHP_EOL;
