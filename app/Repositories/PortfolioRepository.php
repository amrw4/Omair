<?php
declare(strict_types=1);
namespace App\Repositories;

use App\Core\Cache;
use App\Core\Paginator;
use PDO;

final class PortfolioRepository
{
    public function __construct(private PDO $pdo, private Cache $cache) {}

    public function published(int $page = 1, int $perPage = 9, ?string $category = null): array
    {
        $where = 'is_visible = 1';
        $params = [];
        if ($category !== null && $category !== '') { $where .= ' AND category = :category'; $params['category'] = $category; }
        $count = $this->pdo->prepare("SELECT COUNT(*) FROM portfolio WHERE {$where}");
        $count->execute($params);
        $pager = new Paginator((int)$count->fetchColumn(), $page, $perPage, 48);
        $sql = "SELECT id,title,slug,description,image_path,project_url,category,is_featured,published_at
                FROM portfolio WHERE {$where} ORDER BY is_featured DESC, sort_order ASC, published_at DESC, id DESC " . $pager->limitSql();
        $stmt = $this->pdo->prepare($sql); $stmt->execute($params);
        return ['items' => $stmt->fetchAll(), 'pagination' => $pager];
    }

    public function findPublished(string $slug): ?array
    {
        $stmt = $this->pdo->prepare('SELECT * FROM portfolio WHERE slug = :slug AND is_visible = 1 LIMIT 1');
        $stmt->execute(['slug' => $slug]); return $stmt->fetch() ?: null;
    }

    public function invalidate(): void
    {
        foreach (['portfolio.home','portfolio.categories'] as $key) $this->cache->delete($key);
    }
}
