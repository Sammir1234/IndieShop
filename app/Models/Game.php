<?php

declare(strict_types=1);

namespace App\Models;

use PDO;

final class Game
{
    private PDO $db;

    public function __construct()
    {
        $this->db = db();
    }

    public function all(): array
    {
        $sql = 'SELECT g.*, d.name AS developer_name
                FROM games g JOIN developers d ON d.id = g.developer_id
                ORDER BY g.created_at DESC';
        return $this->db->query($sql)->fetchAll();
    }

    public function latest(int $limit = 6): array
    {
        $stmt = $this->db->prepare(
            'SELECT g.*, d.name AS developer_name
             FROM games g JOIN developers d ON d.id = g.developer_id
             ORDER BY g.created_at DESC LIMIT :limit'
        );
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function find(int $id): ?array
    {
        $stmt = $this->db->prepare(
            'SELECT g.*, d.name AS developer_name
             FROM games g JOIN developers d ON d.id = g.developer_id
             WHERE g.id = :id'
        );
        $stmt->execute(['id' => $id]);
        return $stmt->fetch() ?: null;
    }

    public function create(array $data): int
    {
        $stmt = $this->db->prepare(
            'INSERT INTO games (developer_id, title, description, genre, platform, version, requirements, game_file, cover_file)
             VALUES (:developer_id, :title, :description, :genre, :platform, :version, :requirements, :game_file, :cover_file)'
        );
        $stmt->execute($data);
        return (int) $this->db->lastInsertId();
    }

    public function update(int $id, array $data): void
    {
        $data['id'] = $id;
        $stmt = $this->db->prepare(
            'UPDATE games SET developer_id=:developer_id, title=:title, description=:description,
             genre=:genre, platform=:platform, version=:version, requirements=:requirements,
             game_file=:game_file, cover_file=:cover_file WHERE id=:id'
        );
        $stmt->execute($data);
    }

    public function delete(int $id): void
    {
        $stmt = $this->db->prepare('DELETE FROM games WHERE id = :id');
        $stmt->execute(['id' => $id]);
    }
}
