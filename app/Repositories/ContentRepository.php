<?php
declare(strict_types=1);
namespace App\Repositories;

use App\Core\Cache;
use PDO;

final class ContentRepository
{
    public function __construct(private PDO $pdo, private Cache $cache) {}

    public function services(bool $visibleOnly = true): array
    {
        $key = 'content.services.' . (int)$visibleOnly;
        return $this->cache->remember($key, function () use ($visibleOnly): array {
            $sql = 'SELECT id,title,description,icon,category,sort_order,is_visible FROM services';
            if ($visibleOnly) $sql .= ' WHERE is_visible = 1';
            return $this->pdo->query($sql . ' ORDER BY sort_order ASC, id DESC')->fetchAll();
        }, 300);
    }

    public function links(?string $group = null, bool $visibleOnly = true): array
    {
        $sql = 'SELECT id,group_key,title,url,icon,target,sort_order,is_visible FROM links WHERE 1=1';
        $params = [];
        if ($visibleOnly) $sql .= ' AND is_visible = 1';
        if ($group !== null) { $sql .= ' AND group_key = :group_key'; $params['group_key'] = $group; }
        $sql .= ' ORDER BY sort_order ASC, id ASC';
        $stmt = $this->pdo->prepare($sql); $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public function page(string $slug): ?array
    {
        $stmt = $this->pdo->prepare("SELECT * FROM pages WHERE slug = :slug AND status = 'published' AND (published_at IS NULL OR published_at <= NOW()) LIMIT 1");
        $stmt->execute(['slug' => $slug]); return $stmt->fetch() ?: null;
    }

    public function invalidate(string $section): void
    {
        foreach (['services','links','pages'] as $name) {
            if ($section === $name || $section === 'all') {
                foreach ([0,1] as $visibility) $this->cache->delete("content.{$name}.{$visibility}");
            }
        }
    }
}
