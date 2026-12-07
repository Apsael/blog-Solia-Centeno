<?php
declare(strict_types=1);

final class User
{
    public static function findById(int $id): ?array
    {
        $stmt = Database::connection()->prepare('SELECT * FROM users WHERE id = ? LIMIT 1');
        $stmt->execute([$id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public static function findByEmail(string $email): ?array
    {
        $stmt = Database::connection()->prepare('SELECT * FROM users WHERE email = ? LIMIT 1');
        $stmt->execute([mb_strtolower(trim($email))]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public static function findByGoogleId(string $googleId): ?array
    {
        $stmt = Database::connection()->prepare('SELECT * FROM users WHERE google_id = ? LIMIT 1');
        $stmt->execute([$googleId]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public static function create(array $data): int
    {
        $stmt = Database::connection()->prepare(
            'INSERT INTO users (name, email, password_hash, role, avatar, google_id, bio, created_at, updated_at)
             VALUES (:name, :email, :password_hash, :role, :avatar, :google_id, :bio, NOW(), NOW())'
        );
        $stmt->execute([
            ':name' => $data['name'],
            ':email' => mb_strtolower(trim($data['email'])),
            ':password_hash' => $data['password_hash'] ?? null,
            ':role' => $data['role'] ?? 'user',
            ':avatar' => $data['avatar'] ?? null,
            ':google_id' => $data['google_id'] ?? null,
            ':bio' => $data['bio'] ?? null,
        ]);
        return (int)Database::connection()->lastInsertId();
    }

    public static function updateProfile(int $id, array $data): void
    {
        $stmt = Database::connection()->prepare('UPDATE users SET name = :name, bio = :bio, avatar = :avatar, updated_at = NOW() WHERE id = :id');
        $stmt->execute([
            ':name' => $data['name'],
            ':bio' => $data['bio'] ?? null,
            ':avatar' => $data['avatar'] ?? null,
            ':id' => $id,
        ]);
    }

    public static function updatePassword(int $id, string $hash): void
    {
        $stmt = Database::connection()->prepare('UPDATE users SET password_hash = ?, updated_at = NOW() WHERE id = ?');
        $stmt->execute([$hash, $id]);
    }

    public static function attachGoogleId(int $id, string $googleId): void
    {
        $stmt = Database::connection()->prepare('UPDATE users SET google_id = ?, updated_at = NOW() WHERE id = ? AND (google_id IS NULL OR google_id = "")');
        $stmt->execute([$googleId, $id]);
    }

    public static function countAll(): int
    {
        return (int)Database::connection()->query('SELECT COUNT(*) FROM users')->fetchColumn();
    }
}
