<?php

declare(strict_types=1);

namespace Tests\Unit;

use Maduser\Argon\Whoops\Config\WhoopsConfig;
use Maduser\Argon\Whoops\Factory\WhoopsRunFactory;
use Maduser\Argon\Whoops\WhoopsExceptionPolicy;
use PHPUnit\Framework\TestCase;
use Psr\Http\Message\ResponseInterface;
use RuntimeException;
use Tests\Support\ExceptionPolicyRegistrySpy;
use Tests\Support\HttpExceptionStub;
use Tests\Support\ResponseFactoryStub;
use Tests\Support\ServerRequestStub;
use Tests\Support\StreamFactoryStub;

final class WhoopsExceptionPolicyTest extends TestCase
{
    public function testReturnsNullWhenDisabled(): void
    {
        $policy = $this->policy(new WhoopsConfig(enabled: false));

        $response = $this->invokePolicy($policy, ServerRequestStub::withHeaders(['Accept' => 'text/html']));

        self::assertNull($response);
    }

    public function testReturnsNullWhenRequestDoesNotAcceptHtml(): void
    {
        $policy = $this->policy(new WhoopsConfig(enabled: true));

        $response = $this->invokePolicy($policy, ServerRequestStub::withHeaders(['Accept' => 'application/json']));

        self::assertNull($response);
    }

    public function testRendersWhoopsHtmlResponseWhenEnabled(): void
    {
        $policy = $this->policy(new WhoopsConfig(enabled: true, pageTitle: 'Argon Whoops'));

        $response = $this->invokePolicy($policy, ServerRequestStub::withHeaders(['Accept' => 'text/html']));

        self::assertNotNull($response);
        self::assertSame(500, $response->getStatusCode());
        self::assertSame('text/html; charset=UTF-8', $response->getHeaderLine('Content-Type'));
        self::assertStringContainsString('Argon Whoops', (string) $response->getBody());
        self::assertStringContainsString('Broken debug page', (string) $response->getBody());
    }

    public function testUsesHttpExceptionStatusCode(): void
    {
        $policy = $this->policy(new WhoopsConfig(enabled: true));

        $response = $this->invokePolicy(
            $policy,
            ServerRequestStub::withHeaders(['Accept' => '*/*']),
            new HttpExceptionStub(404, 'Missing resource')
        );

        self::assertNotNull($response);
        self::assertSame(404, $response->getStatusCode());
        self::assertStringContainsString('Missing resource', (string) $response->getBody());
    }

    private function policy(WhoopsConfig $config): WhoopsExceptionPolicy
    {
        return new WhoopsExceptionPolicy(
            config: $config,
            whoops: (new WhoopsRunFactory())->create($config),
            responseFactory: new ResponseFactoryStub(),
            streamFactory: new StreamFactoryStub(),
        );
    }

    private function invokePolicy(
        WhoopsExceptionPolicy $policy,
        ServerRequestStub $request,
        ?RuntimeException $exception = null,
    ): ?ResponseInterface {
        $registry = new ExceptionPolicyRegistrySpy();

        $policy->register($registry);

        return $registry->renderException($exception ?? new RuntimeException('Broken debug page'), $request);
    }
}
