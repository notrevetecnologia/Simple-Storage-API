<?php

declare(strict_types=1);
require __DIR__ . '/../app/bootstrap.php';

$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
$pathInfo = trim((string)($_GET['_path'] ?? ''), '/');
if ($pathInfo === '') {
    not_found('File not found', 'file_not_found');
}

$requested = sanitize_segment((string)($_GET['bucket'] ?? ''), '');
$permission = $method === 'DELETE' ? 'delete' : 'read';
$auth = require_permission($permission, $requested);
$bucket = request_bucket_from_source($_GET, $auth);
ensure_bucket_exists($bucket);
$path = sanitize_path((string)($_GET['folder'] ?? $_GET['path'] ?? 'default'), 'default');
$filename = basename($pathInfo);

if ($filename === '' || $filename === '.' || $filename === '..' || preg_match('/[\/\\]/', $filename)) {
    bad_request('Invalid filename', 'invalid_filename');
}

$dir = safe_storage_path($bucket, $path);
$target = $dir . DIRECTORY_SEPARATOR . $filename;
if (!is_file($target)) {
    not_found('File not found', 'file_not_found');
}

$realDir = realpath($dir);
$realTarget = realpath($target);
if (!$realDir || !$realTarget || strncmp($realTarget, $realDir . DIRECTORY_SEPARATOR, strlen($realDir) + 1) !== 0) {
    forbidden('Invalid path', 'invalid_path');
}

if ($method === 'DELETE') {
    if (!unlink($realTarget)) {
        json_out('error', ['error' => 'delete_failed', 'message' => 'Could not delete file'], 500);
    }
    json_out('ok', ['bucket' => $bucket, 'path' => $path, 'deleted' => basename($realTarget)]);
}

if ($method === 'GET') {
    json_out('ok', [
        'bucket' => $bucket,
        'path' => $path,
        'data' => [
            'filename' => basename($realTarget),
            'url' => public_file_url($bucket, $path, basename($realTarget)),
            'size' => filesize($realTarget),
            'mime' => detect_mime($realTarget),
            'mtime' => filemtime($realTarget),
        ],
    ]);
}

json_out('error', ['error' => 'method_not_allowed', 'message' => 'Use GET or DELETE'], 405);
