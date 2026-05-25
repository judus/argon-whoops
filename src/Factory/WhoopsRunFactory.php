<?php

declare(strict_types=1);

namespace Maduser\Argon\Whoops\Factory;

use Maduser\Argon\Whoops\Config\WhoopsConfig;
use Whoops\Handler\PrettyPageHandler;
use Whoops\Run;

/**
 * @psalm-api
 */
final class WhoopsRunFactory
{
    public function create(WhoopsConfig $config): Run
    {
        $handler = new PrettyPageHandler();
        $handler->setPageTitle($config->pageTitle);
        $handler->handleUnconditionally(true);

        $whoops = new Run();
        $whoops->allowQuit(false);
        $whoops->writeToOutput(false);
        $whoops->pushHandler($handler);

        return $whoops;
    }
}
