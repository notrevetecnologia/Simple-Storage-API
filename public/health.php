<?php

declare(strict_types=1);
require __DIR__ . '/../app/bootstrap.php';

json_out('ok', [
    'app' => config()['app_name'] ?? 'Simple Storage API',
    'master_token_configured' => master_token_configured(),
    'storage_writable' => is_writable(storage_root()),
    'data_writable' => is_writable(data_root()),
]);
