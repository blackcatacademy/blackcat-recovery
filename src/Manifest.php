<?php

declare(strict_types=1);

namespace BlackCat\Recovery;

/**
 * Auto-generated descriptor stub to anchor blackcat-recovery source tree.
 * Populate orchestrators/services per docs/ROADMAP.md.
 */
final class Manifest
{
    public const REPOSITORY = 'blackcat-recovery';

    public static function describe(): array
    {
        return [
            'repository' => self::REPOSITORY,
            'role' => 'Disaster recovery planning.',
            'integrations' => 'Backup/restore, cross-region failover scripts leveraging orchestrator/deployer.',
            'status' => 'bootstrap',
        ];
    }
}
