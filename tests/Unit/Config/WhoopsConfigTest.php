<?php

declare(strict_types=1);

namespace Tests\Unit\Config;

use InvalidArgumentException;
use Maduser\Argon\Whoops\Config\WhoopsConfig;
use PHPUnit\Framework\TestCase;

final class WhoopsConfigTest extends TestCase
{
    public function testRejectsEmptyPageTitle(): void
    {
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage('page title must not be empty');

        new WhoopsConfig(enabled: true, pageTitle: ' ');
    }
}
