<?php
declare(strict_types=1);
require_once dirname(__DIR__) . '/app/Helpers/bootstrap.php';
use App\Core\Auth;use App\Core\Csrf;
Auth::requireLogin();
$notice='';$error='';
if($_SERVER['REQUEST_METHOD']==='POST'){
 if(!Csrf::verify($_POST['_csrf']??null)){http_response_code(419);exit('انتهت صلاحية الطلب.');}
 $file=$_FILES['image']??null;
 if(!$file||!isset($file['error'])||$file['error']!==UPLOAD_ERR_OK)$error='اختر صورة صالحة للرفع.';
 elseif($file['size']<1||$file['size']>(int)$config['security']['upload_max_bytes'])$error='حجم الملف غير مسموح.';
 else{
  $tmp=(string)$file['tmp_name'];$finfo=new finfo(FILEINFO_MIME_TYPE);$mime=$finfo->file($tmp);
  $allowed=['image/jpeg'=>'jpg','image/png'=>'png','image/webp'=>'webp','image/gif'=>'gif'];
  $info=@getimagesize($tmp);
  if(!isset($allowed[$mime])||$info===false)$error='يسمح برفع صور JPG وPNG وWEBP وGIF فقط.';
  else{
   $dir=$config['paths']['uploads'];if(!is_dir($dir)&&!mkdir($dir,0755,true)&&!is_dir($dir))$error='تعذر إنشاء مجلد الرفع.';
   else{$stored=bin2hex(random_bytes(16)).'.'.$allowed[$mime];$target=$dir.'/'.$stored;
    if(!move_uploaded_file($tmp,$target))$error='تعذر حفظ الصورة على الخادم.';
    else{$relative='uploads/'.$stored;$st=$pdo->prepare('INSERT INTO media(original_name,stored_name,file_path,mime_type,file_size,width,height,alt_text,uploaded_by) VALUES(:o,:s,:p,:m,:z,:w,:h,:a,:u)');$st->execute(['o'=>mb_substr(basename((string)$file['name']),0,255),'s'=>$stored,'p'=>$relative,'m'=>$mime,'z'=>(int)$file['size'],'w'=>(int)$info[0],'h'=>(int)$info[1],'a'=>trim((string)($_POST['alt_text']??''))?:null,'u'=>(int)$_SESSION['admin_id']]);$notice='تم رفع الصورة. مسارها: '.$relative;}
   }
  }
 }
}
$rows=$pdo->query('SELECT id,original_name,file_path,mime_type,file_size,width,height,created_at FROM media ORDER BY id DESC LIMIT 50')->fetchAll();
?><!doctype html><html lang="ar" dir="rtl"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>مكتبة الوسائط</title><link rel="stylesheet" href="../public/assets/css/admin.css"></head><body><header class="topbar"><a class="brand" href="index.php">لوحة التحكم</a></header><main class="dashboard"><h1>مكتبة الوسائط</h1><?php if($error):?><div class="alert"><?=e($error)?></div><?php endif;?><?php if($notice):?><div class="alert"><?=e($notice)?></div><?php endif;?><form class="panel" method="post" enctype="multipart/form-data"><?=Csrf::field()?><label>الصورة<input type="file" name="image" accept="image/jpeg,image/png,image/webp,image/gif" required></label><label>وصف بديل للصورة<input name="alt_text" maxlength="255"></label><button>رفع الصورة</button><p class="muted">الحد الأقصى: <?=number_format($config['security']['upload_max_bytes']/1024/1024,1)?> MB.</p></form><section class="panel"><h2>آخر الملفات</h2><?php foreach($rows as $r):?><div class="media-row"><div><strong><?=e($r['original_name'])?></strong><p><?=e($r['file_path'])?> · <?=number_format((int)$r['file_size']/1024,1)?> KB</p></div><button type="button" onclick="navigator.clipboard.writeText(<?=e(json_encode($r['file_path']))?>)">نسخ المسار</button></div><?php endforeach;?></section></main><style>.panel{padding:22px;margin:20px 0}.panel label{display:block;margin:12px 0}.panel input{display:block;margin-top:8px}.panel button,.media-row button{border:0;border-radius:8px;padding:10px 16px;background:#2563eb;color:white}.media-row{display:flex;justify-content:space-between;align-items:center;gap:12px;padding:12px 0;border-bottom:1px solid #eee}.media-row p{margin:3px;color:#667085;overflow-wrap:anywhere}</style></body></html>