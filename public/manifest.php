<?php
declare(strict_types=1);
require_once dirname(__DIR__) . '/app/Helpers/bootstrap.php';
header('Content-Type: application/manifest+json; charset=utf-8');
header('Cache-Control: public, max-age=300');
$name=(string)setting('pwa_name',setting('site_name','موقعي الشخصي'));
$short=(string)setting('pwa_short_name','موقعي');
$theme=(string)setting('pwa_theme_color',setting('primary_color','#2563eb'));
$background=(string)setting('pwa_background_color','#ffffff');
echo json_encode([
 'id'=>'./','name'=>$name,'short_name'=>$short,'description'=>(string)setting('seo_description',''),
 'lang'=>'ar','dir'=>'rtl','start_url'=>'./','scope'=>'./','display'=>'standalone',
 'background_color'=>$background,'theme_color'=>$theme,
 'icons'=>[
  ['src'=>'assets/icons/icon.svg','sizes'=>'any','type'=>'image/svg+xml','purpose'=>'any'],
  ['src'=>'assets/icons/icon.svg','sizes'=>'any','type'=>'image/svg+xml','purpose'=>'any maskable']
 ]
],JSON_UNESCAPED_UNICODE|JSON_UNESCAPED_SLASHES);
