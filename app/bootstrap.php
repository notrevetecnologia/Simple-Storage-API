<?php

declare(strict_types=1);

$appConfig = require __DIR__ . '/../config/app.php';
date_default_timezone_set($appConfig['timezone'] ?? 'UTC');

function config(): array
{
    static $config = null;
    if ($config === null) {
        $config = require __DIR__ . '/../config/app.php';
    }
    return $config;
}

function json_out(string $status, array $data = [], int $code = 200): never
{
    http_response_code($code);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode(['status' => $status] + $data, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
    exit;
}

function unauthorized(string $message = 'Unauthorized', string $error = 'unauthorized'): never
{
    header('WWW-Authenticate: Bearer realm="simple-storage-api", charset="UTF-8"');
    json_out('error', ['error' => $error, 'message' => $message], 401);
}

function forbidden(string $message = 'Forbidden', string $error = 'forbidden'): never
{
    json_out('error', ['error' => $error, 'message' => $message], 403);
}

function bad_request(string $message, string $error = 'bad_request'): never
{
    json_out('error', ['error' => $error, 'message' => $message], 400);
}

function not_found(string $message = 'Not found', string $error = 'not_found'): never
{
    json_out('error', ['error' => $error, 'message' => $message], 404);
}

function bearer_token(): string
{
    $header = $_SERVER['HTTP_AUTHORIZATION']
        ?? $_SERVER['REDIRECT_HTTP_AUTHORIZATION']
        ?? $_SERVER['Authorization']
        ?? '';

    if ($header === '' && function_exists('getallheaders')) {
        $headers = getallheaders();
        $header = $headers['Authorization'] ?? $headers['authorization'] ?? '';
    }

    if (preg_match('/Bearer\s+(.+)/i', (string)$header, $matches)) {
        $token = trim((string)($matches[1] ?? ''));
        if ($token !== '') {
            return $token;
        }
        unauthorized('Empty bearer token', 'empty_token');
    }

    $fallbackToken = $_SERVER['HTTP_X_API_TOKEN']
        ?? $_SERVER['HTTP_X_MASTER_TOKEN']
        ?? ($_GET['token'] ?? '');

    $fallbackToken = trim((string)$fallbackToken);
    if ($fallbackToken !== '') {
        return $fallbackToken;
    }

    unauthorized('Missing bearer token', 'missing_token');
}

function sanitize_segment(string $value, string $default = 'default'): string
{
    $clean = strtolower(trim($value));
    $clean = preg_replace('/[^a-z0-9_-]+/i', '-', $clean) ?: '';
    $clean = trim($clean, '-_');
    return $clean !== '' ? $clean : $default;
}

function sanitize_path(string $path, string $default = 'default'): string
{
    $path = str_replace('\\', '/', trim($path));
    $path = preg_replace('#/+#', '/', $path) ?: '';
    $path = trim($path, "/ \t\n\r\0\x0B");
    if ($path === '') {
        return $default;
    }

    $parts = [];
    foreach (explode('/', $path) as $part) {
        $part = trim($part);
        if ($part === '' || $part === '.' || $part === '..') {
            continue;
        }
        $safe = sanitize_segment($part, '');
        if ($safe !== '') {
            $parts[] = $safe;
        }
    }

    if (!$parts) {
        return $default;
    }
    if (count($parts) > 20) {
        bad_request('Path is too deep', 'path_too_deep');
    }

    $final = implode('/', $parts);
    if (strlen($final) > 200) {
        bad_request('Path is too long', 'path_too_long');
    }

    return $final;
}

function sanitize_filename_base(string $name): string
{
    $name = strtolower(trim($name));
    $name = preg_replace('/\.[a-z0-9]{1,20}$/i', '', $name) ?: '';
    $name = preg_replace('/[^a-z0-9_-]+/i', '-', $name) ?: '';
    return trim($name, '-_');
}

function storage_root(): string
{
    $root = (string)(config()['storage_root'] ?? (__DIR__ . '/../storage/files'));
    if (!is_dir($root) && !mkdir($root, 0755, true) && !is_dir($root)) {
        json_out('error', ['error' => 'mkdir_failed', 'message' => 'Could not create storage root'], 500);
    }
    return realpath($root) ?: $root;
}

function data_root(): string
{
    $root = (string)(config()['data_root'] ?? (__DIR__ . '/../storage/data'));
    if (!is_dir($root) && !mkdir($root, 0755, true) && !is_dir($root)) {
        json_out('error', ['error' => 'mkdir_failed', 'message' => 'Could not create data root'], 500);
    }
    return realpath($root) ?: $root;
}

function buckets_file(): string
{
    return data_root() . DIRECTORY_SEPARATOR . 'buckets.json';
}

function read_buckets(): array
{
    $file = buckets_file();
    if (!is_file($file)) {
        file_put_contents($file, json_encode(['buckets' => []], JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES));
    }
    $raw = file_get_contents($file) ?: '{"buckets":[]}';
    $decoded = json_decode($raw, true);
    if (!is_array($decoded) || !isset($decoded['buckets']) || !is_array($decoded['buckets'])) {
        return ['buckets' => []];
    }
    return $decoded;
}

function write_buckets(array $data): void
{
    $file = buckets_file();
    $tmp = $file . '.tmp';
    $json = json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
    if ($json === false || file_put_contents($tmp, $json, LOCK_EX) === false || !rename($tmp, $file)) {
        json_out('error', ['error' => 'write_failed', 'message' => 'Could not save bucket database'], 500);
    }
}

function master_token_configured(): bool
{
    $token = (string)(config()['master_token'] ?? '');
    return $token !== '' && $token !== 'change-this-master-token';
}

function is_master_token(string $token): bool
{
    $master = (string)(config()['master_token'] ?? '');
    return $master !== '' && $master !== 'change-this-master-token' && hash_equals($master, $token);
}

function random_api_token(): string
{
    return 'ssa_live_' . bin2hex(random_bytes(24));
}

function random_token_id(): string
{
    return 'tok_' . bin2hex(random_bytes(8));
}

function now_iso(): string
{
    return date(DATE_ATOM);
}

function current_auth(): array
{
    $provided = bearer_token();
    if (is_master_token($provided)) {
        return [
            'type' => 'master',
            'bucket' => '*',
            'permissions' => ['*'],
            'token_id' => 'master',
        ];
    }

    $data = read_buckets();
    foreach ($data['buckets'] as $bucketName => $bucket) {
        foreach (($bucket['tokens'] ?? []) as $token) {
            $hash = (string)($token['hash'] ?? '');
            if ($hash !== '' && password_verify($provided, $hash)) {
                return [
                    'type' => 'bucket',
                    'bucket' => (string)$bucketName,
                    'permissions' => array_values($token['permissions'] ?? []),
                    'token_id' => (string)($token['id'] ?? ''),
                ];
            }
        }
    }

    unauthorized('Invalid token', 'invalid_token');
}

function require_master(): array
{
    $auth = current_auth();
    if (($auth['type'] ?? '') !== 'master') {
        forbidden('This endpoint requires the master token', 'master_required');
    }
    return $auth;
}

function require_permission(string $permission, ?string $requestedBucket = null): array
{
    $auth = current_auth();
    if (($auth['type'] ?? '') === 'master') {
        $bucket = sanitize_segment((string)($requestedBucket ?? ($_GET['bucket'] ?? $_POST['bucket'] ?? '')), '');
        if ($bucket === '') {
            bad_request('Parameter bucket is required when using the master token', 'missing_bucket');
        }
        $auth['bucket'] = $bucket;
        return $auth;
    }

    $permissions = $auth['permissions'] ?? [];
    if (!in_array('*', $permissions, true) && !in_array($permission, $permissions, true)) {
        forbidden('Token does not have permission: ' . $permission, 'permission_denied');
    }

    if ($requestedBucket !== null && $requestedBucket !== '' && $requestedBucket !== $auth['bucket']) {
        forbidden('Token cannot access this bucket', 'bucket_denied');
    }

    return $auth;
}

function request_bucket_from_source(array $source, ?array $auth = null): string
{
    if ($auth !== null && ($auth['type'] ?? '') === 'bucket') {
        return (string)$auth['bucket'];
    }
    $bucket = sanitize_segment((string)($source['bucket'] ?? $source['brand'] ?? ''), '');
    if ($bucket === '') {
        bad_request('Parameter bucket is required', 'missing_bucket');
    }
    return $bucket;
}

function bucket_exists(string $bucket): bool
{
    $data = read_buckets();
    return isset($data['buckets'][$bucket]);
}

function ensure_bucket_exists(string $bucket): void
{
    if (!bucket_exists($bucket)) {
        not_found('Bucket not found', 'bucket_not_found');
    }
}

function safe_storage_path(string $bucket, string $path): string
{
    $root = storage_root();
    $full = $root . DIRECTORY_SEPARATOR . $bucket . DIRECTORY_SEPARATOR . str_replace('/', DIRECTORY_SEPARATOR, $path);
    $normalizedRoot = rtrim(str_replace(['/', '\\'], DIRECTORY_SEPARATOR, $root), DIRECTORY_SEPARATOR) . DIRECTORY_SEPARATOR;
    $normalizedFull = str_replace(['/', '\\'], DIRECTORY_SEPARATOR, $full);

    if (strpos($normalizedFull, $normalizedRoot) !== 0) {
        forbidden('Invalid storage path', 'invalid_path');
    }

    return $full;
}

function base_url(): string
{
    $forwardedProto = strtolower(trim((string)($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '')));
    $https = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
        || (($_SERVER['SERVER_PORT'] ?? '') === '443')
        || $forwardedProto === 'https';

    $scheme = $https ? 'https' : 'http';

    $host = trim((string)(
        $_SERVER['HTTP_X_FORWARDED_HOST']
        ?? $_SERVER['HTTP_HOST']
        ?? $_SERVER['SERVER_NAME']
        ?? 'localhost'
    ));

    if ($host === '') {
        $host = 'localhost';
    }

    if (str_contains($host, ',')) {
        $host = trim(explode(',', $host)[0]);
    }

    return $scheme . '://' . $host;
}

function read_json_body(): array
{
    $raw = file_get_contents('php://input') ?: '';
    if ($raw === '') {
        return [];
    }
    $decoded = json_decode($raw, true);
    return is_array($decoded) ? $decoded : [];
}

function detect_mime(string $file, string $fallback = 'application/octet-stream'): string
{
    if (function_exists('finfo_open')) {
        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        if ($finfo) {
            $mime = finfo_file($finfo, $file) ?: $fallback;
            finfo_close($finfo);
            return $mime;
        }
    }
    return function_exists('mime_content_type') ? (mime_content_type($file) ?: $fallback) : $fallback;
}

function safe_extension_from_name(string $filename, string $default = 'bin'): string
{
    $extension = strtolower((string)pathinfo($filename, PATHINFO_EXTENSION));
    $extension = preg_replace('/[^a-z0-9]+/i', '', $extension) ?: '';
    if ($extension === '' || strlen($extension) > 20) {
        return $default;
    }
    return $extension;
}

function matches_pattern_list(string $value, array $patterns): bool
{
    $value = strtolower(trim($value));
    foreach ($patterns as $pattern) {
        $pattern = strtolower(trim((string)$pattern));
        if ($pattern === '') {
            continue;
        }
        if ($pattern === '*' || $pattern === $value) {
            return true;
        }
        if (str_ends_with($pattern, '/*')) {
            $prefix = substr($pattern, 0, -1);
            if (str_starts_with($value, $prefix)) {
                return true;
            }
        }
    }
    return false;
}

function upload_limit_for_mime(string $mime): int
{
    $globalLimit = (int)(config()['upload_max_size'] ?? 100 * 1024 * 1024);
    $limits = config()['upload_category_limits'] ?? [];

    foreach ($limits as $pattern => $limit) {
        $limit = (int)$limit;
        if ($limit > 0 && matches_pattern_list($mime, [(string)$pattern])) {
            return min($globalLimit, $limit);
        }
    }

    return $globalLimit;
}

function validate_upload_policy(string $originalName, string $mime, int $size): ?array
{
    $cfg = config();
    $extension = safe_extension_from_name($originalName, 'bin');

    if ($size <= 0) {
        return ['error' => 'invalid_size', 'message' => 'Invalid file size'];
    }

    $globalLimit = (int)($cfg['upload_max_size'] ?? 100 * 1024 * 1024);
    if ($globalLimit > 0 && $size > $globalLimit) {
        return ['error' => 'file_too_large', 'message' => 'File exceeds global upload limit'];
    }

    $blockedExtensions = $cfg['upload_blocked_extensions'] ?? [];
    if (in_array($extension, $blockedExtensions, true)) {
        return ['error' => 'extension_blocked', 'message' => 'File extension is blocked: .' . $extension];
    }

    $blockedMimeTypes = $cfg['upload_blocked_mime_types'] ?? [];
    if (matches_pattern_list($mime, $blockedMimeTypes)) {
        return ['error' => 'mime_blocked', 'message' => 'MIME type is blocked: ' . $mime];
    }

    $allowedExtensions = $cfg['upload_allowed_extensions'] ?? [];
    if ($allowedExtensions !== [] && !in_array($extension, $allowedExtensions, true)) {
        return ['error' => 'extension_not_allowed', 'message' => 'File extension is not allowed: .' . $extension];
    }

    $allowedMimeTypes = $cfg['upload_allowed_mime_types'] ?? [];
    if ($allowedMimeTypes !== [] && !matches_pattern_list($mime, $allowedMimeTypes)) {
        return ['error' => 'mime_not_allowed', 'message' => 'MIME type is not allowed: ' . $mime];
    }

    $specificLimit = upload_limit_for_mime($mime);
    if ($specificLimit > 0 && $size > $specificLimit) {
        return ['error' => 'file_too_large_for_type', 'message' => 'File exceeds upload limit for this type'];
    }

    return null;
}

function ensure_index_files(string $bucket, string $path): void
{
    $root = storage_root() . DIRECTORY_SEPARATOR . $bucket;
    if (!is_dir($root)) {
        mkdir($root, 0755, true);
    }
    $index = $root . DIRECTORY_SEPARATOR . 'index.html';
    if (!is_file($index)) {
        file_put_contents($index, '');
    }

    $walk = $root;
    foreach (explode('/', $path) as $part) {
        $walk .= DIRECTORY_SEPARATOR . $part;
        if (!is_dir($walk)) {
            mkdir($walk, 0755, true);
        }
        $index = $walk . DIRECTORY_SEPARATOR . 'index.html';
        if (!is_file($index)) {
            file_put_contents($index, '');
        }
    }
}

function public_file_url(string $bucket, string $path, string $filename): string
{
    return rtrim(base_url(), '/') . '/storage/' . rawurlencode($bucket) . '/' . implode('/', array_map('rawurlencode', explode('/', $path))) . '/' . rawurlencode($filename);
}

function remove_directory(string $dir): void
{
    if (!is_dir($dir)) {
        return;
    }
    $items = new RecursiveIteratorIterator(
        new RecursiveDirectoryIterator($dir, FilesystemIterator::SKIP_DOTS),
        RecursiveIteratorIterator::CHILD_FIRST
    );
    foreach ($items as $item) {
        $item->isDir() ? rmdir($item->getPathname()) : unlink($item->getPathname());
    }
    rmdir($dir);
}
