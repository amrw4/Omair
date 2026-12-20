<?php
declare(strict_types=1);
require_once dirname(__DIR__) . '/app/Helpers/bootstrap.php';
use App\Core\Auth;
use App\Core\Csrf;
use App\Repositories\SettingsRepository;
Auth::requireLogin();
$repo = new SettingsRepository($pdo, $cache);
$notice = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!Csrf::verify($_POST['_csrf'] ?? null)) { http_response_code(419); exit('انتهت صلاحية الطلب.'); }
    $keys = ['site_name','site_tagline','site_bio','site_logo','site_favicon','contact_email','contact_phone','primary_color','secondary_color','font_family','seo_title','seo_description','seo_keywords','seo_robots','pwa_name','pwa_short_name','pwa_theme_color','pwa_background_color'];
    $values = [];
    foreach ($keys as $key) $values[$key] = ['value' => trim((string)($_POST[$key] ?? '')), 'type' => 'string'];
    foreach (['pwa_enabled','pwa_offline_enabled'] as $key) $values[$key] = ['value' => isset($_POST[$key]) ? '1' : '0', 'type' => 'bool'];
    $repo->saveMany($values); $s = $repo->all(true); $notice = 'تم حفظ الإعدادات.';
}
$s = $repo->all(true);
function field_value(array $s, string $key): string { return e($s[$key] ?? ''); }
?><!doctype html><html lang="ar" dir="rtl"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>إعدادات الموقع</title><link rel="stylesheet" href="../public/assets/css/admin.css"></head><body>
<header class="topbar"><a class="brand" href="index.php">لوحة التحكم</a><a href="../public/">عرض الموقع</a></header><main class="dashboard"><h1>إعدادات الموقع</h1><?php if($notice): ?><div class="alert" style="background:#eaf8ef;color:#176b36"><?= e($notice) ?></div><?php endif; ?>
<form class="panel" method="post"><?= Csrf::field() ?><h2>الهوية والمعلومات</h2>
<?php foreach (['site_name'=>'اسم الموقع','site_tagline'=>'العنوان الرئيسي','site_logo'=>'مسار الشعار','site_favicon'=>'مسار الأيقونة','contact_email'=>'البريد الإلكتروني','contact_phone'=>'رقم الهاتف','font_family'=>'الخط','primary_color'=>'اللون الأساسي','secondary_color'=>'اللون الثانوي'] as $key=>$label): ?><label><?= e($label) ?><input name="<?= e($key) ?>" value="<?= field_value($s,$key) ?>" maxlength="500"></label><?php endforeach; ?>
<label>نبذة عني<textarea name="site_bio" rows="5"><?= field_value($s,'site_bio') ?></textarea></label><h2>SEO</h2>
<?php foreach (['seo_title'=>'عنوان محركات البحث','seo_description'=>'وصف محركات البحث','seo_keywords'=>'الكلمات المفتاحية','seo_robots'=>'تعليمات الفهرسة'] as $key=>$label): ?><label><?= e($label) ?><textarea name="<?= e($key) ?>" rows="2"><?= field_value($s,$key) ?></textarea></label><?php endforeach; ?>
<h2>تطبيق PWA</h2><?php foreach (['pwa_name'=>'اسم التطبيق','pwa_short_name'=>'الاسم المختصر','pwa_theme_color'=>'لون الثيم','pwa_background_color'=>'لون الخلفية'] as $key=>$label): ?><label><?= e($label) ?><input name="<?= e($key) ?>" value="<?= field_value($s,$key) ?>"></label><?php endforeach; ?>
<label class="check"><input type="checkbox" name="pwa_enabled" value="1" <?= !empty($s['pwa_enabled'])?'checked':'' ?>> تفعيل PWA</label><label class="check"><input type="checkbox" name="pwa_offline_enabled" value="1" <?= !empty($s['pwa_offline_enabled'])?'checked':'' ?>> تفعيل وضع عدم الاتصال</label><button type="submit">حفظ الإعدادات</button></form></main>
<style>.panel label{display:block;margin:14px 0;font-weight:700}.panel input:not([type=checkbox]),.panel textarea{display:block;width:100%;margin-top:6px;padding:11px;border:1px solid #d7dce5;border-radius:8px;font:inherit}.panel button{background:#2563eb;color:white;border:0;border-radius:9px;padding:12px 22px;font:inherit}.panel .check{display:flex;gap:10px;align-items:center}</style></body></html>