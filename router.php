<?php
declare(strict_types=1);

$requestPath = parse_url((string) ($_SERVER['REQUEST_URI'] ?? '/'), PHP_URL_PATH);
$requestPath = is_string($requestPath) ? rawurldecode($requestPath) : '/';
if ($requestPath === '' || $requestPath[0] !== '/' || str_contains($requestPath, '\\') || str_contains($requestPath, "\0")) {
    http_response_code(404);
    exit;
}

$segments = explode('/', trim($requestPath, '/'));
if (in_array('..', $segments, true) || in_array('.', $segments, true)) {
    http_response_code(404);
    exit;
}

$firstSegment = strtolower((string) ($segments[0] ?? ''));
$blockedSegments = ['api', 'config', 'vendor', '.git', '.runtime'];
$blockedFiles = [
    '.env', '.env.example', '.env.development.example', '.gitignore', '.dockerignore', '.htaccess',
    'database.sql', 'seed.sql', 'composer.json', 'composer.lock', 'dockerfile', 'readme.md',
    'deployment.md', 'railway.toml', 'cloudflared-quick.yml',
];
$baseName = strtolower((string) end($segments));
if (in_array($firstSegment, $blockedSegments, true) || in_array($baseName, $blockedFiles, true)
    || str_starts_with($baseName, '.env')) {
    http_response_code(404);
    exit;
}

if ($requestPath === '/' || preg_match('#^/(?:auth|pages|actions)/[A-Za-z0-9_-]+\.php$#', $requestPath) === 1
    || preg_match('#^/index\.php$#', $requestPath) === 1) {
    return false;
}

if (preg_match('#^/assets/[A-Za-z0-9_./-]+$#', $requestPath) === 1
    && !preg_match('#(?:^|/)\.\.(?:/|$)#', $requestPath)) {
    return false;
}
if ($requestPath === '/manifest.json') {
    return false;
}

http_response_code(404);
exit;
