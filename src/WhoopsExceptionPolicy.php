<?php

declare(strict_types=1);

namespace Maduser\Argon\Whoops;

use Maduser\Argon\Error\Contracts\ExceptionPolicyInterface;
use Maduser\Argon\Error\Contracts\ExceptionPolicyRegistryInterface;
use Maduser\Argon\Error\Contracts\HttpExceptionInterface;
use Maduser\Argon\Whoops\Config\WhoopsConfig;
use Psr\Http\Message\ResponseFactoryInterface;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;
use Psr\Http\Message\StreamFactoryInterface;
use Throwable;
use Whoops\Run;

/**
 * @psalm-api
 */
final readonly class WhoopsExceptionPolicy implements ExceptionPolicyInterface
{
    public function __construct(
        private WhoopsConfig $config,
        private Run $whoops,
        private ResponseFactoryInterface $responseFactory,
        private StreamFactoryInterface $streamFactory,
    ) {
    }

    #[\Override]
    public function register(ExceptionPolicyRegistryInterface $exceptions): void
    {
        $exceptions->render(
            Throwable::class,
            fn(Throwable $exception, ServerRequestInterface $request): ?ResponseInterface => $this->render(
                $exception,
                $request,
            ),
        );
    }

    private function render(Throwable $exception, ServerRequestInterface $request): ?ResponseInterface
    {
        if (!$this->config->enabled || !$this->acceptsHtml($request)) {
            return null;
        }

        $html = $this->whoops->handleException($exception);

        return $this->responseFactory
            ->createResponse($this->statusCode($exception))
            ->withHeader('Content-Type', 'text/html; charset=UTF-8')
            ->withBody($this->streamFactory->createStream($html));
    }

    private function acceptsHtml(ServerRequestInterface $request): bool
    {
        $accept = $request->getHeaderLine('Accept');

        return $accept === ''
            || str_contains($accept, 'text/html')
            || str_contains($accept, '*/*');
    }

    private function statusCode(Throwable $exception): int
    {
        if ($exception instanceof HttpExceptionInterface) {
            $status = $exception->getStatusCode();

            return $status >= 400 && $status <= 599 ? $status : 500;
        }

        $code = (int) $exception->getCode();

        return $code >= 400 && $code <= 599 ? $code : 500;
    }
}
