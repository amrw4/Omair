<?php
declare(strict_types=1);
require_once dirname(__DIR__) . '/app/Helpers/bootstrap.php';

use App\Core\Auth;
use App\Core\Csrf;

if (Auth::check()) { header('Location: index.php'); exit; }
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!Csrf::verify($_POST['_csrf'] ?? null)) {
        $error = 'انتهت صلاحية الطلب. أعد تحميل الصفحة وحاول مجدداً.';
    } else {
        $username = trim((string)($_POST['username'] ?? ''));
        $password = (string)($_POST['password'] ?? '');
        if ($username !== '' && $password !== '' && Auth::attempt($pdo, $username, $password)) {
            header('Location: index.php', true, 303); exit;
        }
        $error = 'بيانات الدخول غير صحيحة أو الحساب غير نشط.';
    }
}
?><!doctype html>
<html lang="ar" dir="rtl"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>دخول لوحة التحكم</title><link rel="stylesheet" href="../public/assets/css/admin.css"></head>
<body class="auth-page"><main class="auth-card"><p class="eyebrow">لوحة الإدارة</p><h1>تسجيل الدخول</h1>
<?php if ($error): ?><div class="alert"><?= e($error) ?></div><?php endif; ?>
<form method="post" autocomplete="on"><?= Csrf::field() ?>
<label>اسم المستخدم أو البريد الإلكتروني<input name="username" required maxlength="190" autocomplete="username"></label>
<label>كلمة المرور<input type="password" name="password" required autocomplete="current-password"></label>
<button type="submit">دخول آمن</button></form><a href="../public/">العودة إلى الموقع</a></main></body></html>
