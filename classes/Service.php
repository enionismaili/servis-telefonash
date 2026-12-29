<?php

class Service
{
    private PDO $database;

    public function __construct(PDO $database)
    {
        $this->database = $database;
    }

    public function all(): array
    {
        return $this->database->query('SELECT * FROM services ORDER BY name')->fetchAll();
    }

    public function find(int $id): ?array
    {
        $query = $this->database->prepare('SELECT * FROM services WHERE id = ?');
        $query->execute([$id]);

        return $query->fetch() ?: null;
    }

    public function create(array $service): void
    {
        $query = $this->database->prepare(
            'INSERT INTO services (name, description, price, photo)
             VALUES (:name, :description, :price, :photo)'
        );
        $query->execute($service);
    }

    public function update(int $id, array $service): void
    {
        $query = $this->database->prepare(
            'UPDATE services
             SET name = :name, description = :description, price = :price, photo = :photo
             WHERE id = :id'
        );
        $query->execute($service + ['id' => $id]);
    }

    public function delete(int $id): void
    {
        $query = $this->database->prepare('DELETE FROM services WHERE id = ?');
        $query->execute([$id]);
    }

    // 1250.5 shfaqet si 1.250,50 €.
    public static function formatPrice(string $price): string
    {
        return number_format((float) $price, 2, ',', '.') . ' €';
    }
}
