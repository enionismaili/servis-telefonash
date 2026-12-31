<?php

class User
{
    public function __construct(private PDO $database)
    {
    }

    public function byEmail(string $email): ?array
    {
        $query = $this->database->prepare('SELECT id, name, email, password_hash, role FROM users WHERE email = ?');
        $query->execute([$email]);

        return $query->fetch() ?: null;
    }

    public function create(array $user): void
    {
        $query = $this->database->prepare(
            'INSERT INTO users (name, email, password_hash, photo) VALUES (:name, :email, :password_hash, :photo)'
        );
        $query->execute([
            'name' => $user['name'],
            'email' => $user['email'],
            'password_hash' => password_hash($user['password'], PASSWORD_DEFAULT),
            'photo' => $user['photo'] ?? null,
        ]);
    }

    public function requests(int $userId): array
    {
        $query = $this->database->prepare(
            'SELECT r.id, r.brand, r.model, r.description, r.status, r.created_at, r.photo, s.name AS service
             FROM repair_requests r
             LEFT JOIN services s ON s.id = r.service_id
             WHERE r.user_id = ?
             ORDER BY r.created_at DESC, r.id DESC'
        );
        $query->execute([$userId]);

        return $query->fetchAll();
    }
}
