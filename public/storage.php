<?php

declare(strict_types=1);
require __DIR__ . '/../app/bootstrap.php';

$pathInfo = trim((string)($_GET['_path'] ?? ''), '/');
$parts = $pathInfo === '' ? [] : explode('/', $pathInfo);
if (count($parts) < 3) {
    not_found('File not found', 'file_not_found');
}

$bucket = sanitize_segment(array_shift($parts), '');
$filename = basename(array_pop($parts));
$path = sanitize_path(implode('/', $parts), 'default');
if ($bucket === '' || $filename === '' || $filename === '.' || $filename === '..') {
    not_found('File not found', 'file_not_found');
}

$target = safe_storage_path($bucket, $path) . DIRECTORY_SEPARATOR . $filename;
if (!is_file($target)) {
    not_found('File not found', 'file_not_found');
}

$mime = detect_mime($target);
header('Content-Type: ' . $mime);
header('Content-Length: ' . (string)filesize($target));
header('Content-Disposition: inline; filename="' . addcslashes(basename($target), '"\\') . '"');
header('X-Content-Type-Options: nosniff');
readfile($target);
exit;
