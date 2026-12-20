<?php
declare(strict_types=1);
namespace App\Core;

final class Validator
{
    public static function required(mixed $value): bool { return is_string($value) ? trim($value) !== '' : $value !== null; }
    public static function email(string $value): bool { return filter_var($value, FILTER_VALIDATE_EMAIL) !== false; }
    public static function url(string $value): bool { return filter_var($value, FILTER_VALIDATE_URL) !== false && in_array(parse_url($value, PHP_URL_SCHEME), ['http','https'], true); }
    public static function max(string $value, int $length): bool { return mb_strlen($value) <= $length; }
    public static function enum(string $value, array $allowed): bool { return in_array($value, $allowed, true); }
}
