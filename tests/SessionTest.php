<?php

namespace Mk4U\Http\Tests;

use Mk4U\Http\Session;
use PHPUnit\Framework\Attributes\PreserveGlobalState;
use PHPUnit\Framework\Attributes\RunInSeparateProcess;
use PHPUnit\Framework\TestCase;

final class SessionTest extends TestCase
{
    public function testValidateRejectsWrongOptionTypes(): void
    {
        $validate = new \ReflectionMethod(Session::class, 'validate');

        foreach ([
            ['cookie_httponly' => 1],
            ['cache_expire' => '30'],
            ['name' => true],
        ] as $options) {
            try {
                $validate->invoke(null, $options);
                $this->fail('Se esperaba RuntimeException para: ' . json_encode($options));
            } catch (\RuntimeException $exception) {
                $this->assertStringContainsString('Expected', $exception->getMessage());
            }
        }
    }

    public function testValidateAcceptsCorrectOptionTypes(): void
    {
        $validate = new \ReflectionMethod(Session::class, 'validate');

        $result = $validate->invoke(null, [
            'cookie_httponly' => true,
            'cache_expire' => 30,
            'cache_limiter' => 'nocache',
        ]);

        $this->assertSame(
            ['cookie_httponly' => true, 'cache_expire' => 30, 'cache_limiter' => 'nocache'],
            $result
        );
    }

    #[RunInSeparateProcess]
    #[PreserveGlobalState(false)]
    public function testRenewIdRotatesCsrfToken(): void
    {
        session_save_path(sys_get_temp_dir());
        Session::start([
            'name' => 'mk4u_test',
            'use_cookies' => false,
        ]);

        $oldToken = Session::csrfToken();
        $oldId = Session::id();

        Session::renewId();

        $newToken = Session::csrfToken();

        $this->assertNotSame($oldId, Session::id());
        $this->assertNotSame($oldToken, $newToken);
        $this->assertFalse(Session::validateCsrf($oldToken));
        $this->assertTrue(Session::validateCsrf($newToken));

        session_destroy();
    }
}
