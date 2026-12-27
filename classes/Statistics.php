<?php

class Statistics
{
    private PDO $database;

    public function __construct(PDO $database)
    {
        $this->database = $database;
    }

    public function users(): int
    {
        return $this->count('SELECT COUNT(*) FROM users');
    }

    public function services(): int
    {
        return $this->count('SELECT COUNT(*) FROM services');
    }

    public function requests(): int
    {
        return $this->count('SELECT COUNT(*) FROM repair_requests');
    }

    // Kerkesat qe presin ose jane ne riparim.
    public function openRequests(): int
    {
        return $this->count("SELECT COUNT(*) FROM repair_requests WHERE status IN ('pending', 'in_progress')");
    }

    private function count(string $sql): int
    {
        return (int) $this->database->query($sql)->fetchColumn();
    }
}
