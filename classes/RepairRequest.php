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
}
