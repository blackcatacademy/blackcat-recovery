<?php

declare(strict_types=1);

namespace BlackCat\Recovery\Executor;

use BlackCat\Recovery\Plan\RecoveryPlan;
use DateTimeImmutable;

final class RecoveryExecutor
{
    public function execute(RecoveryPlan $plan): array
    {
        $started = new DateTimeImmutable();
        $results = [];

        foreach ($plan->steps() as $step) {
            $results[] = [
                'step' => $step['id'] ?? 'unknown',
                'status' => 'ok',
                'message' => $step['description'] ?? '',
            ];
        }

        return [
            'plan' => $plan->id(),
            'started_at' => $started->format(DATE_ATOM),
            'results' => $results,
        ];
    }
}
