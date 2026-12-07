<?php
declare(strict_types=1);

final class Book
{
    public static function all(bool $onlyVisible = false): array
    {
        $sql = "SELECT * FROM books";
        if ($onlyVisible) $sql .= " WHERE is_visible = 1";
        $sql .= " ORDER BY sort_order ASC, created_at DESC";
        return Database::connection()->query($sql)->fetchAll();
    }

    public static function findById(int $id): ?array
    {
        $stmt = Database::connection()->prepare('SELECT * FROM books WHERE id = ? LIMIT 1');
        $stmt->execute([$id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public static function create(array $data): int
    {
        $stmt = Database::connection()->prepare(
            "INSERT INTO books (title, genre, description, cover_image, purchase_url, video_url, details_url, format_note, sort_order, is_visible, created_at, updated_at)
             VALUES (:title,:genre,:description,:cover_image,:purchase_url,:video_url,:details_url,:format_note,:sort_order,:is_visible,NOW(),NOW())"
        );
        $stmt->execute([
            ':title' => $data['title'],
            ':genre' => $data['genre'],
            ':description' => $data['description'],
            ':cover_image' => $data['cover_image'],
            ':purchase_url' => $data['purchase_url'],
            ':video_url' => $data['video_url'],
            ':details_url' => $data['details_url'],
            ':format_note' => $data['format_note'],
            ':sort_order' => (int)$data['sort_order'],
            ':is_visible' => (int)$data['is_visible'],
        ]);
        return (int)Database::connection()->lastInsertId();
    }

    public static function update(int $id, array $data): void
    {
        $stmt = Database::connection()->prepare(
            "UPDATE books SET title=:title, genre=:genre, description=:description, cover_image=:cover_image,
             purchase_url=:purchase_url, video_url=:video_url, details_url=:details_url, format_note=:format_note,
             sort_order=:sort_order, is_visible=:is_visible, updated_at=NOW() WHERE id=:id"
        );
        $stmt->execute([
            ':title' => $data['title'],
            ':genre' => $data['genre'],
            ':description' => $data['description'],
            ':cover_image' => $data['cover_image'],
            ':purchase_url' => $data['purchase_url'],
            ':video_url' => $data['video_url'],
            ':details_url' => $data['details_url'],
            ':format_note' => $data['format_note'],
            ':sort_order' => (int)$data['sort_order'],
            ':is_visible' => (int)$data['is_visible'],
            ':id' => $id,
        ]);
    }

    public static function delete(int $id): void
    {
        $stmt = Database::connection()->prepare('DELETE FROM books WHERE id = ?');
        $stmt->execute([$id]);
    }
}
