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

    public function testModesAreDerivedFromMetadata(): void
    {
        $path = tempnam(sys_get_temp_dir(), 'mk4u_stream_');

        $readOnly = new Stream(fopen($path, 'r'));
        $this->assertTrue($readOnly->isReadable());
        $this->assertFalse($readOnly->isWritable());

        $writeOnly = new Stream(fopen($path, 'w'));
        $this->assertFalse($writeOnly->isReadable());
        $this->assertTrue($writeOnly->isWritable());

        $both = new Stream(fopen($path, 'a+b'));
        $this->assertTrue($both->isReadable());
        $this->assertTrue($both->isWritable());

        $both->close();
        $writeOnly->close();
        $readOnly->close();
        unlink($path);
    }
}
