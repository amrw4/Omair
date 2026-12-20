<?php
declare(strict_types=1);
namespace App\Core;

final class Cache
{
    public function __construct(private string $directory, private int $defaultTtl = 300)
    {
        if (!is_dir($directory)) @mkdir($directory, 0750, true);
    }

    private function path(string $key): string
    {
        return rtrim($this->directory, DIRECTORY_SEPARATOR) . DIRECTORY_SEPARATOR . hash('sha256', $key) . '.cache';
    }

    public function get(string $key, mixed $default = null): mixed
    {
        $path = $this->path($key);
        if (!is_file($path)) return $default;
        $raw = @file_get_contents($path);
        if ($raw === false) return $default;
        $item = @unserialize($raw, ['allowed_classes' => false]);
        if (!is_array($item) || !isset($item['expires']) || $item['expires'] < time()) {
            @unlink($path);
            return $default;
        }
        return $item['value'] ?? $default;
    }

    public function set(string $key, mixed $value, ?int $ttl = null): bool
    {
        $payload = serialize(['expires' => time() + max(1, $ttl ?? $this->defaultTtl), 'value' => $value]);
        return file_put_contents($this->path($key), $payload, LOCK_EX) !== false;
    }

    public function remember(string $key, callable $resolver, ?int $ttl = null): mixed
    {
        $sentinel = new \stdClass();
        $value = $this->get($key, $sentinel);
        if ($value !== $sentinel) return $value;
        $value = $resolver();
        $this->set($key, $value, $ttl);
        return $value;
    }

    public function delete(string $key): void { @unlink($this->path($key)); }

    public function clear(): int
    {
        $count = 0;
        foreach (glob(rtrim($this->directory, '/') . '/*.cache') ?: [] as $file) {
            if (@unlink($file)) $count++;
        }
        return $count;
    }
}
