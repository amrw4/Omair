<?php
declare(strict_types=1);
require_once dirname(__DIR__) . '/app/Helpers/bootstrap.php';
use App\Core\Auth; use App\Core\Csrf;
Auth::requireLogin();
$error=''; $notice='';
if ($_SERVER['REQUEST_METHOD']==='POST') {
 if (!Csrf::verify($_POST['_csrf']??null)) { http_response_code(419); exit('انتهت صلاحية الطلب.'); }
 $action=(string)($_POST['action']??'');
 if ($action==='delete') {
  $stmt=$pdo->prepare('DELETE FROM services WHERE id=:id'); $stmt->execute(['id'=>(int)($_POST['id']??0)]); $notice='تم حذف الخدمة.';
 } elseif ($action==='save') {
  $id=(int)($_POST['id']??0); $title=trim((string)($_POST['title']??'')); $description=trim((string)($_POST['description']??'')); $icon=trim((string)($_POST['icon']??'')); $category=trim((string)($_POST['category']??'service')); $sort=(int)($_POST['sort_order']??0); $visible=isset($_POST['is_visible'])?1:0;
  if ($title==='') $error='عنوان الخدمة مطلوب.';
  elseif (mb_strlen($title)>190 || mb_strlen($category)>80 || mb_strlen($icon)>100) $error='تجاوز أحد الحقول الحد المسموح.';
  else {
   if ($id>0) $stmt=$pdo->prepare('UPDATE services SET title=:t,description=:d,icon=:i,category=:c,sort_order=:s,is_visible=:v WHERE id=:id');
   else $stmt=$pdo->prepare('INSERT INTO services(title,description,icon,category,sort_order,is_visible) VALUES(:t,:d,:i,:c,:s,:v)');
   $stmt->execute(['t'=>$title,'d'=>$description,'i'=>$icon,'c'=>$category?:'service','s'=>$sort,'v'=>$visible]+($id>0?['id'=>$id]:[]));
   $cache->delete('content.services.0'); $cache->delete('content.services.1'); $notice='تم حفظ الخدمة.';
  }
 }
}
$edit=null; if (isset($_GET['edit'])) { $st=$pdo->prepare('SELECT * FROM services WHERE id=?');$st->execute([(int)$_GET['edit']]);$edit=$st->fetch()?:null; }
$rows=$pdo->query('SELECT * FROM services ORDER BY sort_order,id DESC')->fetchAll();
?><!doctype html><html lang="ar" dir="rtl"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>إدارة الخدمات</title><link rel="stylesheet" href="../public/assets/css/admin.css"></head><body><header class="topbar"><a class="brand" href="index.php">لوحة التحكم</a><a href="../public/">عرض الموقع</a></header><main class="dashboard"><h1>إدارة الخدمات</h1><?php if($error):?><div class="alert"><?=e($error)?></div><?php endif;?><?php if($notice):?><div class="alert"><?=e($notice)?></div><?php endif;?>
<form class="panel" method="post"><?=Csrf::field()?><input type="hidden" name="action" value="save"><input type="hidden" name="id" value="<?=e($edit['id']??0)?>"><h2><?= $edit?'تعديل الخدمة':'إضافة خدمة' ?></h2>
<label>عنوان الخدمة<input name="title" required maxlength="190" value="<?=e($edit['title']??'')?>"></label><label>الوصف<textarea name="description" rows="4"><?=e($edit['description']??'')?></textarea></label><label>الأيقونة (اسم رمزي)<input name="icon" maxlength="100" value="<?=e($edit['icon']??'')?>"></label><label>التصنيف<input name="category" maxlength="80" value="<?=e($edit['category']??'service')?>"></label><label>ترتيب العرض<input type="number" name="sort_order" value="<?=e($edit['sort_order']??0)?>"></label><label><input type="checkbox" name="is_visible" value="1" <?=!isset($edit['is_visible'])||$edit['is_visible']?'checked':''?>> ظاهرة للزوار</label><button type="submit">حفظ</button></form>
<section class="panel"><h2>الخدمات الحالية</h2><?php foreach($rows as $row):?><div class="admin-row"><div><strong><?=e($row['title'])?></strong><p><?=e($row['category'])?> · <?= $row['is_visible']?'ظاهرة':'مخفية' ?></p></div><a href="?edit=<?=(int)$row['id']?>">تعديل</a><form method="post" onsubmit="return confirm('حذف هذه الخدمة؟')"><?=Csrf::field()?><input type="hidden" name="action" value="delete"><input type="hidden" name="id" value="<?=(int)$row['id']?>"><button class="danger">حذف</button></form></div><?php endforeach;?></section></main><style>.panel{margin:20px 0;padding:22px}.panel label{display:block;margin:12px 0}.panel input:not([type=checkbox]),.panel textarea{display:block;width:100%;padding:10px;margin-top:5px;border:1px solid #d7dce5;border-radius:8px;font:inherit}.panel button,.admin-row button{padding:10px 18px;border:0;border-radius:8px;background:#2563eb;color:#fff}.admin-row{display:flex;align-items:center;justify-content:space-between;gap:12px;padding:12px;border-bottom:1px solid #eee}.admin-row p{margin:2px;color:#667085}.danger{background:#b42318!important}</style></body></html>