<?php

class RepairRequest
{
    public const STATUSES = [
        'pending' => 'Në pritje',
        'in_progress' => 'Në riparim',
        'completed' => 'E përfunduar',
        'cancelled' => 'E anuluar',
    ];

    public const URGENCIES = [
        'normal' => 'Normale',
        'urgent' => 'Urgjente',
    ];

    private PDO $database;

    public function __construct(PDO $database)
    {
        $this->database = $database;
    }

    // LEFT JOIN i mban edhe kerkesat qe nuk kane sherbim.
    public function all(): array
    {
        return $this->database->query(
            'SELECT r.*, u.name AS client, u.email, s.name AS service
             FROM repair_requests r
             JOIN users u ON u.id = r.user_id
             LEFT JOIN services s ON s.id = r.service_id
             ORDER BY r.created_at DESC, r.id DESC'
        )->fetchAll();
    }

    public function find(int $id): ?array
    {
        $query = $this->database->prepare('SELECT * FROM repair_requests WHERE id = ?');
        $query->execute([$id]);

        return $query->fetch() ?: null;
    }

    public function create(array $request): void
    {
        $query = $this->database->prepare(
            'INSERT INTO repair_requests
                (user_id, service_id, brand, model, description, urgency, status, photo)
             VALUES
                (:user_id, :service_id, :brand, :model, :description, :urgency, :status, :photo)'
        );
        $query->execute($request);
    }

    public function update(int $id, array $request): void
    {
        $query = $this->database->prepare(
            'UPDATE repair_requests
             SET user_id = :user_id, service_id = :service_id, brand = :brand, model = :model,
                 description = :description, urgency = :urgency, status = :status, photo = :photo
             WHERE id = :id'
        );
        $query->execute($request + ['id' => $id]);
    }

    public function delete(int $id): void
    {
        $query = $this->database->prepare('DELETE FROM repair_requests WHERE id = ?');
        $query->execute([$id]);
    }

    // Per listat e formularit: ID-ja dhe teksti qe shfaqet.
    public function clients(): array
    {
        return $this->database->query(
            "SELECT id, CONCAT(name, ' (', email, ')') FROM users ORDER BY name"
        )->fetchAll(PDO::FETCH_KEY_PAIR);
    }

    public function services(): array
    {
        return $this->database->query('SELECT id, name FROM services ORDER BY name')
            ->fetchAll(PDO::FETCH_KEY_PAIR);
    }
}
