<?php
declare(strict_types=1);

final class Comment
{
    public static function approvedForPost(int $postId): array
    {
        $stmt = Database::connection()->prepare(
            "SELECT c.*, u.name AS user_name, u.avatar AS user_avatar
             FROM comments c
             JOIN users u ON u.id = c.user_id
             WHERE c.post_id = ? AND c.status = 'approved'
             ORDER BY c.created_at DESC"
        );
        $stmt->execute([$postId]);
        return $stmt->fetchAll();
    }

    public static function create(array $data): int
    {
        $stmt = Database::connection()->prepare(
            "INSERT INTO comments (post_id, user_id, body, status, is_spam, spam_score, spam_reasons, ip_address, created_at)
             VALUES (:post_id, :user_id, :body, :status, :is_spam, :spam_score, :spam_reasons, :ip_address, NOW())"
        );
        $stmt->execute([
            ':post_id' => $data['post_id'],
            ':user_id' => $data['user_id'],
            ':body' => $data['body'],
            ':status' => $data['status'],
            ':is_spam' => $data['is_spam'] ? 1 : 0,
            ':spam_score' => $data['spam_score'],
            ':spam_reasons' => $data['spam_reasons'],
            ':ip_address' => $data['ip_address'] ?? null,
        ]);
        return (int)Database::connection()->lastInsertId();
    }

    public static function recent(int $limit = 10): array
    {
        $stmt = Database::connection()->prepare(
            "SELECT c.*, u.name AS user_name, u.email AS user_email, u.avatar AS user_avatar,
                    p.title AS post_title, p.slug AS post_slug
             FROM comments c
             JOIN users u ON u.id = c.user_id
             JOIN posts p ON p.id = c.post_id
             ORDER BY c.created_at DESC
             LIMIT :limit"
        );
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public static function pendingSpam(int $limit = 50): array
    {
        $stmt = Database::connection()->prepare(
            "SELECT c.*, u.name AS user_name, u.email AS user_email, u.avatar AS user_avatar,
                    p.title AS post_title, p.slug AS post_slug
             FROM comments c
             JOIN users u ON u.id = c.user_id
             JOIN posts p ON p.id = c.post_id
             WHERE c.status = 'pending' AND c.is_spam = 1
             ORDER BY c.created_at DESC
             LIMIT :limit"
        );
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public static function findById(int $id): ?array
    {
        $stmt = Database::connection()->prepare('SELECT * FROM comments WHERE id = ? LIMIT 1');
        $stmt->execute([$id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public static function updateStatus(int $id, string $status): void
    {
        $stmt = Database::connection()->prepare('UPDATE comments SET status = ? WHERE id = ?');
        $stmt->execute([$status, $id]);
    }

    public static function updateBody(int $id, string $body): void
    {
        $stmt = Database::connection()->prepare('UPDATE comments SET body = ? WHERE id = ?');
        $stmt->execute([$body, $id]);
    }

    public static function delete(int $id): void
    {
        $stmt = Database::connection()->prepare('DELETE FROM comments WHERE id = ?');
        $stmt->execute([$id]);
    }

    public static function countPendingSpam(): int
    {
        return (int)Database::connection()->query("SELECT COUNT(*) FROM comments WHERE status='pending' AND is_spam=1")->fetchColumn();
    }

    public static function countAll(): int
    {
        return (int)Database::connection()->query("SELECT COUNT(*) FROM comments")->fetchColumn();
    }
}
