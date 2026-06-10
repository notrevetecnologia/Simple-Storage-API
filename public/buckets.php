<?php

declare(strict_types=1);
require __DIR__ . '/../app/bootstrap.php';

$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
$path = trim((string)($_GET['_path'] ?? ''), '/');
$parts = $path === '' ? [] : explode('/', $path);

require_master();
$data = read_buckets();

if ($method === 'GET' && count($parts) === 0) {
    $items = [];
    foreach ($data['buckets'] as $name => $bucket) {
        $items[] = [
            'name' => $name,
            'created_at' => $bucket['created_at'] ?? null,
            'max_size' => $bucket['max_size'] ?? null,
            'tokens_count' => count($bucket['tokens'] ?? []),
        ];
    }
    json_out('ok', ['items' => $items]);
}

if ($method === 'POST' && count($parts) === 0) {
    $body = read_json_body() + $_POST;
    $name = sanitize_segment((string)($body['name'] ?? $body['bucket'] ?? ''), '');
    if ($name === '') {
        bad_request('Bucket name is required', 'missing_bucket_name');
    }
    if (isset($data['buckets'][$name])) {
        bad_request('Bucket already exists', 'bucket_exists');
    }

    $permissions = $body['permissions'] ?? ['upload', 'list', 'read', 'delete'];
    if (is_string($permissions)) {
        $permissions = array_filter(array_map('trim', explode(',', $permissions)));
    }
    $valid = ['upload', 'list', 'read', 'delete'];
    $permissions = array_values(array_intersect($permissions, $valid));
    if (!$permissions) {
        $permissions = ['upload', 'list', 'read', 'delete'];
    }

    $plainToken = random_api_token();
    $tokenId = random_token_id();
    $data['buckets'][$name] = [
        'name' => $name,
        'created_at' => now_iso(),
        'max_size' => isset($body['max_size']) ? max(0, (int)$body['max_size']) : null,
        'tokens' => [[
            'id' => $tokenId,
            'name' => (string)($body['token_name'] ?? 'Default token'),
            'hash' => password_hash($plainToken, PASSWORD_DEFAULT),
            'permissions' => $permissions,
            'created_at' => now_iso(),
        ]],
    ];
    write_buckets($data);
    ensure_index_files($name, 'default');

    json_out('ok', [
        'message' => 'Bucket created successfully. Save this token now; it will not be shown again.',
        'data' => [
            'bucket' => $name,
            'token_id' => $tokenId,
            'token' => $plainToken,
            'permissions' => $permissions,
        ],
    ], 201);
}

if (count($parts) >= 1) {
    $bucketName = sanitize_segment($parts[0], '');
    if ($bucketName === '') {
        bad_request('Invalid bucket name', 'invalid_bucket');
    }

    if (!isset($data['buckets'][$bucketName])) {
        not_found('Bucket not found', 'bucket_not_found');
    }

    if ($method === 'GET' && count($parts) === 1) {
        $bucket = $data['buckets'][$bucketName];
        $tokens = [];
        foreach (($bucket['tokens'] ?? []) as $token) {
            $tokens[] = [
                'id' => $token['id'] ?? null,
                'name' => $token['name'] ?? null,
                'permissions' => $token['permissions'] ?? [],
                'created_at' => $token['created_at'] ?? null,
            ];
        }
        unset($bucket['tokens']);
        $bucket['tokens'] = $tokens;
        json_out('ok', ['data' => $bucket]);
    }

    if ($method === 'DELETE' && count($parts) === 1) {
        unset($data['buckets'][$bucketName]);
        write_buckets($data);
        if (isset($_GET['delete_files']) && in_array((string)$_GET['delete_files'], ['1', 'true', 'yes'], true)) {
            remove_directory(storage_root() . DIRECTORY_SEPARATOR . $bucketName);
        }
        json_out('ok', ['message' => 'Bucket deleted successfully', 'bucket' => $bucketName]);
    }

    if (($parts[1] ?? '') === 'tokens') {
        if ($method === 'GET' && count($parts) === 2) {
            $tokens = [];
            foreach (($data['buckets'][$bucketName]['tokens'] ?? []) as $token) {
                $tokens[] = [
                    'id' => $token['id'] ?? null,
                    'name' => $token['name'] ?? null,
                    'permissions' => $token['permissions'] ?? [],
                    'created_at' => $token['created_at'] ?? null,
                ];
            }
            json_out('ok', ['bucket' => $bucketName, 'items' => $tokens]);
        }

        if ($method === 'POST' && count($parts) === 2) {
            $body = read_json_body() + $_POST;
            $permissions = $body['permissions'] ?? ['upload', 'list', 'read', 'delete'];
            if (is_string($permissions)) {
                $permissions = array_filter(array_map('trim', explode(',', $permissions)));
            }
            $valid = ['upload', 'list', 'read', 'delete'];
            $permissions = array_values(array_intersect($permissions, $valid));
            if (!$permissions) {
                $permissions = ['upload', 'list', 'read', 'delete'];
            }

            $plainToken = random_api_token();
            $tokenId = random_token_id();
            $data['buckets'][$bucketName]['tokens'][] = [
                'id' => $tokenId,
                'name' => (string)($body['name'] ?? 'Generated token'),
                'hash' => password_hash($plainToken, PASSWORD_DEFAULT),
                'permissions' => $permissions,
                'created_at' => now_iso(),
            ];
            write_buckets($data);
            json_out('ok', [
                'message' => 'Token created successfully. Save this token now; it will not be shown again.',
                'data' => [
                    'bucket' => $bucketName,
                    'token_id' => $tokenId,
                    'token' => $plainToken,
                    'permissions' => $permissions,
                ],
            ], 201);
        }

        if ($method === 'DELETE' && count($parts) === 3) {
            $tokenId = $parts[2];
            $tokens = $data['buckets'][$bucketName]['tokens'] ?? [];
            $newTokens = array_values(array_filter($tokens, static fn ($token) => ($token['id'] ?? '') !== $tokenId));
            if (count($newTokens) === count($tokens)) {
                not_found('Token not found', 'token_not_found');
            }
            $data['buckets'][$bucketName]['tokens'] = $newTokens;
            write_buckets($data);
            json_out('ok', ['message' => 'Token revoked successfully', 'bucket' => $bucketName, 'token_id' => $tokenId]);
        }
    }
}

json_out('error', ['error' => 'not_found', 'message' => 'Endpoint not found'], 404);
