<?php

class LoginAttempt
{
    private const LIMIT = 5;

    public function __construct(private PDO $database)
    {
    }

    public function blocked(string $email): bool
    {
        $query = $this->database->prepare(
            'SELECT COUNT(*) FROM login_attempts WHERE email = ? AND attempted_at > NOW() - INTERVAL 15 MINUTE'
        );
        $query->execute([$email]);

        return (int) $query->fetchColumn() >= self::LIMIT;
    }

    public function record(string $email): void
    {
        $this->database->exec('DELETE FROM login_attempts WHERE attempted_at <= NOW() - INTERVAL 15 MINUTE');
        $query = $this->database->prepare('INSERT INTO login_attempts (email) VALUES (?)');
        $query->execute([$email]);
    }

    public function clear(string $email): void
    {
        $query = $this->database->prepare('DELETE FROM login_attempts WHERE email = ?');
        $query->execute([$email]);
    }
}
