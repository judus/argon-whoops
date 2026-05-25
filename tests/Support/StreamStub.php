<?php

declare(strict_types=1);

namespace Tests\Support;

use Psr\Http\Message\StreamInterface;
use RuntimeException;

final class StreamStub implements StreamInterface
{
    public function __construct(
        private string $content,
    ) {
    }

    #[\Override]
    public function __toString(): string
    {
        return $this->content;
    }

    #[\Override]
    public function close(): void
    {
    }

    #[\Override]
    public function detach(): null
    {
        return null;
    }

    #[\Override]
    public function getSize(): int
    {
        return strlen($this->content);
    }

    #[\Override]
    public function tell(): int
    {
        return 0;
    }

    #[\Override]
    public function eof(): bool
    {
        return true;
    }

    #[\Override]
    public function isSeekable(): bool
    {
        return false;
    }

    #[\Override]
    public function seek(int $offset, int $whence = SEEK_SET): void
    {
        throw new RuntimeException('Not seekable.');
    }

    #[\Override]
    public function rewind(): void
    {
    }

    #[\Override]
    public function isWritable(): bool
    {
        return false;
    }

    #[\Override]
    public function write(string $string): int
    {
        throw new RuntimeException('Not writable.');
    }

    #[\Override]
    public function isReadable(): bool
    {
        return true;
    }

    #[\Override]
    public function read(int $length): string
    {
        return $this->content;
    }

    #[\Override]
    public function getContents(): string
    {
        return $this->content;
    }

    #[\Override]
    public function getMetadata(?string $key = null): mixed
    {
        return $key === null ? [] : null;
    }
}
