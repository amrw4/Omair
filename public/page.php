<?php
declare(strict_types=1);
require_once dirname(__DIR__) . '/app/Helpers/bootstrap.php';
use App\Repositories\ContentRepository;
$slug=trim((string)($_GET['slug']??''));$page=(new ContentRepository($pdo,$cache))->page($slug);
if(!$page){http_response_code(404);$title='الصفحة غير موجودة';}else{$title=$page['meta_title']?:$page['title'];}
?><!doctype html><html lang="ar" dir="rtl"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title><?=e($title)?> | <?=e(setting('site_name'))?></title><meta name="description" content="<?=e($page['meta_description']??'')?>"><link rel="stylesheet" href="assets/css/site.css"></head><body><header class="site-header"><a class="logo" href="./"><?=e(setting('site_name'))?></a><nav><a href="./">الرئيسية</a></nav></header><main class="section"><?php if($page):?><p class="eyebrow"><?=e(setting('site_name'))?></p><h1><?=e($page['title'])?></h1><?php if($page['excerpt']):?><p><?=e($page['excerpt'])?></p><?php endif;?><article><?=nl2br(e($page['content']))?></article><?php else:?><h1>الصفحة غير موجودة</h1><a href="./">العودة للرئيسية</a><?php endif;?></main></body></html>