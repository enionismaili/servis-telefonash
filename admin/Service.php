<?php

class Service
{
    private PDO $db;

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    // I marrim sherbimet sipas emrit per listen ne panel.
    public function findAll(): array
    {
        return $this->db->query('SELECT id, name, description, price FROM services ORDER BY name, id')->fetchAll();
    }

    // ID-ja na tregon cilin sherbim po ndryshojme ose po fshijme.
    public function find(int $id): array|false
    {
        $query = $this->db->prepare('SELECT id, name, description, price FROM services WHERE id = ?');
        $query->execute([$id]);

        return $query->fetch();
    }

    public function create(string $name, string $description, string $price): void
    {
        $query = $this->db->prepare('INSERT INTO services (name, description, price) VALUES (?, ?, ?)');
        $query->execute([$name, $description, $price]);
    }

    public function update(int $id, string $name, string $description, string $price): bool
    {
        $query = $this->db->prepare('UPDATE services SET name = ?, description = ?, price = ? WHERE id = ?');
        $query->execute([$name, $description, $price, $id]);

        // Edhe kur vlerat mbeten te njejta, sherbimi mund te ekzistoje.
        return $query->rowCount() > 0 || $this->find($id) !== false;
    }

    public function delete(int $id): bool
    {
        $query = $this->db->prepare('DELETE FROM services WHERE id = ?');
        $query->execute([$id]);

        return $query->rowCount() > 0;
    }
}
