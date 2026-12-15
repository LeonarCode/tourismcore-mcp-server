<?php

declare(strict_types=1);

/** Database access lang: SQL dito, walang validation o business rules. */
final class ContentModel
{
    private PDO $db;

    public function __construct()
    {
        $this->db = db();
    }

    public function searchDestinations(string $keyword): array
    {
        return $this->select(
            'SELECT id, name, location FROM destinations
             WHERE name LIKE :q OR location LIKE :q ORDER BY name',
            [':q' => "%$keyword%"]
        );
    }

    public function findDestination(int $id): ?array
    {
        return $this->select('SELECT * FROM destinations WHERE id = :id', [':id' => $id])[0] ?? null;
    }

    public function getPosts(string $status = ''): array
    {
        return $this->select(
            "SELECT id, destination_id, title, status, planned_date FROM posts
             WHERE :status = '' OR status = :status ORDER BY id DESC",
            [':status' => $status]
        );
    }

    public function findPost(int $id): ?array
    {
        return $this->select('SELECT * FROM posts WHERE id = :id', [':id' => $id])[0] ?? null;
    }

    /** Ibinabalik ang id ng bagong post. */
    public function insertPost(int $destinationId, string $title, string $content): int
    {
        $this->db->prepare('INSERT INTO posts (destination_id, title, content) VALUES (?, ?, ?)')
            ->execute([$destinationId, $title, $content]);

        return (int) $this->db->lastInsertId();
    }

    public function updatePost(int $id, string $title, string $content): void
    {
        $this->db->prepare('UPDATE posts SET title = ?, content = ?, updated_at = CURRENT_TIMESTAMP WHERE id = ?')
            ->execute([$title, $content, $id]);
    }

    private function select(string $sql, array $params): array
    {
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);

        return $stmt->fetchAll();
    }
}