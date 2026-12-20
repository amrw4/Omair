<?php
declare(strict_types=1);

/*
 * انسخ هذا الملف على الاستضافة إلى:
 * config/config.local.php
 *
 * ثم استبدل القيم ببيانات قاعدة بياناتك بعد تغيير كلمة المرور المكشوفة.
 * لا ترفع config.local.php إلى GitHub.
 */
return [
    'app' => [
        'base_url' => 'https://YOUR-DOMAIN.example',
        'debug' => false,
    ],
    'database' => [
        'host' => 'YOUR_INFINITYFREE_MYSQL_HOST',
        'port' => 3306,
        'name' => 'YOUR_DATABASE_NAME',
        'user' => 'YOUR_DATABASE_USERNAME',
        'pass' => 'PUT_YOUR_NEW_DATABASE_PASSWORD_HERE',
        'charset' => 'utf8mb4',
    ],
];
