<?php
declare(strict_types=1);
namespace App\Repositories;

use App\Core\Cache;
use PDO;

final class SettingsRepository
{
    public function __construct(private PDO $pdo, private Cache $cache) {}

    public function all(bool $fresh = false): array
    {
        $load = function (): array {
            $rows = $this->pdo->query('SELECT setting_key, setting_value, value_type FROM site_settings')->fetchAll();
            $settings = [];
            foreach ($rows as $row) {
                $value = $row['setting_value'];
                $settings[$row['setting_key']] = match ($row['value_type']) {
                    'bool' => filter_var($value, FILTER_VALIDATE_BOOL),
                    'int' => (int)$value,
                    'float' => (float)$value,
                    'json' => json_decode((string)$value, true) ?? [],
                    default => $value,
                };
            }
            return $settings;
        };
        return $fresh ? $load() : $this->cache->remember('settings.all', $load, 300);
    }

    public function get(string $key, mixed $default = null): mixed
    {
        return $this->all()[$key] ?? $default;
    }

    public function saveMany(array $values): void
    {
        $stmt = $this->pdo->prepare(
            'INSERT INTO site_settings (setting_key, setting_value, value_type) VALUES (:k,:v,:t)
             ON DUPLICATE KEY UPDATE setting_value = VALUES(setting_value), value_type = VALUES(value_type)'
        );
        foreach ($values as $key => $item) {
            if (!is_array($item) || !isset($item['value'])) continue;
            $stmt->execute(['k' => (string)$key, 'v' => is_scalar($item['value']) ? (string)$item['value'] : json_encode($item['value'], JSON_UNESCAPED_UNICODE), 't' => $item['type'] ?? 'string']);
        }
        $this->cache->delete('settings.all');
    }
}
