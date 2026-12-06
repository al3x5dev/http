<?php

namespace Mk4U\Http\Tests;

use Mk4U\Http\UploadedFile;
use PHPUnit\Framework\TestCase;

final class UploadedFileTest extends TestCase
{
    private string $directory;

    protected function setUp(): void
    {
        $this->directory = sys_get_temp_dir() . '/mk4u_upload_' . bin2hex(random_bytes(4));
        mkdir($this->directory);
    }

    protected function tearDown(): void
    {
        foreach (glob($this->directory . '/*') as $file) {
            unlink($file);
        }
        rmdir($this->directory);
    }

    public function testMoveFromStreamWritesContentAndMarksMoved(): void
    {
        $source = tempnam(sys_get_temp_dir(), 'mk4u_source_');
        file_put_contents($source, 'contenido');

        $upload = new UploadedFile(
            fopen($source, 'r'),
            filesize($source),
            'documento.txt',
            'text/plain'
        );

        $upload->moveTo($this->directory);
        $target = $this->directory . '/documento.txt';

        $this->assertTrue($upload->isMoved());
        $this->assertFileExists($target);
        $this->assertSame('contenido', file_get_contents($target));

        unlink($source);
    }

    public function testSanitizeFilenameKeepsUnicodeAndRejectsUnsafeNames(): void
    {
        $upload = (new \ReflectionClass(UploadedFile::class))->newInstanceWithoutConstructor();
        $sanitize = new \ReflectionMethod(UploadedFile::class, 'sanitizeFilename');

        $this->assertSame('informe_2024.pdf', $sanitize->invoke($upload, 'informe_2024.pdf'));
        $this->assertSame('éxito.pdf', $sanitize->invoke($upload, 'éxito.pdf'));
        $this->assertSame('passwd', $sanitize->invoke($upload, '../../etc/passwd'));
        $this->assertSame('uploaded_file', $sanitize->invoke($upload, 'nombre con espacios.txt'));
    }
}
