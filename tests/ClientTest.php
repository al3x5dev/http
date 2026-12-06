<?php

namespace Mk4U\Http\Tests;

use Mk4U\Http\Client;
use Mk4U\Http\Exceptions\ClientException;
use Mk4U\Http\Exceptions\RequestException;
use Mk4U\Http\Tests\Support\HttpServer;
use PHPUnit\Framework\TestCase;

final class ClientTest extends TestCase
{
    private static HttpServer $server;
    private static string $baseUri;

    public static function setUpBeforeClass(): void
    {
        self::$server = new HttpServer();
        self::$baseUri = self::$server->start();
    }

    public static function tearDownAfterClass(): void
    {
        self::$server->stop();
    }

    public function testResponseExposesServerHeadersNotRequestHeaders(): void
    {
        $client = new Client(['base_uri' => self::$baseUri]);

        $response = $client->get('/final', [
            'headers' => ['X-Request-Only' => 'yes'],
        ]);

        $this->assertSame(200, $response->getStatusCode());
        $this->assertSame('"abc123"', $response->getHeaderLine('ETag'));
        $this->assertSame('120', $response->getHeaderLine('Retry-After'));
        $this->assertSame(['a=1', 'b=2'], $response->getHeader('Set-Cookie'));
        $this->assertArrayNotHasKey('X-Request-Only', $response->getHeaders());
        $this->assertSame('final body', $response->getBody());
    }

    public function testRedirectKeepsOnlyFinalResponseHeaders(): void
    {
        $client = new Client(['base_uri' => self::$baseUri]);

        $response = $client->get('/redirect');

        $this->assertSame(200, $response->getStatusCode());
        $this->assertSame('second', $response->getHeaderLine('X-Hop'));
    }

    public function testNotModifiedKeepsServerHeaders(): void
    {
        $client = new Client(['base_uri' => self::$baseUri]);

        $response = $client->get('/304', [
            'headers' => ['If-None-Match' => '"abc123"'],
        ]);

        $this->assertSame(304, $response->getStatusCode());
        $this->assertSame('"abc123"', $response->getHeaderLine('ETag'));
        $this->assertSame('60', $response->getHeaderLine('Retry-After'));
    }

    public function testUnknownStatusCodeDoesNotThrow(): void
    {
        $client = new Client(['base_uri' => self::$baseUri]);

        $response = $client->get('/418');

        $this->assertSame(418, $response->getStatusCode());
        $this->assertSame('Unknown Status', $response->getReasonPhrase());
        $this->assertSame('yes', $response->getHeaderLine('X-Custom'));
    }

    public function testDisallowedSchemeIsRejected(): void
    {
        $client = new Client();

        $this->expectException(\InvalidArgumentException::class);
        $client->get('file:///etc/passwd');
    }

    public function testDisallowedBaseUriSchemeIsRejected(): void
    {
        $this->expectException(\InvalidArgumentException::class);
        new Client(['base_uri' => 'ftp://example.com']);
    }

    public function testRedirectToNonHttpSchemeIsBlocked(): void
    {
        $client = new Client(['base_uri' => self::$baseUri]);

        $this->expectException(ClientException::class);
        $client->get('/redirect-file');
    }

    public function testHttpErrorsThrowsRequestExceptionWithResponse(): void
    {
        $client = new Client(['base_uri' => self::$baseUri]);

        try {
            $client->get('/418', ['http_errors' => true]);
            $this->fail('Se esperaba RequestException');
        } catch (RequestException $exception) {
            $this->assertTrue($exception->hasResponse());
            $this->assertSame(418, $exception->getResponse()->getStatusCode());
            $this->assertSame('GET', $exception->getMethod());
        }
    }

    public function testQueryOptionMergesWithUriQuery(): void
    {
        $client = new Client(['base_uri' => self::$baseUri]);

        $response = $client->get('/query-echo?a=1&keep=old', [
            'query' => ['b' => 2, 'keep' => 'new'],
        ]);

        parse_str($response->getBody(), $query);
        $this->assertSame(['a' => '1', 'keep' => 'new', 'b' => '2'], $query);
    }
}
