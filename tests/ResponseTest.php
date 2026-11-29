<?php

namespace Mk4U\Http\Tests;

use Mk4U\Http\Response;
use PHPUnit\Framework\TestCase;

final class ResponseTest extends TestCase
{
    private string $file;

    protected function setUp(): void
    {
        $this->file = tempnam(sys_get_temp_dir(), 'mk4u_');
        file_put_contents($this->file, 'contenido');
    }

    protected function tearDown(): void
    {
        if (is_file($this->file)) {
            unlink($this->file);
        }
    }

    public function testInlineDownloadKeepsFilename(): void
    {
        $response = Response::file($this->file);

        $this->assertStringStartsWith('inline;', $response->getHeaderLine('Content-Disposition'));
        $this->assertStringContainsString(basename($this->file), $response->getHeaderLine('Content-Disposition'));
    }

    public function testAttachmentDownloadKeepsFilename(): void
    {
        $response = Response::download($this->file, 'reporte.pdf');

        $this->assertStringStartsWith('attachment;', $response->getHeaderLine('Content-Disposition'));
        $this->assertStringContainsString('reporte.pdf', $response->getHeaderLine('Content-Disposition'));
    }
}
