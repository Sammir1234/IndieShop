<?php

declare(strict_types=1);

namespace App\Models;

use PDO;

final class Developer
{
    private PDO $db;

    public function __construct()
    {
        $this->db = db();
    }

    public function all(): array
    {
        return $this->db->query(
            'SELECT d.*, COUNT(g.id) AS games_count
             FROM developers d LEFT JOIN games g ON g.developer_id=d.id
             GROUP BY d.id ORDER BY d.name'
        )->fetchAll();
    }

    public function find(int $id): ?array
    {
        $stmt = $this->db->prepare('SELECT * FROM developers WHERE id=:id');
        $stmt->execute(['id' => $id]);
        return $stmt->fetch() ?: null;
    }

    public function games(int $id): array
    {
        $stmt = $this->db->prepare('SELECT * FROM games WHERE developer_id=:id ORDER BY title');
        $stmt->execute(['id' => $id]);
        return $stmt->fetchAll();
    }

    public function create(array $data): int
    {
        $stmt = $this->db->prepare('INSERT INTO developers (name, description, website) VALUES (:name, :description, :website)');
        $stmt->execute($data);
        return (int) $this->db->lastInsertId();
    }

    public function update(int $id, array $data): void
    {
        $data['id'] = $id;
        $stmt = $this->db->prepare('UPDATE developers SET name=:name, description=:description, website=:website WHERE id=:id');
        $stmt->execute($data);
    }

    public function delete(int $id): void
    {
        $stmt = $this->db->prepare('DELETE FROM developers WHERE id=:id');
        $stmt->execute(['id' => $id]);
    }
}
