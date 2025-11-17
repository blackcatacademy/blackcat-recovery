<?php

declare(strict_types=1);

return [
    'storage_dir' => __DIR__ . '/../var',
    'plans' => [
        [
            'id' => 'postgres-failover',
            'name' => 'Postgres Cross-Region Failover',
            'rto' => '30m',
            'rpo' => '5m',
            'dependencies' => ['blackcat-database', 'blackcat-deployer'],
            'steps' => [
                ['id' => 'promote-standby', 'description' => 'Promote standby in secondary region'],
                ['id' => 'update-dns', 'description' => 'Update DNS/connection strings'],
                ['id' => 'smoke-tests', 'description' => 'Run application smoke tests'],
            ],
        ],
        [
            'id' => 'object-store-restore',
            'name' => 'Object Store Restore (S3 → GCS)',
            'rto' => '2h',
            'rpo' => '15m',
            'dependencies' => ['blackcat-storage'],
            'steps' => [
                ['id' => 'hydrate', 'description' => 'Restore latest snapshot to standby bucket'],
                ['id' => 'switch', 'description' => 'Point workloads to restored bucket'],
            ],
        ],
    ],
];
