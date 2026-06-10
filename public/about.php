<?php

declare(strict_types=1);
require __DIR__ . '/../app/bootstrap.php';

json_out('ok', [
    'name' => config()['app_name'] ?? 'Simple Storage API',
    'edition' => 'community',
    'type' => 'self-hosted',
    'features' => [
        'master token',
        'buckets',
        'bucket tokens',
        'upload',
        'file listing',
        'file deletion',
        'browser test page',
        'docker support',
    ],
]);
