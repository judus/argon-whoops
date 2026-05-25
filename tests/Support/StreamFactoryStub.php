<?php

declare(strict_types=1);

namespace Tests\Support;

use Psr\Http\Message\StreamFactoryInterface;
use Psr\Http\Message\StreamInterface;
use RuntimeException;

final class StreamFactoryStub implements StreamFactoryInterface
{
    #[\Override]
    public function createStream(string $content = ''): StreamInterface
    {
        return new StreamStub($content);
    }

    #[\Override]
    public function createStreamFromFile(string $filename, string $mode = 'r'): StreamInterface
    {
        throw new RuntimeException('Not implemented.');
    }

    #[\Override]
    public function createStreamFromResource($resource): StreamInterface
    {
        throw new RuntimeException('Not implemented.');
    }
}
