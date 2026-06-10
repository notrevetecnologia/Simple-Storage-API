<?php

declare(strict_types=1);
require __DIR__ . '/../app/bootstrap.php';

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'GET') {
    json_out('error', ['error' => 'method_not_allowed', 'message' => 'Use GET'], 405);
}

$requested = sanitize_segment((string)($_GET['bucket'] ?? ''), '');
$auth = require_permission('list', $requested);
$bucket = request_bucket_from_source($_GET, $auth);
ensure_bucket_exists($bucket);
$path = sanitize_path((string)($_GET['folder'] ?? $_GET['path'] ?? 'default'), 'default');

$page = max(1, (int)($_GET['page'] ?? 1));
$perPage = (int)($_GET['per_page'] ?? 50);
$perPage = $perPage > 0 && $perPage <= 500 ? $perPage : 50;
$prefix = trim((string)($_GET['prefix'] ?? ''));

$dir = safe_storage_path($bucket, $path);
if (!is_dir($dir)) {
    json_out('ok', [
        'bucket' => $bucket,
        'path' => $path,
        'page' => $page,
        'per_page' => $perPage,
        'total' => 0,
        'items' => [],
    ]);
}

$files = [];
$handle = opendir($dir);
if ($handle !== false) {
    while (($file = readdir($handle)) !== false) {
        if ($file === '.' || $file === '..' || $file === 'index.html') {
            continue;
        }
        if ($prefix !== '' && stripos($file, $prefix) !== 0) {
            continue;
        }
        $full = $dir . DIRECTORY_SEPARATOR . $file;
        if (is_file($full)) {
            $files[] = $file;
        }
    }
    closedir($handle);
}

usort($files, fn(string $a, string $b): int => filemtime($dir . DIRECTORY_SEPARATOR . $b) <=> filemtime($dir . DIRECTORY_SEPARATOR . $a));
$total = count($files);
$slice = array_slice($files, ($page - 1) * $perPage, $perPage);

$items = [];
foreach ($slice as $file) {
    $full = $dir . DIRECTORY_SEPARATOR . $file;
    $items[] = [
        'filename' => $file,
        'url' => public_file_url($bucket, $path, $file),
        'size' => filesize($full),
        'mime' => detect_mime($full),
        'mtime' => filemtime($full),
        'hash' => explode('.', $file, 2)[0] ?? '',
    ];
}

json_out('ok', [
    'bucket' => $bucket,
    'path' => $path,
    'page' => $page,
    'per_page' => $perPage,
    'total' => $total,
    'items' => $items,
]);
