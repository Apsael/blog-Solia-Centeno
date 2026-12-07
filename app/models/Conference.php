<?php
declare(strict_types=1);

final class Conference
{
    public static function all(bool $onlyVisible = false): array
    {
        $sql = "SELECT * FROM conferences";
        if ($onlyVisible) $sql .= " WHERE is_visible = 1";
        $sql .= " ORDER BY event_date DESC, created_at DESC";
        return Database::connection()->query($sql)->fetchAll();
    }

    public static function findById(int $id): ?array
    {
        $stmt = Database::connection()->prepare('SELECT * FROM conferences WHERE id = ? LIMIT 1');
        $stmt->execute([$id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public static function create(array $data): int
    {
        $stmt = Database::connection()->prepare(
            "INSERT INTO conferences (title, description, event_date, event_end_date, location, event_url, is_visible, created_at, updated_at)
             VALUES (:title,:description,:event_date,:event_end_date,:location,:event_url,:is_visible,NOW(),NOW())"
        );
        $stmt->execute([
            ':title' => $data['title'],
            ':description' => $data['description'],
            ':event_date' => $data['event_date'],
            ':event_end_date' => $data['event_end_date'],
            ':location' => $data['location'],
            ':event_url' => $data['event_url'],
            ':is_visible' => (int)$data['is_visible'],
        ]);
        return (int)Database::connection()->lastInsertId();
    }

    public static function update(int $id, array $data): void
    {
        $stmt = Database::connection()->prepare(
            "UPDATE conferences SET title=:title, description=:description, event_date=:event_date, event_end_date=:event_end_date,
             location=:location, event_url=:event_url, is_visible=:is_visible, updated_at=NOW() WHERE id=:id"
        );
        $stmt->execute([
            ':title' => $data['title'],
            ':description' => $data['description'],
            ':event_date' => $data['event_date'],
            ':event_end_date' => $data['event_end_date'],
            ':location' => $data['location'],
            ':event_url' => $data['event_url'],
            ':is_visible' => (int)$data['is_visible'],
            ':id' => $id,
        ]);
    }

    public static function delete(int $id): void
    {
        $stmt = Database::connection()->prepare('DELETE FROM conferences WHERE id = ?');
        $stmt->execute([$id]);
    }
}
