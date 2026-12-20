<?php
declare(strict_types=1);

/*
 * الإعدادات العامة للمشروع.
 * على الاستضافة أنشئ config/config.local.php وضع بيانات الاتصال فيه.
 * لا ترفع config.local.php إلى GitHub ولا تضع أسراراً في هذا الملف.
 */
$defaults = [
    'app' => [
        'name' => 'Omair Personal Site',
        'base_url' => rtrim((string)(getenv('APP_URL') ?: 'https://example.com'), '/'),
        'timezone' => getenv('APP_TIMEZONE') ?: 'Asia/Aden',
        'debug' => filter_var(getenv('APP_DEBUG') ?: '0', FILTER_VALIDATE_BOOL),
        'session_name' => 'personal_site_admin',
    ],
    'database' => [
        'host' => getenv('DB_HOST') ?: 'localhost',
        'port' => (int)(getenv('DB_PORT') ?: 3306),
        'name' => getenv('DB_NAME') ?: 'database_name',
        'user' => getenv('DB_USER') ?: 'database_user',
        'pass' => getenv('DB_PASS') ?: '',
        'charset' => 'utf8mb4',
    ],
    'security' => [
        'https_only' => true,
        'upload_max_bytes' => 8 * 1024 * 1024,
        'allowed_image_mimes' => ['image/jpeg', 'image/png', 'image/webp', 'image/gif'],
    ],
    'paths' => [
        'root' => dirname(__DIR__),
        'storage' => dirname(__DIR__) . '/storage',
        'cache' => dirname(__DIR__) . '/storage/cache',
        'uploads' => dirname(__DIR__) . '/public/uploads',
    ],
];

$localFile = __DIR__ . '/config.local.php';
$local = is_file($localFile) ? require $localFile : [];

if (!is_array($local)) {
    throw new RuntimeException('ملف config.local.php يجب أن يعيد مصفوفة إعدادات.');
}

return array_replace_recursive($defaults, $local);
