<?php

declare(strict_types=1);

namespace Maduser\Argon\Whoops\Provider;

use Maduser\Argon\Container\AbstractServiceProvider;
use Maduser\Argon\Container\ArgonContainer;
use Maduser\Argon\Container\Exceptions\ContainerException;
use Maduser\Argon\Error\Contracts\ExceptionPolicyInterface;
use Maduser\Argon\Whoops\Config\WhoopsConfig;
use Maduser\Argon\Whoops\Factory\WhoopsConfigFactory;
use Maduser\Argon\Whoops\Factory\WhoopsRunFactory;
use Maduser\Argon\Whoops\WhoopsExceptionPolicy;
use Whoops\Run;

/**
 * @psalm-api
 */
final class WhoopsServiceProvider extends AbstractServiceProvider
{
    /**
     * @throws ContainerException
     */
    #[\Override]
    public function register(ArgonContainer $container): void
    {
        if (!$container->has(WhoopsConfig::class)) {
            $container->set(WhoopsConfig::class)
                ->factory(WhoopsConfigFactory::class, 'create')
                ->shared();
        }

        if (!$container->has(Run::class)) {
            $container->set(Run::class)
                ->factory(WhoopsRunFactory::class, 'create')
                ->shared();
        }

        if (!$container->has(WhoopsExceptionPolicy::class)) {
            $container->set(WhoopsExceptionPolicy::class)
                ->tag(ExceptionPolicyInterface::class);
        }
    }
}
