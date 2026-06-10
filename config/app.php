<?php

$csv = static function (?string $value, array $default = []): array {
    if ($value === null || trim($value) === '') {
        return $default;
    }

    $items = array_map('trim', explode(',', $value));
    $items = array_filter($items, static fn ($item) => $item !== '');
    $items = array_map(static fn ($item) => strtolower($item), $items);

    return array_values(array_unique($items));
};

$int = static function (string $name, int $default): int {
    $value = getenv($name);
    if ($value === false || trim($value) === '') {
        return $default;
    }
    return max(0, (int)$value);
};

$bool = static function (string $name, bool $default): bool {
    $value = getenv($name);
    if ($value === false || trim($value) === '') {
        return $default;
    }
    return in_array(strtolower((string)$value), ['1', 'true', 'yes', 'on'], true);
};

return [
    'app_name' => getenv('APP_NAME') ?: 'Simple Storage API',
    'timezone' => getenv('APP_TIMEZONE') ?: 'UTC',
    'master_token' => getenv('APP_MASTER_TOKEN') ?: 'change-this-master-token',
    // Local storage is created automatically under ./storage.
    // Docker Compose persists this directory with a volume.
    'storage_root' => (__DIR__ . '/../storage/files'),
    'data_root' => (__DIR__ . '/../storage/data'),

    // Upload policy: accept everything by default, with a security blocklist and size limits.
    'upload_max_size' => $int('UPLOAD_MAX_SIZE', 100 * 1024 * 1024),
    'upload_allowed_extensions' => $csv(getenv('UPLOAD_ALLOWED_EXTENSIONS') ?: ''),
    'upload_blocked_extensions' => $csv(getenv('UPLOAD_BLOCKED_EXTENSIONS') ?: '', [
        'php', 'phtml', 'phar', 'htaccess', 'exe', 'sh', 'bash', 'bat', 'cmd', 'com', 'scr', 'msi', 'dll', 'so', 'jar'
    ]),
    'upload_allowed_mime_types' => $csv(getenv('UPLOAD_ALLOWED_MIME_TYPES') ?: ''),
    'upload_blocked_mime_types' => $csv(getenv('UPLOAD_BLOCKED_MIME_TYPES') ?: '', [
        'text/x-php', 'application/x-httpd-php', 'application/x-msdownload', 'application/x-msdos-program'
    ]),
    'upload_category_limits' => [
        'image/*' => $int('UPLOAD_MAX_IMAGE_SIZE', 10 * 1024 * 1024),
        'video/*' => $int('UPLOAD_MAX_VIDEO_SIZE', 500 * 1024 * 1024),
        'audio/*' => $int('UPLOAD_MAX_AUDIO_SIZE', 100 * 1024 * 1024),
        'application/pdf' => $int('UPLOAD_MAX_DOCUMENT_SIZE', 50 * 1024 * 1024),
        'application/zip' => $int('UPLOAD_MAX_ARCHIVE_SIZE', 500 * 1024 * 1024),
        'application/x-zip-compressed' => $int('UPLOAD_MAX_ARCHIVE_SIZE', 500 * 1024 * 1024),
    ],

    'pro_link_enabled' => $bool('APP_PRO_LINK_ENABLED', true),
    'pro_name' => getenv('APP_PRO_NAME') ?: 'Notreve Storage',
    'pro_url' => getenv('APP_PRO_URL') ?: 'https://storage.notreve.com.br',
];
