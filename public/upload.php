<?php

declare(strict_types=1);
require __DIR__ . '/../app/bootstrap.php';

if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
    json_out('error', ['error' => 'method_not_allowed', 'message' => 'Use POST multipart/form-data'], 405);
}

$auth = require_permission('upload', sanitize_segment((string)($_POST['bucket'] ?? $_GET['bucket'] ?? ''), ''));
$bucket = request_bucket_from_source($_POST + $_GET, $auth);
ensure_bucket_exists($bucket);
$path = sanitize_path((string)($_POST['folder'] ?? $_POST['path'] ?? $_GET['folder'] ?? $_GET['path'] ?? 'default'), 'default');

if (empty($_FILES)) {
    bad_request('No file received. Use field file or files[]', 'no_files');
}

$files = [];
if (isset($_FILES['files'])) {
    if (is_array($_FILES['files']['name'])) {
        foreach ($_FILES['files']['name'] as $i => $name) {
            $files[] = [
                'name' => $_FILES['files']['name'][$i] ?? '',
                'type' => $_FILES['files']['type'][$i] ?? '',
                'tmp_name' => $_FILES['files']['tmp_name'][$i] ?? '',
                'error' => $_FILES['files']['error'][$i] ?? UPLOAD_ERR_NO_FILE,
                'size' => $_FILES['files']['size'][$i] ?? 0,
                'index' => $i,
            ];
        }
    } else {
        $one = $_FILES['files'];
        $one['index'] = 0;
        $files[] = $one;
    }
} elseif (isset($_FILES['file'])) {
    $one = $_FILES['file'];
    $one['index'] = 0;
    $files[] = $one;
} else {
    $one = reset($_FILES);
    $one['index'] = 0;
    $files[] = $one;
}

$globalName = sanitize_filename_base((string)($_POST['filename'] ?? $_GET['filename'] ?? ''));
$namesByIndex = $_POST['filenames'] ?? $_POST['names'] ?? [];

$baseDir = safe_storage_path($bucket, $path);
ensure_index_files($bucket, $path);
$results = [];

foreach ($files as $file) {
    $index = (int)($file['index'] ?? 0);
    $original = (string)($file['name'] ?? '');
    $tmp = (string)($file['tmp_name'] ?? '');
    $error = (int)($file['error'] ?? UPLOAD_ERR_NO_FILE);
    $size = (int)($file['size'] ?? 0);

    if ($error !== UPLOAD_ERR_OK) {
        $results[] = ['status' => 'error', 'original_name' => $original, 'error' => 'upload_error', 'message' => 'Upload error: ' . $error];
        continue;
    }
    if (!is_uploaded_file($tmp)) {
        $results[] = ['status' => 'error', 'original_name' => $original, 'error' => 'invalid_file', 'message' => 'Invalid uploaded file'];
        continue;
    }

    $mime = detect_mime($tmp, (string)($file['type'] ?? 'application/octet-stream'));
    $extension = safe_extension_from_name($original, 'bin');
    $policyError = validate_upload_policy($original, $mime, $size);
    if ($policyError !== null) {
        $results[] = ['status' => 'error', 'original_name' => $original] + $policyError;
        continue;
    }

    $name = '';
    if (is_array($namesByIndex) && array_key_exists($index, $namesByIndex)) {
        $name = sanitize_filename_base((string)$namesByIndex[$index]);
    }
    if ($name === '' && $globalName !== '') {
        $name = $globalName;
    }

    $generated = false;
    if ($name === '') {
        $name = hash('sha256', hash_file('sha256', $tmp) . '|' . bin2hex(random_bytes(8)) . '|' . microtime(true));
        $generated = true;
    }

    $filename = $name . '.' . $extension;
    $destination = $baseDir . DIRECTORY_SEPARATOR . $filename;
    $counter = 1;
    while (is_file($destination)) {
        $filename = $name . '_' . $counter . '.' . $extension;
        $destination = $baseDir . DIRECTORY_SEPARATOR . $filename;
        $counter++;
    }

    if (!move_uploaded_file($tmp, $destination)) {
        $results[] = ['status' => 'error', 'original_name' => $original, 'error' => 'move_failed', 'message' => 'Could not move uploaded file'];
        continue;
    }

    $results[] = [
        'status' => 'ok',
        'original_name' => $original,
        'mime' => $mime,
        'size' => $size,
        'filename' => $filename,
        'generated_name' => $generated,
        'url' => public_file_url($bucket, $path, $filename),
    ];
}

json_out('ok', [
    'bucket' => $bucket,
    'path' => $path,
    'files' => $results,
]);
