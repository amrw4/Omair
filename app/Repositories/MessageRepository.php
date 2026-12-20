<?php
declare(strict_types=1);
namespace App\Repositories;

use App\Core\Paginator;
use PDO;

final class MessageRepository
{
    public function __construct(private PDO $pdo) {}

    public function paginate(int $page = 1, int $perPage = 20, string $status = ''): array
    {
        $where = '1=1'; $params = [];
        if (in_array($status, ['new','read','replied','archived'], true)) { $where .= ' AND status = :status'; $params['status'] = $status; }
        $count = $this->pdo->prepare("SELECT COUNT(*) FROM messages WHERE {$where}");
        $count->execute($params);
        $pager = new Paginator((int)$count->fetchColumn(), $page, $perPage, 100);
        $stmt = $this->pdo->prepare("SELECT id,sender_name,sender_email,subject,message,status,created_at,read_at FROM messages WHERE {$where} ORDER BY created_at DESC,id DESC " . $pager->limitSql());
        $stmt->execute($params);
        return ['items' => $stmt->fetchAll(), 'pagination' => $pager];
    }

    public function markRead(int $id): bool
    {
        $stmt = $this->pdo->prepare("UPDATE messages SET status = 'read', read_at = COALESCE(read_at, NOW()) WHERE id = :id");
        $stmt->execute(['id' => $id]); return $stmt->rowCount() > 0;
    }

    public function unreadCount(): int
    {
        return (int)$this->pdo->query("SELECT COUNT(*) FROM messages WHERE status = 'new'")->fetchColumn();
    }
}
