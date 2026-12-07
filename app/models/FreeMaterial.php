<?php
declare(strict_types=1);

final class FreeMaterial
{
    public static function all(bool $onlyVisible = false): array
    {
        $sql = "SELECT * FROM free_materials";
        if ($onlyVisible) $sql .= " WHERE is_visible = 1";
        $sql .= " ORDER BY sort_order ASC, created_at DESC";
        return Database::connection()->query($sql)->fetchAll();
    }

    public static function findById(int $id): ?array
    {
        $stmt = Database::connection()->prepare('SELECT * FROM free_materials WHERE id = ? LIMIT 1');
        $stmt->execute([$id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public static function create(array $data): int
    {
        $stmt = Database::connection()->prepare(
            "INSERT INTO free_materials (title, description, material_type, resource_url, cover_image, sort_order, is_visible, created_at, updated_at)
             VALUES (:title,:description,:material_type,:resource_url,:cover_image,:sort_order,:is_visible,NOW(),NOW())"
        );
        $stmt->execute([
            ':title' => $data['title'],
            ':description' => $data['description'],
            ':material_type' => $data['material_type'],
            ':resource_url' => $data['resource_url'],
            ':cover_image' => $data['cover_image'],
            ':sort_order' => (int)$data['sort_order'],
            ':is_visible' => (int)$data['is_visible'],
        ]);
        return (int)Database::connection()->lastInsertId();
    }

    public static function update(int $id, array $data): void
    {
        $stmt = Database::connection()->prepare(
            "UPDATE free_materials SET title=:title, description=:description, material_type=:material_type, resource_url=:resource_url,
             cover_image=:cover_image, sort_order=:sort_order, is_visible=:is_visible, updated_at=NOW() WHERE id=:id"
        );
        $stmt->execute([
            ':title' => $data['title'],
            ':description' => $data['description'],
            ':material_type' => $data['material_type'],
            ':resource_url' => $data['resource_url'],
            ':cover_image' => $data['cover_image'],
            ':sort_order' => (int)$data['sort_order'],
            ':is_visible' => (int)$data['is_visible'],
            ':id' => $id,
        ]);
    }

    public static function delete(int $id): void
    {
        $stmt = Database::connection()->prepare('DELETE FROM free_materials WHERE id = ?');
        $stmt->execute([$id]);
    }
}
