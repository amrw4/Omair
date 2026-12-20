<?php
declare(strict_types=1);

if (!function_exists('e')) {
    function e(mixed $value): string
    {
        return htmlspecialchars((string)($value ?? ''), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    }
}
if (!function_exists('url')) {
    function url(string $path = ''): string
    {
        global $config;
        return rtrim((string)($config['app']['base_url'] ?? ''), '/') . '/' . ltrim($path, '/');
    }
}
if (!function_exists('asset')) {
    function asset(string $path): string
    {
        return url('assets/' . ltrim($path, '/'));
    }
}
if (!function_exists('setting')) {
    function setting(string $key, mixed $default = ''): mixed
    {
        global $settings;
        return is_array($settings ?? null) ? ($settings[$key] ?? $default) : $default;
    }
}
if (!function_exists('redirect')) {
    function redirect(string $path, int $status = 302): never
    {
        header('Location: ' . (preg_match('~^https?://~i', $path) ? $path : url($path)), true, $status);
        exit;
    }
}
if (!function_exists('request_is_post')) {
    function request_is_post(): bool { return strtoupper($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST'; }
}
