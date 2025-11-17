<?php

declare(strict_types=1);

namespace BlackCat\Recovery\Config;

use BlackCat\Recovery\Plan\RecoveryPlan;
use InvalidArgumentException;

final class RecoveryConfig
{
    /**
     * @param RecoveryPlan[] $plans
     */
    private function __construct(
        private readonly array $plans,
        private readonly string $storageDir
    ) {
    }

    public static function fromFile(string $path): self
    {
        if (!is_file($path)) {
            throw new InvalidArgumentException("Recovery config not found: {$path}");
        }

        $ext = strtolower(pathinfo($path, PATHINFO_EXTENSION));
        $payload = match ($ext) {
            'php' => require $path,
            'json' => json_decode((string) file_get_contents($path), true, flags: JSON_THROW_ON_ERROR),
            'yml', 'yaml' => self::parseYaml($path),
            default => throw new InvalidArgumentException("Unsupported config format: {$ext}"),
        };

        if (!is_array($payload)) {
            throw new InvalidArgumentException("Recovery config must return array: {$path}");
        }

        $payload = self::resolvePlaceholders($payload);

        $plans = [];
        foreach ($payload['plans'] ?? [] as $plan) {
            $plans[] = RecoveryPlan::fromArray($plan);
        }

        return new self(
            $plans,
            (string) ($payload['storage_dir'] ?? __DIR__ . '/../../var')
        );
    }

    /**
     * @return RecoveryPlan[]
     */
    public function plans(): array
    {
        return $this->plans;
    }

    public function storageDir(): string
    {
        return $this->storageDir;
    }

    private static function parseYaml(string $path): array
    {
        if (!function_exists('yaml_parse_file')) {
            throw new InvalidArgumentException('ext-yaml required to parse recovery config');
        }

        $parsed = yaml_parse_file($path);
        if (!is_array($parsed)) {
            throw new InvalidArgumentException("Invalid YAML config: {$path}");
        }

        return $parsed;
    }

    private static function resolvePlaceholders(mixed $value): mixed
    {
        if (is_string($value)) {
            if (preg_match('/^\$\{env:([^}]+)}/', $value, $m)) {
                return getenv($m[1]) ?: '';
            }
            if (preg_match('/^\$\{file:([^}]+)}/', $value, $m)) {
                return is_file($m[1]) ? trim((string) file_get_contents($m[1])) : '';
            }

            return $value;
        }

        if (is_array($value)) {
            $resolved = [];
            foreach ($value as $key => $inner) {
                $resolved[$key] = self::resolvePlaceholders($inner);
            }
            return $resolved;
        }

        return $value;
    }
}
