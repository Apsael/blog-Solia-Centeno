<?php
declare(strict_types=1);

final class SiteSetting
{
    public static function get(string $key, string $default = ''): string
    {
        $stmt = Database::connection()->prepare('SELECT setting_value FROM site_settings WHERE setting_key = ? LIMIT 1');
        $stmt->execute([$key]);
        $value = $stmt->fetchColumn();
        return $value !== false ? (string)$value : $default;
    }

    public static function set(string $key, string $value): void
    {
        $stmt = Database::connection()->prepare(
            'INSERT INTO site_settings (setting_key, setting_value, updated_at) VALUES (?, ?, NOW())
             ON DUPLICATE KEY UPDATE setting_value = VALUES(setting_value), updated_at = NOW()'
        );
        $stmt->execute([$key, $value]);
    }

    public static function all(): array
    {
        $rows = Database::connection()->query('SELECT setting_key, setting_value FROM site_settings')->fetchAll();
        $out = [];
        foreach ($rows as $row) {
            $out[(string)$row['setting_key']] = (string)$row['setting_value'];
        }
        return $out;
    }
}

final class TimelineItem
{
    public static function all(bool $onlyVisible = false): array
    {
        $sql = "SELECT * FROM timeline_items";
        if ($onlyVisible) $sql .= " WHERE is_visible = 1";
        $sql .= " ORDER BY sort_order ASC, year_label ASC, id ASC";
        return Database::connection()->query($sql)->fetchAll();
    }

    public static function findById(int $id): ?array
    {
        $stmt = Database::connection()->prepare('SELECT * FROM timeline_items WHERE id = ? LIMIT 1');
        $stmt->execute([$id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public static function create(array $data): int
    {
        $stmt = Database::connection()->prepare(
            "INSERT INTO timeline_items (year_label, title, description, sort_order, is_visible, created_at, updated_at)
             VALUES (:year_label,:title,:description,:sort_order,:is_visible,NOW(),NOW())"
        );
        $stmt->execute([
            ':year_label' => $data['year_label'],
            ':title' => $data['title'],
            ':description' => $data['description'],
            ':sort_order' => (int)$data['sort_order'],
            ':is_visible' => (int)$data['is_visible'],
        ]);
        return (int)Database::connection()->lastInsertId();
    }

    public static function update(int $id, array $data): void
    {
        $stmt = Database::connection()->prepare(
            "UPDATE timeline_items SET year_label=:year_label, title=:title, description=:description, sort_order=:sort_order, is_visible=:is_visible, updated_at=NOW() WHERE id=:id"
        );
        $stmt->execute([
            ':year_label' => $data['year_label'],
            ':title' => $data['title'],
            ':description' => $data['description'],
            ':sort_order' => (int)$data['sort_order'],
            ':is_visible' => (int)$data['is_visible'],
            ':id' => $id,
        ]);
    }

    public static function delete(int $id): void
    {
        $stmt = Database::connection()->prepare('DELETE FROM timeline_items WHERE id = ?');
        $stmt->execute([$id]);
    }
}
