<?php

declare(strict_types=1);

namespace BlackCat\Recovery\Telemetry;

final class RecoveryMetrics
{
    /**
     * @var array<string,int>
     */
    private array $counters = [];

    public function increment(string $name, int $value = 1): void
    {
        $this->counters[$name] = ($this->counters[$name] ?? 0) + $value;
    }

    /**
     * @return array<string,int>
     */
    public function export(): array
    {
        return $this->counters;
    }
}
