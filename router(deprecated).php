<?php

$uri = rawurldecode(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) ?? '/');
$uri = '/' . ltrim($uri, '/');

$root = realpath(__DIR__);
$file = realpath($root . $uri);

// Let PHP handle missing files and paths outside the project.
if ($file === false || !str_starts_with($file, $root . DIRECTORY_SEPARATOR)) {
    if ($uri === '/') {
        $file = $root . DIRECTORY_SEPARATOR . 'index.php';
    } else {
        return false;
    }
}

// Resolve directory requests.
if (is_dir($file)) {
    $file = rtrim($file, DIRECTORY_SEPARATOR) . DIRECTORY_SEPARATOR . 'index.php';
}

if (!is_file($file)) {
    return false;
}

$ext = strtolower(pathinfo($file, PATHINFO_EXTENSION));

// Cache only these non-video static asset types.
$mimeTypes = [
    'jpg'   => 'image/jpeg',
    'jpeg'  => 'image/jpeg',
    'png'   => 'image/png',
    'webp'  => 'image/webp',
    'gif'   => 'image/gif',
    'svg'   => 'image/svg+xml',
    'avif'  => 'image/avif',
    'css'   => 'text/css; charset=utf-8',
    'js'    => 'application/javascript; charset=utf-8',
    'mjs'   => 'application/javascript; charset=utf-8',
    'woff'  => 'font/woff',
    'woff2' => 'font/woff2',
];

if (!isset($mimeTypes[$ext])) {
    // Videos, PHP files, and all other types use normal server handling.
    return false;
}

$size = filesize($file);
$mtime = filemtime($file);
$etag = '"' . sha1($size . ':' . $mtime . ':' . $file) . '"';

header('Content-Type: ' . $mimeTypes[$ext]);
header('Cache-Control: public, max-age=31536000, immutable');
header('Expires: ' . gmdate('D, d M Y H:i:s', time() + 31536000) . ' GMT');
header('ETag: ' . $etag);
header('Last-Modified: ' . gmdate('D, d M Y H:i:s', $mtime) . ' GMT');
header('X-Content-Type-Options: nosniff');

// Browser cache validation.
$ifNoneMatch = $_SERVER['HTTP_IF_NONE_MATCH'] ?? '';
$ifModifiedSince = $_SERVER['HTTP_IF_MODIFIED_SINCE'] ?? '';

if (
    ($ifNoneMatch !== '' &&
        in_array($etag, array_map('trim', explode(',', $ifNoneMatch)), true))
    || ($ifNoneMatch === '' && $ifModifiedSince !== '' &&
        strtotime($ifModifiedSince) >= $mtime)
) {
    http_response_code(304);
    exit;
}

header('Content-Length: ' . $size);

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'HEAD') {
    exit;
}

readfile($file);
exit;
