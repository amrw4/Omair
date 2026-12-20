<?php
declare(strict_types=1);
namespace App\Core;

final class Paginator
{
    public readonly int $page;
    public readonly int $perPage;
    public readonly int $total;
    public readonly int $pages;
    public readonly int $offset;

    public function __construct(int $total, int $page = 1, int $perPage = 12, int $maxPerPage = 100)
    {
        $this->total = max(0, $total);
        $this->perPage = min($maxPerPage, max(1, $perPage));
        $this->pages = max(1, (int)ceil($this->total / $this->perPage));
        $this->page = min($this->pages, max(1, $page));
        $this->offset = ($this->page - 1) * $this->perPage;
    }

    public function limitSql(): string { return 'LIMIT ' . $this->perPage . ' OFFSET ' . $this->offset; }

    public function links(string $baseUrl, array $query = []): array
    {
        $items = [];
        for ($p = max(1, $this->page - 2); $p <= min($this->pages, $this->page + 2); $p++) {
            $items[$p] = $baseUrl . '?' . http_build_query($query + ['page' => $p]);
        }
        return $items;
    }

    public function hasNext(): bool { return $this->page < $this->pages; }
    public function hasPrevious(): bool { return $this->page > 1; }
}
