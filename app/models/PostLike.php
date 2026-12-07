<?php
declare(strict_types=1);

final class PostLike
{
    public static function isLiked(int $postId, int $userId): bool
    {
        $stmt = Database::connection()->prepare('SELECT 1 FROM post_likes WHERE post_id = ? AND user_id = ? LIMIT 1');
        $stmt->execute([$postId, $userId]);
        return (bool)$stmt->fetchColumn();
    }

    public static function toggle(int $postId, int $userId): array
    {
        $pdo = Database::connection();
        if (self::isLiked($postId, $userId)) {
            $stmt = $pdo->prepare('DELETE FROM post_likes WHERE post_id = ? AND user_id = ?');
            $stmt->execute([$postId, $userId]);
            $liked = false;
        } else {
            $stmt = $pdo->prepare('INSERT IGNORE INTO post_likes (post_id, user_id, created_at) VALUES (?, ?, NOW())');
            $stmt->execute([$postId, $userId]);
            $liked = true;
        }
        $countStmt = $pdo->prepare('SELECT COUNT(*) FROM post_likes WHERE post_id = ?');
        $countStmt->execute([$postId]);
        return ['liked' => $liked, 'count' => (int)$countStmt->fetchColumn()];
    }

    public static function countForPost(int $postId): int
    {
        $stmt = Database::connection()->prepare('SELECT COUNT(*) FROM post_likes WHERE post_id = ?');
        $stmt->execute([$postId]);
        return (int)$stmt->fetchColumn();
    }
}
