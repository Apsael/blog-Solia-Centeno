<?php

declare(strict_types=1);

final class SavedPost
{
    public static function isSaved(int $postId, int $userId): bool
    {
        $stmt = Database::connection()->prepare('SELECT 1 FROM saved_posts WHERE post_id = ? AND user_id = ? LIMIT 1');
        $stmt->execute([$postId, $userId]);
        return (bool)$stmt->fetchColumn();
    }

    public static function toggle(int $postId, int $userId): array
    {
        $pdo = Database::connection();
        if (self::isSaved($postId, $userId)) {
            $stmt = $pdo->prepare('DELETE FROM saved_posts WHERE post_id = ? AND user_id = ?');
            $stmt->execute([$postId, $userId]);
            $saved = false;
        } else {
            $stmt = $pdo->prepare('INSERT IGNORE INTO saved_posts (post_id, user_id, created_at) VALUES (?, ?, NOW())');
            $stmt->execute([$postId, $userId]);
            $saved = true;
        }
        return ['saved' => $saved];
    }

    public static function forUser(int $userId): array
    {
        $stmt = Database::connection()->prepare(
            "SELECT p.*, u.name AS author_name,
                (SELECT COUNT(*) FROM post_likes pl WHERE pl.post_id = p.id) AS likes_count,
                (SELECT COUNT(*) FROM comments c WHERE c.post_id = p.id AND c.status='approved') AS comments_count
             FROM saved_posts sp
             JOIN posts p ON p.id = sp.post_id
             LEFT JOIN users u ON u.id = p.author_id
             WHERE sp.user_id = ? AND p.status = 'published'
             ORDER BY sp.created_at DESC"
        );
        $stmt->execute([$userId]);
        return $stmt->fetchAll();
    }
}
