<?php

declare(strict_types=1);

namespace Tests\Support;

use Maduser\Argon\Error\Contracts\HttpExceptionInterface;
use RuntimeException;
use Throwable;

final class HttpExceptionStub extends RuntimeException implements HttpExceptionInterface
{
    public function __construct(
        private readonly int $statusCode,
        string $message = 'HTTP failure',
        ?Throwable $previous = null,
    ) {
        parent::__construct($message, $statusCode, $previous);
    }

    #[\Override]
    public function getStatusCode(): int
    {
        return $this->statusCode;
    }
}
