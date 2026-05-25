<?php

declare(strict_types=1);

namespace Maduser\Argon\Whoops\Config;

/**
 * @psalm-api
 */
final class WhoopsParameter
{
    public const string ENABLED = 'whoops.enabled';
    public const string PAGE_TITLE = 'whoops.pageTitle';

    /**
     * @psalm-suppress UnusedConstructor
     */
    private function __construct()
    {
    }
}
