<?php

class RepairRequest
{
    public const STATUS_LABELS = [
        'pending' => 'Në pritje',
        'in_progress' => 'Në riparim',
        'completed' => 'Përfunduar',
    ];

    private PDO $db;

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    public function create(int $userId, string $brand, string $model, string $description): void
    {
        $query = $this->db->prepare(
            'INSERT INTO repair_requests (user_id, brand, model, description) VALUES (?, ?, ?, ?)'
        );
        $query->execute([$userId, $brand, $model, $description]);
    }

    public function findByUser(int $userId): array
    {
        $query = $this->db->prepare(
            'SELECT id, brand, model, description, status, created_at
             FROM repair_requests
             WHERE user_id = ?
             ORDER BY id DESC'
        );
        $query->execute([$userId]);

        return $query->fetchAll();
    }

    public function findAll(): array
    {
        $query = $this->db->query(
            'SELECT r.id, r.brand, r.model, r.description, r.status, r.created_at, u.name AS client_name
             FROM repair_requests r
             JOIN users u ON u.id = r.user_id
             ORDER BY r.id DESC'
        );

        return $query->fetchAll();
    }

    public function updateStatus(int $requestId, string $status): bool
    {
        $query = $this->db->prepare('UPDATE repair_requests SET status = ? WHERE id = ?');
        $query->execute([$status, $requestId]);

        if ($query->rowCount() > 0) {
            return true;
        }

        $query = $this->db->prepare('SELECT 1 FROM repair_requests WHERE id = ?');
        $query->execute([$requestId]);

        return $query->fetchColumn() !== false;
    }
}
