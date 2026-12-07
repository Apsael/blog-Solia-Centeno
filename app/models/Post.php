<?php
declare(strict_types=1);

final class Post
{
    public static function published(int $limit, int $offset = 0, ?string $category = null): array
    {
        $params = [];
        $where = "WHERE p.status = 'published'";
        if ($category) {
            $where .= ' AND p.category = :category';
            $params[':category'] = $category;
        }
        $sql = "SELECT p.*, u.name AS author_name,
                (SELECT COUNT(*) FROM post_likes pl WHERE pl.post_id = p.id) AS likes_count,
                (SELECT COUNT(*) FROM comments c WHERE c.post_id = p.id AND c.status = 'approved') AS comments_count
                FROM posts p
                LEFT JOIN users u ON u.id = p.author_id
                $where
                ORDER BY p.published_at DESC, p.created_at DESC
                LIMIT :limit OFFSET :offset";
        $stmt = Database::connection()->prepare($sql);
        foreach ($params as $k => $v) $stmt->bindValue($k, $v);
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public static function countPublished(?string $category = null): int
    {
        $sql = "SELECT COUNT(*) FROM posts p WHERE p.status = 'published'";
        $params = [];
        if ($category) { $sql .= ' AND p.category = ?'; $params[] = $category; }
        $stmt = Database::connection()->prepare($sql);
        $stmt->execute($params);
        return (int)$stmt->fetchColumn();
    }

    public static function findBySlug(string $slug): ?array
    {
        $stmt = Database::connection()->prepare(
            "SELECT p.*, u.name AS author_name,
             (SELECT COUNT(*) FROM post_likes pl WHERE pl.post_id = p.id) AS likes_count,
             (SELECT COUNT(*) FROM comments c WHERE c.post_id = p.id AND c.status = 'approved') AS comments_count
             FROM posts p LEFT JOIN users u ON u.id = p.author_id
             WHERE p.slug = ? LIMIT 1"
        );
        $stmt->execute([$slug]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public static function findById(int $id): ?array
    {
        $stmt = Database::connection()->prepare('SELECT * FROM posts WHERE id = ? LIMIT 1');
        $stmt->execute([$id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public static function allForAdmin(): array
    {
        $stmt = Database::connection()->query(
            "SELECT p.*, u.name AS author_name,
             (SELECT COUNT(*) FROM post_likes pl WHERE pl.post_id = p.id) AS likes_count,
             (SELECT COUNT(*) FROM comments c WHERE c.post_id = p.id AND c.status = 'approved') AS comments_count
             FROM posts p LEFT JOIN users u ON u.id = p.author_id
             ORDER BY p.created_at DESC"
        );
        return $stmt->fetchAll();
    }

    public static function latest(int $limit = 3): array
    {
        return self::published($limit, 0, null);
    }

    public static function create(array $data): int
    {
        $stmt = Database::connection()->prepare(
            "INSERT INTO posts (author_id, title, slug, excerpt, content, cover_image, category, status, published_at, created_at, updated_at)
             VALUES (:author_id, :title, :slug, :excerpt, :content, :cover_image, :category, :status, :published_at, NOW(), NOW())"
        );
        $stmt->execute([
            ':author_id' => $data['author_id'],
            ':title' => $data['title'],
            ':slug' => $data['slug'],
            ':excerpt' => $data['excerpt'],
            ':content' => $data['content'],
            ':cover_image' => $data['cover_image'],
            ':category' => $data['category'],
            ':status' => $data['status'],
            ':published_at' => $data['published_at'],
        ]);
        return (int)Database::connection()->lastInsertId();
    }

    public static function update(int $id, array $data): void
    {
        $stmt = Database::connection()->prepare(
            "UPDATE posts SET title=:title, slug=:slug, excerpt=:excerpt, content=:content, cover_image=:cover_image,
             category=:category, status=:status, published_at=:published_at, updated_at=NOW() WHERE id=:id"
        );
        $stmt->execute([
            ':title' => $data['title'],
            ':slug' => $data['slug'],
            ':excerpt' => $data['excerpt'],
            ':content' => $data['content'],
            ':cover_image' => $data['cover_image'],
            ':category' => $data['category'],
            ':status' => $data['status'],
            ':published_at' => $data['published_at'],
            ':id' => $id,
        ]);
    }

    public static function delete(int $id): void
    {
        $stmt = Database::connection()->prepare('DELETE FROM posts WHERE id = ?');
        $stmt->execute([$id]);
    }

    public static function incrementViews(int $id): void
    {
        $stmt = Database::connection()->prepare('UPDATE posts SET views = views + 1 WHERE id = ?');
        $stmt->execute([$id]);
    }

    public static function categories(): array
    {
        $stmt = Database::connection()->query("SELECT DISTINCT category FROM posts WHERE status='published' AND category IS NOT NULL AND category <> '' ORDER BY category ASC");
        return array_column($stmt->fetchAll(), 'category');
    }

    public static function topByLikes(int $limit = 5): array
    {
        $stmt = Database::connection()->prepare(
            "SELECT p.id, p.title, p.slug, p.cover_image, p.published_at,
             COUNT(pl.id) AS likes_count,
             (SELECT COUNT(*) FROM comments c WHERE c.post_id = p.id AND c.status='approved') AS comments_count
             FROM posts p
             LEFT JOIN post_likes pl ON pl.post_id = p.id
             WHERE p.status = 'published'
             GROUP BY p.id
             ORDER BY likes_count DESC, p.published_at DESC
             LIMIT :limit"
        );
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public static function countAll(): int
    {
        return (int)Database::connection()->query('SELECT COUNT(*) FROM posts')->fetchColumn();
    }
}
