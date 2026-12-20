<?php
declare(strict_types=1);
require_once dirname(__DIR__) . '/app/Helpers/bootstrap.php';

use App\Repositories\ContentRepository;
use App\Repositories\PortfolioRepository;

$content = new ContentRepository($pdo, $cache);
$portfolioRepo = new PortfolioRepository($pdo, $cache);
$services = $content->services();
$links = $content->links();
$portfolioResult = $portfolioRepo->published(1, 6);
$portfolio = $portfolioResult['items'];
$siteName = (string)setting('site_name', 'موقعي الشخصي');
$description = (string)setting('seo_description', setting('site_tagline', ''));
?><!doctype html><html lang="ar" dir="rtl"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title><?= e(setting('seo_title', $siteName)) ?></title><meta name="description" content="<?= e($description) ?>">
<meta name="theme-color" content="<?= e(setting('primary_color','#2563eb')) ?>"><link rel="stylesheet" href="assets/css/site.css">
<?php if (setting('pwa_enabled', true)): ?><link rel="manifest" href="manifest.php"><?php endif; ?></head><body>
<header class="site-header"><a class="logo" href="./"><?= e($siteName) ?></a><nav><a href="#about">نبذة</a><a href="#services">الخدمات</a><a href="#work">الأعمال</a><a href="contact.php">تواصل</a></nav></header>
<main><section class="hero"><div class="hero-inner"><p class="eyebrow">مرحباً بك</p><h1><?= e(setting('site_tagline', $siteName)) ?></h1><p><?= nl2br(e(setting('site_bio', ''))) ?></p><a class="button" href="#contact">تواصل معي</a></div></section>
<section id="about" class="section"><p class="eyebrow">من أنا</p><h2><?= e($siteName) ?></h2><p><?= nl2br(e(setting('site_bio', ''))) ?></p></section>
<section id="services" class="section"><p class="eyebrow">ماذا أقدم</p><h2>الخدمات</h2><div class="cards"><?php foreach ($services as $service): ?><article class="card"><h3><?= e($service['title']) ?></h3><p><?= nl2br(e($service['description'])) ?></p></article><?php endforeach; ?></div></section>
<section id="work" class="section"><p class="eyebrow">مختارات</p><h2>معرض الأعمال</h2><div class="cards"><?php foreach ($portfolio as $item): ?><article class="card"><?php if (!empty($item['image_path'])): ?><img loading="lazy" src="<?= e(ltrim($item['image_path'],'/')) ?>" alt="<?= e($item['title']) ?>"><?php endif; ?><h3><?= e($item['title']) ?></h3><p><?= e($item['description']) ?></p></article><?php endforeach; ?></div><a href="portfolio.php">عرض جميع الأعمال</a></section>
<section id="contact" class="section contact"><p class="eyebrow">لنبقَ على تواصل</p><h2>تواصل معي</h2><p><?= e(setting('contact_email')) ?> <?= e(setting('contact_phone')) ?></p><div class="social"><?php foreach ($links as $link): ?><a href="<?= e($link['url']) ?>" target="<?= e($link['target'] === '_self' ? '_self' : '_blank') ?>" rel="<?= $link['target'] === '_blank' ? 'noopener noreferrer' : '' ?>"><?= e($link['title']) ?></a><?php endforeach; ?></div></section></main>
<footer>© <?= date('Y') ?> <?= e($siteName) ?>. جميع الحقوق محفوظة.</footer><script src="assets/js/app.js" defer></script></body></html>
