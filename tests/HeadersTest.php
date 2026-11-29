<?php

namespace Mk4U\Http\Tests;

use Mk4U\Http\Request;
use PHPUnit\Framework\TestCase;

final class HeadersTest extends TestCase
{
    public function testHeaderLookupIsCaseInsensitive(): void
    {
        $request = new Request('GET', 'https://example.com', ['ETag' => '"abc"']);

        $this->assertTrue($request->hasHeader('etag'));
        $this->assertSame(['"abc"'], $request->getHeader('ETAG'));
        $this->assertSame('"abc"', $request->getHeaderLine('etag'));
    }

    public function testHeaderLineJoinsRepeatedValues(): void
    {
        $request = new Request('GET', 'https://example.com', [
            'X-Multi' => ['one', 'two'],
        ]);

        $this->assertSame('one, two', $request->getHeaderLine('X-Multi'));
    }

    public function testSetHeaderStripsCrlfInjection(): void
    {
        $request = new Request('GET', 'https://example.com');
        $request->setHeader('X-Test', "value\r\nInjected: 1");

        $this->assertSame('valueInjected: 1', $request->getHeaderLine('X-Test'));
    }
}
