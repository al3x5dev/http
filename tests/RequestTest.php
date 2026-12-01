<?php

namespace Mk4U\Http\Tests;

use Mk4U\Http\Request;
use PHPUnit\Framework\TestCase;

final class RequestTest extends TestCase
{
    private array $server = [];

    protected function setUp(): void
    {
        $this->server = $_SERVER;
        $_SERVER['REQUEST_METHOD'] = 'GET';
        $_SERVER['REQUEST_URI'] = '/';
        $_SERVER['SERVER_NAME'] = 'safe.example.com';
        $_SERVER['HTTPS'] = '';
        unset($_SERVER['HTTP_X_FORWARDED_PROTO']);

        Request::setTrustedProxies([]);
        Request::setAllowedHosts([]);
    }

    protected function tearDown(): void
    {
        $_SERVER = $this->server;
        Request::setTrustedProxies([]);
        Request::setAllowedHosts([]);
    }

    public function testForwardedHeadersAreIgnoredByDefault(): void
    {
        $_SERVER['REMOTE_ADDR'] = '198.51.100.10';
        $_SERVER['HTTP_X_FORWARDED_FOR'] = '203.0.113.5';

        $this->assertSame('198.51.100.10', Request::getClientIp());
    }

    public function testForwardedForFromTrustedProxyIsHonoured(): void
    {
        $_SERVER['REMOTE_ADDR'] = '198.51.100.10';
        $_SERVER['HTTP_X_FORWARDED_FOR'] = '203.0.113.5, 198.51.100.10';
        Request::setTrustedProxies(['198.51.100.0/24']);

        $this->assertSame('203.0.113.5', Request::getClientIp());
    }

    public function testInvalidForwardedIpIsDiscarded(): void
    {
        $_SERVER['REMOTE_ADDR'] = '198.51.100.10';
        $_SERVER['HTTP_X_FORWARDED_FOR'] = 'not-an-ip';
        $_SERVER['HTTP_X_REAL_IP'] = '203.0.113.9';
        Request::setTrustedProxies(['198.51.100.10']);

        $this->assertSame('203.0.113.9', Request::getClientIp());
    }

    public function testHostHeaderInjectionFallsBackToServerName(): void
    {
        $_SERVER['HTTP_HOST'] = "evil.example.com\r\nInjected: 1";
        $_SERVER['SERVER_NAME'] = 'safe.example.com';

        $request = Request::create();

        $this->assertSame('safe.example.com', $request->getUri()->getHost());
        $this->assertStringNotContainsString("\r", $request->getUri()->getHost());
    }

    public function testAllowedHostsRestriction(): void
    {
        $_SERVER['HTTP_HOST'] = 'evil.com';
        $_SERVER['SERVER_NAME'] = 'example.com';
        Request::setAllowedHosts(['example.com']);

        $this->assertSame('example.com', Request::create()->getUri()->getHost());

        $_SERVER['HTTP_HOST'] = 'sub.example.com';
        Request::setAllowedHosts(['*.example.com']);

        $this->assertSame('sub.example.com', Request::create()->getUri()->getHost());
    }

    public function testForwardedProtoIsOnlyTrustedFromKnownProxy(): void
    {
        $_SERVER['REMOTE_ADDR'] = '198.51.100.10';
        $_SERVER['HTTP_X_FORWARDED_PROTO'] = 'https';

        $this->assertSame('http', Request::create()->getUri()->getScheme());

        Request::setTrustedProxies(['198.51.100.10']);

        $this->assertSame('https', Request::create()->getUri()->getScheme());
    }

    public function testInvalidForwardedProtoIsIgnored(): void
    {
        $_SERVER['REMOTE_ADDR'] = '198.51.100.10';
        $_SERVER['HTTP_X_FORWARDED_PROTO'] = 'javascript';
        Request::setTrustedProxies(['198.51.100.10']);

        $this->assertSame('http', Request::create()->getUri()->getScheme());
    }

    public function testTargetIncludesQueryString(): void
    {
        $request = new Request('GET', 'https://example.com/ruta?a=1&b=2');

        $this->assertSame('/ruta?a=1&b=2', $request->getTarget());
    }
}
