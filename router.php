<?php
declare(strict_types=1);

/**
 * Router script for PHP's built-in development server:
 *   php -S 127.0.0.1:8080 router.php
 * Enforces the same directory protections as .htaccess.
 */
$uri = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
$decoded = rawurldecode($uri);

if (preg_match('#^/(includes|data|docker)(/|$)#i', $decoded) === 1
    || preg_match('#^/(Dockerfile|render\.yaml|railway\.json|router\.php|README\.md|\.)#i', $decoded) === 1) {
    http_response_code(403);
    header('Content-Type: text/plain; charset=UTF-8');
    echo '403 Forbidden';
    return true;
}

$filePath = __DIR__ . $decoded;
if ($decoded !== '/' && is_file($filePath)) {
    return false;
}

if ($decoded === '/' || $decoded === '') {
    require __DIR__ . '/index.php';
    return true;
}

http_response_code(404);
header('Content-Type: text/plain; charset=UTF-8');
echo '404 Not Found';
return true;
