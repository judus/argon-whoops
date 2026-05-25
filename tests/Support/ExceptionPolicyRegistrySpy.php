<?php

declare(strict_types=1);

namespace Tests\Support;

use Maduser\Argon\Error\Contracts\ExceptionPolicyRegistryInterface;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;
use Throwable;

final class ExceptionPolicyRegistrySpy implements ExceptionPolicyRegistryInterface
{
    /**
     * @var null|callable(Throwable, ServerRequestInterface): ?ResponseInterface
     */
    private $renderer = null;

    #[\Override]
    public function report(string|array $exceptionClass, callable $reporter): void
    {
    }

    /**
     * @param callable(Throwable, ServerRequestInterface): ?ResponseInterface $renderer
     */
    #[\Override]
    public function render(string|array $exceptionClass, callable $renderer): void
    {
        $this->renderer = $renderer;
    }

    public function renderException(Throwable $exception, ServerRequestInterface $request): ?ResponseInterface
    {
        $renderer = $this->renderer;

        assert(is_callable($renderer));

        return $renderer($exception, $request);
    }
}
