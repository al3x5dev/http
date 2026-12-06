<?php

$path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

if ($path === '/redirect') {
    header('X-Hop: first', true, 302);
    header('Location: /final');
    return;
}

if ($path === '/final') {
    header('ETag: "abc123"', true, 200);
    header('Retry-After: 120');
    header('X-Hop: second');
    header('Set-Cookie: a=1');
    header('Set-Cookie: b=2', false);
    echo 'final body';
    return;
}

if ($path === '/304') {
    http_response_code(304);
    header('ETag: "abc123"');
    header('Retry-After: 60');
    return;
}

if ($path === '/418') {
    http_response_code(418);
    header('X-Custom: yes');
    echo 'teapot';
    return;
}

if ($path === '/redirect-file') {
    header('Location: file:///etc/passwd', true, 302);
    return;
}

if ($path === '/query-echo') {
    echo $_SERVER['QUERY_STRING'] ?? '';
    return;
}

echo 'ok';
