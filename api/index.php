<?php
declare(strict_types=1);

$requestPath = parse_url((string) ($_SERVER['REQUEST_URI'] ?? '/'), PHP_URL_PATH);
$requestPath = is_string($requestPath) ? rawurldecode($requestPath) : '/';

$_SERVER['SCRIPT_NAME'] = $requestPath === '/' ? '/index.php' : $requestPath;
$_SERVER['PHP_SELF'] = $_SERVER['SCRIPT_NAME'];

$projectRoot = dirname(__DIR__);
require $projectRoot . '/router.php';

if ($requestPath === '/') {
    $target = '/index.php';
} elseif (preg_match('#^/(?:auth|pages|actions)/[A-Za-z0-9_-]+\.php$#', $requestPath) === 1
    || $requestPath === '/index.php') {
    $target = $requestPath;
} else {
    http_response_code(404);
    exit;
}

require $projectRoot . $target;
