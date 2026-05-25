<?php

declare(strict_types=1);

namespace Tests\Integration;

use Maduser\Argon\Container\ArgonContainer;
use Maduser\Argon\Container\Exceptions\ContainerException;
use Maduser\Argon\Container\Exceptions\NotFoundException;
use Maduser\Argon\Error\Contracts\ExceptionPolicyInterface;
use Maduser\Argon\Whoops\Config\WhoopsConfig;
use Maduser\Argon\Whoops\Provider\WhoopsServiceProvider;
use Maduser\Argon\Whoops\WhoopsExceptionPolicy;
use PHPUnit\Framework\TestCase;
use Psr\Http\Message\ResponseFactoryInterface;
use Psr\Http\Message\StreamFactoryInterface;
use Tests\Support\ResponseFactoryStub;
use Tests\Support\StreamFactoryStub;
use Whoops\Run;

final class WhoopsServiceProviderTest extends TestCase
{
    /**
     * @throws ContainerException
     * @throws NotFoundException
     */
    public function testRegistersWhoopsServicesAndTaggedPolicy(): void
    {
        $container = new ArgonContainer();
        $container->set(ResponseFactoryInterface::class, ResponseFactoryStub::class);
        $container->set(StreamFactoryInterface::class, StreamFactoryStub::class);
        $container->register(WhoopsServiceProvider::class);

        self::assertInstanceOf(WhoopsConfig::class, $container->get(WhoopsConfig::class));
        self::assertInstanceOf(Run::class, $container->get(Run::class));
        self::assertInstanceOf(WhoopsExceptionPolicy::class, $container->get(WhoopsExceptionPolicy::class));
        self::assertSame([WhoopsExceptionPolicy::class], $container->getTaggedIds(ExceptionPolicyInterface::class));
    }
}
