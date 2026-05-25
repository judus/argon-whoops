<?php

declare(strict_types=1);

namespace Maduser\Argon\Whoops\Config;

use InvalidArgumentException;

final readonly class WhoopsConfig
{
    public const string DEFAULT_PAGE_TITLE = 'Argon Debug Exception';

    public function __construct(
        public bool $enabled,
        public string $pageTitle = self::DEFAULT_PAGE_TITLE,
    ) {
        if (trim($this->pageTitle) === '') {
            throw new InvalidArgumentException('Whoops page title must not be empty.');
        }
    }
}
