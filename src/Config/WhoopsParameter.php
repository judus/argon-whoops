<?php

declare(strict_types=1);

namespace Maduser\Argon\Whoops\Config;

/**
 * @psalm-api
 */
final class WhoopsParameter
{
    public const ENABLED = 'whoops.enabled';
    public const PAGE_TITLE = 'whoops.pageTitle';

    /**
     * @psalm-suppress UnusedConstructor
     */
    private function __construct()
    {
    }
}
