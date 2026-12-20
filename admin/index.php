<?php
declare(strict_types=1);
require_once dirname(__DIR__) . '/app/Helpers/bootstrap.php';

use App\Core\Auth;
use App\Repositories\MessageRepository;

Auth::requireLogin();
$messages = new MessageRepository($pdo);
$counts = [
    'services' => (int)$pdo->query('SELECT COUNT(*) FROM services')->fetchColumn(),
    'portfolio' => (int)$pdo->query('SELECT COUNT(*) FROM portfolio')->fetchColumn(),
    'pages' => (int)$pdo->query('SELECT COUNT(*) FROM pages')->fetchColumn(),
    'messages' => $messages->unreadCount(),
];
?><!doctype html><html lang="ar" dir="rtl"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>لوحة التحكم</title><link rel="stylesheet" href="../public/assets/css/admin.css"></head><body>
<header class="topbar"><a class="brand" href="index.php">إدارة الموقع</a><form method="post" action="logout.php"><?= \App\Core\Csrf::field() ?><button class="secondary">تسجيل الخروج</button></form></header>
<main class="dashboard"><p class="eyebrow">نظرة عامة</p><h1>مرحباً، <?= e($_SESSION['admin_name'] ?? 'المدير') ?></h1><p class="muted">ملخص سريع لمحتوى موقعك.</p>
<section class="stats">
<?php foreach (['services'=>'الخدمات','portfolio'=>'أعمال المعرض','pages'=>'الصفحات','messages'=>'رسائل جديدة'] as $key=>$label): ?>
<article class="stat"><span><?= e($label) ?></span><strong><?= number_format($counts[$key]) ?></strong></article>
<?php endforeach; ?></section>
<section class="panel"><h2>أقسام الإدارة</h2><div class="quick-links">
<a href="settings.php">إعدادات الموقع</a><a href="portfolio.php">معرض الأعمال</a><a href="services.php">الخدمات</a><a href="messages.php">رسائل التواصل</a><a href="links.php">الروابط الاجتماعية</a><a href="pages.php">الصفحات</a><a href="media.php">مكتبة الوسائط</a>
</div><p class="muted">سيتم تفعيل صفحات إدارة المحتوى تباعاً ضمن مراحل البناء.</p></section>
</main></body></html>
