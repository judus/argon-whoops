<?php

declare(strict_types=1);

namespace Maduser\Argon\Whoops\Factory;

use InvalidArgumentException;
use Maduser\Argon\Container\ArgonContainer;
use Maduser\Argon\Whoops\Config\WhoopsConfig;
use Maduser\Argon\Whoops\Config\WhoopsParameter;

/**
 * @psalm-api
 */
final class WhoopsConfigFactory
{
    public function create(ArgonContainer $container): WhoopsConfig
    {
        $parameters = $container->getParameters();

        return new WhoopsConfig(
            enabled: $this->enabled(
                $parameters->get(WhoopsParameter::ENABLED),
                $parameters->get('app.env'),
                $parameters->get('app.debug')
            ),
            pageTitle: $this->stringParameter(
                $parameters->get(WhoopsParameter::PAGE_TITLE, WhoopsConfig::DEFAULT_PAGE_TITLE),
                WhoopsParameter::PAGE_TITLE
            ),
        );
    }

    private function enabled(mixed $configured, mixed $appEnv, mixed $appDebug): bool
    {
        if ($configured === null) {
            return $appEnv === 'local' && $appDebug === true;
        }

        if (!is_bool($configured)) {
            throw new InvalidArgumentException(sprintf(
                'Parameter "%s" must be a boolean.',
                WhoopsParameter::ENABLED
            ));
        }

        return $configured;
    }

    private function stringParameter(mixed $value, string $name): string
    {
        if (!is_string($value)) {
            throw new InvalidArgumentException(sprintf('Parameter "%s" must be a string.', $name));
        }

        return $value;
    }
}
