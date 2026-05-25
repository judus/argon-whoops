<?php

declare(strict_types=1);

namespace Tests\Unit\Config;

use InvalidArgumentException;
use Maduser\Argon\Container\ArgonContainer;
use Maduser\Argon\Whoops\Config\WhoopsConfig;
use Maduser\Argon\Whoops\Config\WhoopsParameter;
use Maduser\Argon\Whoops\Factory\WhoopsConfigFactory;
use PHPUnit\Framework\TestCase;

final class WhoopsConfigFactoryTest extends TestCase
{
    public function testDefaultsToDisabled(): void
    {
        $config = (new WhoopsConfigFactory())->create(new ArgonContainer());

        self::assertFalse($config->enabled);
        self::assertSame(WhoopsConfig::DEFAULT_PAGE_TITLE, $config->pageTitle);
    }

    public function testEnablesByDefaultForLocalDebugApplication(): void
    {
        $container = new ArgonContainer();
        $parameters = $container->getParameters();
        $parameters->set('app.env', 'local');
        $parameters->set('app.debug', true);

        $config = (new WhoopsConfigFactory())->create($container);

        self::assertTrue($config->enabled);
    }

    public function testExplicitEnabledParameterOverridesEnvironmentDefault(): void
    {
        $container = new ArgonContainer();
        $parameters = $container->getParameters();
        $parameters->set('app.env', 'production');
        $parameters->set('app.debug', false);
        $parameters->set(WhoopsParameter::ENABLED, true);
        $parameters->set(WhoopsParameter::PAGE_TITLE, 'Debug');

        $config = (new WhoopsConfigFactory())->create($container);

        self::assertTrue($config->enabled);
        self::assertSame('Debug', $config->pageTitle);
    }

    public function testRejectsNonBooleanEnabledParameter(): void
    {
        $container = new ArgonContainer();
        $container->getParameters()->set(WhoopsParameter::ENABLED, 'true');

        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage('Parameter "whoops.enabled" must be a boolean.');

        (new WhoopsConfigFactory())->create($container);
    }

    public function testRejectsNonStringPageTitle(): void
    {
        $container = new ArgonContainer();
        $container->getParameters()->set(WhoopsParameter::PAGE_TITLE, true);

        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage('Parameter "whoops.pageTitle" must be a string.');

        (new WhoopsConfigFactory())->create($container);
    }
}
