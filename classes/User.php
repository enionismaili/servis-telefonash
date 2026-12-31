<?php

class User
{
    public function __construct(private PDO $database)
    {
    }

    public function all(): array
    {
        return $this->database->query('SELECT id, name, email, role, photo FROM users ORDER BY name, id')->fetchAll();
    }

    public function find(int $id): ?array
    {
        $query = $this->database->prepare('SELECT id, name, email, role, photo FROM users WHERE id = ?');
        $query->execute([$id]);

        return $query->fetch() ?: null;
    }

    public function update(int $id, array $user): void
    {
        $fields = 'name = :name, email = :email, photo = :photo';
        $params = ['name' => $user['name'], 'email' => $user['email'], 'photo' => $user['photo'], 'id' => $id];
        if ($user['password'] !== '') {
            $fields .= ', password_hash = :password_hash';
            $params['password_hash'] = password_hash($user['password'], PASSWORD_DEFAULT);
        }

        $query = $this->database->prepare("UPDATE users SET $fields WHERE id = :id");
        $query->execute($params);
    }

    public function delete(int $id, int $adminId): bool
    {
        if ($id === $adminId) {
            return false;
        }

        $this->database->beginTransaction();
        try {
            // Fotot lexohen para fshirjes sepse kërkesat fshihen me ON DELETE CASCADE.
            $profile = $this->database->prepare('SELECT photo FROM users WHERE id = ? FOR UPDATE');
            $profile->execute([$id]);
            $user = $profile->fetch();
            if (!$user) {
                $this->database->rollBack();
                return false;
            }
            $requests = $this->database->prepare('SELECT photo FROM repair_requests WHERE user_id = ? AND photo IS NOT NULL FOR UPDATE');
            $requests->execute([$id]);
            $photos = $requests->fetchAll(PDO::FETCH_COLUMN);
            $delete = $this->database->prepare('DELETE FROM users WHERE id = ?');
            $delete->execute([$id]);
            $this->database->commit();
        } catch (PDOException $exception) {
            if ($this->database->inTransaction()) {
                $this->database->rollBack();
            }
            throw $exception;
        }

        Photo::delete($user['photo']);
        foreach ($photos as $photo) {
            Photo::delete($photo);
        }

        return true;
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
