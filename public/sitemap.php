<?php
declare(strict_types=1);
require_once dirname(__DIR__) . '/app/Helpers/bootstrap.php';
header('Content-Type: application/xml; charset=utf-8');
$base=rtrim($config['app']['base_url'],'/');
$urls=[$base.'/',$base.'/portfolio.php'];
$st=$pdo->query("SELECT slug,updated_at FROM pages WHERE status='published' AND (published_at IS NULL OR published_at<=UTC_TIMESTAMP())");
foreach($st->fetchAll() as $row){$urls[]=$base.'/page.php?slug='.rawurlencode($row['slug']);}
echo '<?xml version="1.0" encoding="UTF-8"?>'."\n";
echo '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">';
foreach($urls as $url){echo '<url><loc>'.htmlspecialchars($url,ENT_XML1|ENT_QUOTES,'UTF-8').'</loc></url>';}
echo '</urlset>';
