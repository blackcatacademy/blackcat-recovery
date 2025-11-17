<?php

declare(strict_types=1);

namespace BlackCat\Recovery\Plan;

use InvalidArgumentException;

final class RecoveryPlan
{
    /**
     * @param array<int,array<string,mixed>> $steps
     */
    private function __construct(
        private readonly string $id,
        private readonly string $name,
        private readonly array $steps,
        private readonly array $dependencies,
        private readonly string $rto,
        private readonly string $rpo
    ) {
    }

    /**
     * @param array<string,mixed> $payload
     */
    public static function fromArray(array $payload): self
    {
        foreach (['id', 'name', 'steps'] as $field) {
            if (!isset($payload[$field])) {
                throw new InvalidArgumentException("Recovery plan missing {$field}");
            }
        }

        return new self(
            (string) $payload['id'],
            (string) $payload['name'],
            array_values($payload['steps']),
            array_map('strval', $payload['dependencies'] ?? []),
            (string) ($payload['rto'] ?? '1h'),
            (string) ($payload['rpo'] ?? '15m')
        );
    }

    public function id(): string
    {
        return $this->id;
    }

    public function name(): string
    {
        return $this->name;
    }

    /**
     * @return array<int,array<string,mixed>>
     */
    public function steps(): array
    {
        return $this->steps;
    }

    /**
     * @return string[]
     */
    public function dependencies(): array
    {
        return $this->dependencies;
    }

    public function rto(): string
    {
        return $this->rto;
    }

    public function rpo(): string
    {
        return $this->rpo;
    }
}
