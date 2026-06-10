<?php

declare(strict_types=1);
require __DIR__ . '/../app/bootstrap.php';

json_out('ok', [
    'community' => [
        'name' => config()['app_name'] ?? 'Simple Storage API',
        'edition' => 'self-hosted',
    ],
    'official_pro_version' => [
        'name' => config()['pro_name'] ?? 'Notreve Storage',
        'url' => config()['pro_url'] ?? 'https://storage.notreve.com.br',
        'features' => [
            'managed online platform',
            'customer dashboard',
            'logical projects',
            'customer quota',
            'signed URLs',
            'versioned API',
            'technical support',
            'bucket plans up to 50 TB',
        ],
    ],
]);
