<?php

namespace Mk4U\Http\Tests;

use Mk4U\Http\Stream;
use PHPUnit\Framework\TestCase;

final class StreamTest extends TestCase
{
    public function testNonSeekableStreamToStringDoesNotThrow(): void
    {
        $pipe = popen('echo hello', 'r');
        $stream = new Stream($pipe);

        $this->assertFalse($stream->isSeekable());
        $this->assertStringContainsString('hello', (string) $stream);

        pclose($pipe);
    }

    public function testDetachedStreamToStringReturnsEmptyString(): void
    {
        $stream = new Stream(fopen('php://memory', 'r+'));
        $stream->detach();

        $this->assertSame('', (string) $stream);
    }
}
