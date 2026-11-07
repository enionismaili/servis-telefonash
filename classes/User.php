<?php

class User
{
    private PDO $db;

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    public function register(string $name, string $email, string $password): bool
    {
        $hash = password_hash($password, PASSWORD_BCRYPT, ['cost' => 12]);
        $query = $this->db->prepare(
            'INSERT INTO users (name, email, password_hash) VALUES (?, ?, ?)'
        );

        try {
            $query->execute([$name, $email, $hash]);
            return true;
        } catch (PDOException $error) {
            if (($error->errorInfo[1] ?? null) === 1062) {
                return false;
            }

            throw $error;
        }
    }

    public function findByEmail(string $email): array|false
    {
        $query = $this->db->prepare(
            'SELECT id, name, password_hash, role FROM users WHERE email = ?'
        );
        $query->execute([$email]);

        return $query->fetch();
    }

    public function isAdmin(int $userId): bool
    {
        $query = $this->db->prepare("SELECT 1 FROM users WHERE id = ? AND role = 'admin'");
        $query->execute([$userId]);

        return $query->fetchColumn() !== false;
    }
}
