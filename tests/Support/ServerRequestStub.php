<?php

declare(strict_types=1);

namespace Tests\Support;

use Psr\Http\Message\ServerRequestInterface;
use Psr\Http\Message\StreamInterface;
use Psr\Http\Message\UploadedFileInterface;
use Psr\Http\Message\UriInterface;

final class ServerRequestStub implements ServerRequestInterface
{
    /**
     * @param array<string, list<string>> $headers
     */
    public function __construct(
        private array $headers = [],
        private string $method = 'GET',
        private ?UriInterface $uri = null,
        private string $protocolVersion = '1.1',
    ) {
    }

    /**
     * @param array<string, string|list<string>> $headers
     */
    public static function withHeaders(array $headers): self
    {
        $normalized = [];

        foreach ($headers as $name => $value) {
            $normalized[strtolower($name)] = is_array($value) ? $value : [$value];
        }

        return new self($normalized);
    }

    #[\Override]
    public function getProtocolVersion(): string
    {
        return $this->protocolVersion;
    }

    #[\Override]
    public function withProtocolVersion(string $version): ServerRequestInterface
    {
        $clone = clone $this;
        $clone->protocolVersion = $version;

        return $clone;
    }

    #[\Override]
    public function getHeaders(): array
    {
        return $this->headers;
    }

    #[\Override]
    public function hasHeader(string $name): bool
    {
        return array_key_exists(strtolower($name), $this->headers);
    }

    #[\Override]
    public function getHeader(string $name): array
    {
        return $this->headers[strtolower($name)] ?? [];
    }

    #[\Override]
    public function getHeaderLine(string $name): string
    {
        return implode(', ', $this->getHeader($name));
    }

    #[\Override]
    public function withHeader(string $name, $value): ServerRequestInterface
    {
        $clone = clone $this;
        $clone->headers[strtolower($name)] = $this->normalizeHeaderValue($value);

        return $clone;
    }

    #[\Override]
    public function withAddedHeader(string $name, $value): ServerRequestInterface
    {
        $clone = clone $this;
        $key = strtolower($name);
        $clone->headers[$key] = array_merge($clone->headers[$key] ?? [], $this->normalizeHeaderValue($value));

        return $clone;
    }

    #[\Override]
    public function withoutHeader(string $name): ServerRequestInterface
    {
        $clone = clone $this;
        unset($clone->headers[strtolower($name)]);

        return $clone;
    }

    #[\Override]
    public function getBody(): StreamInterface
    {
        return new StreamStub('');
    }

    #[\Override]
    public function withBody(StreamInterface $body): ServerRequestInterface
    {
        return $this;
    }

    #[\Override]
    public function getRequestTarget(): string
    {
        return '/';
    }

    #[\Override]
    public function withRequestTarget(string $requestTarget): ServerRequestInterface
    {
        return $this;
    }

    #[\Override]
    public function getMethod(): string
    {
        return $this->method;
    }

    #[\Override]
    public function withMethod(string $method): ServerRequestInterface
    {
        $clone = clone $this;
        $clone->method = $method;

        return $clone;
    }

    #[\Override]
    public function getUri(): UriInterface
    {
        assert($this->uri instanceof UriInterface);

        return $this->uri;
    }

    #[\Override]
    public function withUri(UriInterface $uri, bool $preserveHost = false): ServerRequestInterface
    {
        $clone = clone $this;
        $clone->uri = $uri;

        return $clone;
    }

    #[\Override]
    public function getServerParams(): array
    {
        return [];
    }

    #[\Override]
    public function getCookieParams(): array
    {
        return [];
    }

    #[\Override]
    public function withCookieParams(array $cookies): ServerRequestInterface
    {
        return $this;
    }

    #[\Override]
    public function getQueryParams(): array
    {
        return [];
    }

    #[\Override]
    public function withQueryParams(array $query): ServerRequestInterface
    {
        return $this;
    }

    /**
     * @return array<string, UploadedFileInterface>
     */
    #[\Override]
    public function getUploadedFiles(): array
    {
        return [];
    }

    #[\Override]
    public function withUploadedFiles(array $uploadedFiles): ServerRequestInterface
    {
        return $this;
    }

    #[\Override]
    public function getParsedBody(): null
    {
        return null;
    }

    #[\Override]
    public function withParsedBody($data): ServerRequestInterface
    {
        return $this;
    }

    #[\Override]
    public function getAttributes(): array
    {
        return [];
    }

    #[\Override]
    public function getAttribute(string $name, $default = null): mixed
    {
        return $default;
    }

    #[\Override]
    public function withAttribute(string $name, $value): ServerRequestInterface
    {
        return $this;
    }

    #[\Override]
    public function withoutAttribute(string $name): ServerRequestInterface
    {
        return $this;
    }

    /**
     * @return list<string>
     */
    private function normalizeHeaderValue(mixed $value): array
    {
        $values = is_array($value) ? $value : [$value];

        return array_values(array_map(static fn(mixed $item): string => (string) $item, $values));
    }
}
