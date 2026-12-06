<?php

namespace Mk4U\Http\Tests\Support;

/**
 * Servidor HTTP local usado por los tests de integración del Client.
 */
final class HttpServer
{
    private mixed $process = null;
    private array $pipes = [];
    private string $baseUri = '';

    public function start(): string
    {
        $port = $this->findFreePort();
        $fixtures = dirname(__DIR__) . '/Fixtures';

        $this->process = proc_open(
            [PHP_BINARY, '-S', "127.0.0.1:$port", $fixtures . '/router.php'],
            [1 => ['pipe', 'w'], 2 => ['pipe', 'w']],
            $this->pipes,
            $fixtures
        );

        if (!is_resource($this->process)) {
            throw new \RuntimeException('No se pudo iniciar el servidor HTTP de pruebas');
        }

        $this->baseUri = "http://127.0.0.1:$port";

        for ($i = 0; $i < 100; $i++) {
            $socket = @fsockopen('127.0.0.1', $port, $errno, $errstr, 0.1);
            if (is_resource($socket)) {
                fclose($socket);
                return $this->baseUri;
            }
            usleep(50000);
        }

        $this->stop();
        throw new \RuntimeException('El servidor HTTP de pruebas no respondió a tiempo');
    }

    public function stop(): void
    {
        if (is_resource($this->process)) {
            proc_terminate($this->process);
            proc_close($this->process);
            $this->process = null;
        }

        foreach ($this->pipes as $pipe) {
            if (is_resource($pipe)) {
                fclose($pipe);
            }
        }
        $this->pipes = [];
    }

    private function findFreePort(): int
    {
        $socket = stream_socket_server('tcp://127.0.0.1:0', $errno, $errstr);
        if ($socket === false) {
            throw new \RuntimeException('No se pudo reservar un puerto: ' . $errstr);
        }

        $name = stream_socket_get_name($socket, false);
        fclose($socket);

        return (int) substr($name, strrpos($name, ':') + 1);
    }
}
