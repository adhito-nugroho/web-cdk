<?php

declare(strict_types=1);

namespace App\Repositories;

final class NewsRepository extends BaseRepository
{
    /** @return array<int, array<string, mixed>> */
    public function latestPublished(int $limit = 3): array
    {
        $limit = $this->limit($limit);
        if ($limit === 0) {
            return [];
        }

        $sql = <<<'SQL'
            SELECT
                n.id,
                n.title,
                n.slug,
                n.excerpt,
                n.image_path,
                n.image_alt,
                n.source_name,
                n.source_url,
                n.published_at,
                n.updated_at,
                c.name AS category_name,
                c.slug AS category_slug,
                c.color AS category_color
            FROM news n
            INNER JOIN news_categories c ON c.id = n.category_id
            WHERE n.status = 'published'
              AND n.published_at IS NOT NULL
              AND n.published_at <= :now
            ORDER BY n.published_at DESC, n.id DESC
            LIMIT %d
            SQL;

        return $this->fetchAll(sprintf($sql, $limit), [
            'now' => date('Y-m-d H:i:s'),
        ]);
    }

    public function countPublished(?string $categorySlug = null, string $search = ''): int
    {
        [$where, $params] = $this->publishedFilter($categorySlug, $search);

        $row = $this->fetchOne(
            "SELECT COUNT(*) AS total
             FROM news n
             INNER JOIN news_categories c ON c.id = n.category_id
             WHERE {$where}",
            $params
        );

        return (int) ($row['total'] ?? 0);
    }

    /** @return array<int, array<string, mixed>> */
    public function publishedPage(
        int $limit,
        int $offset,
        ?string $categorySlug = null,
        string $search = ''
    ): array {
        $limit = max(1, min($limit, 50));
        $offset = max(0, $offset);
        [$where, $params] = $this->publishedFilter($categorySlug, $search);

        $sql = <<<SQL
            SELECT
                n.id,
                n.title,
                n.slug,
                n.excerpt,
                n.image_path,
                n.image_alt,
                n.source_name,
                n.source_url,
                n.published_at,
                n.updated_at,
                c.name AS category_name,
                c.slug AS category_slug,
                c.color AS category_color
            FROM news n
            INNER JOIN news_categories c ON c.id = n.category_id
            WHERE {$where}
            ORDER BY n.published_at DESC, n.id DESC
            LIMIT %d OFFSET %d
            SQL;

        return $this->fetchAll(sprintf($sql, $limit, $offset), $params);
    }

    /** @return array<string, mixed>|null */
    public function findPublishedBySlug(string $slug): ?array
    {
        $sql = <<<'SQL'
            SELECT
                n.id,
                n.title,
                n.slug,
                n.excerpt,
                n.content,
                n.image_path,
                n.image_alt,
                n.source_name,
                n.source_url,
                n.published_at,
                n.created_at,
                n.updated_at,
                c.name AS category_name,
                c.slug AS category_slug,
                c.color AS category_color
            FROM news n
            INNER JOIN news_categories c ON c.id = n.category_id
            WHERE n.slug = :slug
              AND n.status = 'published'
              AND n.published_at IS NOT NULL
              AND n.published_at <= :now
            LIMIT 1
            SQL;

        return $this->fetchOne($sql, [
            'slug' => $slug,
            'now' => date('Y-m-d H:i:s'),
        ]);
    }

    public function countAll(?string $status = null, string $search = ''): int
    {
        [$where, $params] = $this->adminFilter($status, $search);

        $row = $this->fetchOne(
            "SELECT COUNT(*) AS total
             FROM news n
             INNER JOIN news_categories c ON c.id = n.category_id
             WHERE {$where}",
            $params
        );

        return (int) ($row['total'] ?? 0);
    }

    /** @return array<int, array<string, mixed>> */
    public function adminPage(int $limit, int $offset, ?string $status = null, string $search = ''): array
    {
        $limit = max(1, min($limit, 100));
        $offset = max(0, $offset);
        [$where, $params] = $this->adminFilter($status, $search);

        $sql = <<<SQL
            SELECT
                n.id,
                n.category_id,
                n.title,
                n.slug,
                n.excerpt,
                n.image_path,
                n.image_alt,
                n.source_name,
                n.source_url,
                n.is_external,
                n.published_at,
                n.status,
                n.created_at,
                n.updated_at,
                c.name AS category_name,
                c.slug AS category_slug,
                c.color AS category_color
            FROM news n
            INNER JOIN news_categories c ON c.id = n.category_id
            WHERE {$where}
            ORDER BY n.updated_at DESC, n.id DESC
            LIMIT %d OFFSET %d
            SQL;

        return $this->fetchAll(sprintf($sql, $limit, $offset), $params);
    }

    /** @return array<string, mixed>|null */
    public function findById(int $id): ?array
    {
        return $this->fetchOne(
            <<<'SQL'
            SELECT
                n.id,
                n.category_id,
                n.title,
                n.slug,
                n.excerpt,
                n.content,
                n.image_path,
                n.image_alt,
                n.source_name,
                n.source_url,
                n.is_external,
                n.published_at,
                n.status,
                n.created_by,
                n.updated_by,
                n.created_at,
                n.updated_at,
                c.name AS category_name,
                c.slug AS category_slug,
                c.color AS category_color
            FROM news n
            INNER JOIN news_categories c ON c.id = n.category_id
            WHERE n.id = :id
            LIMIT 1
            SQL,
            ['id' => $id]
        );
    }

    public function slugExists(string $slug, ?int $exceptId = null): bool
    {
        if ($exceptId !== null && $exceptId > 0) {
            $row = $this->fetchOne(
                'SELECT id FROM news WHERE slug = :slug AND id <> :id LIMIT 1',
                ['slug' => $slug, 'id' => $exceptId]
            );
        } else {
            $row = $this->fetchOne(
                'SELECT id FROM news WHERE slug = :slug LIMIT 1',
                ['slug' => $slug]
            );
        }

        return $row !== null;
    }

    public function create(array $data): int
    {
        $statement = $this->db->prepare(
            <<<'SQL'
            INSERT INTO news
                (category_id, title, slug, excerpt, content, image_path, image_alt,
                 source_name, source_url, is_external, published_at, status,
                 created_by, updated_by)
            VALUES
                (:category_id, :title, :slug, :excerpt, :content, :image_path, :image_alt,
                 :source_name, :source_url, :is_external, :published_at, :status,
                 :created_by, :updated_by)
            SQL
        );
        $statement->execute([
            'category_id' => $data['category_id'],
            'title' => $data['title'],
            'slug' => $data['slug'],
            'excerpt' => $data['excerpt'],
            'content' => $data['content'],
            'image_path' => $data['image_path'],
            'image_alt' => $data['image_alt'],
            'source_name' => $data['source_name'],
            'source_url' => $data['source_url'],
            'is_external' => !empty($data['is_external']) ? 1 : 0,
            'published_at' => $data['published_at'],
            'status' => $data['status'],
            'created_by' => $data['created_by'],
            'updated_by' => $data['updated_by'],
        ]);

        return (int) $this->db->lastInsertId();
    }

    public function update(int $id, array $data): bool
    {
        $statement = $this->db->prepare(
            <<<'SQL'
            UPDATE news
            SET category_id = :category_id,
                title = :title,
                excerpt = :excerpt,
                content = :content,
                image_path = :image_path,
                image_alt = :image_alt,
                source_name = :source_name,
                source_url = :source_url,
                is_external = :is_external,
                published_at = :published_at,
                status = :status,
                updated_by = :updated_by
            WHERE id = :id
            SQL
        );
        $statement->execute([
            'id' => $id,
            'category_id' => $data['category_id'],
            'title' => $data['title'],
            'excerpt' => $data['excerpt'],
            'content' => $data['content'],
            'image_path' => $data['image_path'],
            'image_alt' => $data['image_alt'],
            'source_name' => $data['source_name'],
            'source_url' => $data['source_url'],
            'is_external' => !empty($data['is_external']) ? 1 : 0,
            'published_at' => $data['published_at'],
            'status' => $data['status'],
            'updated_by' => $data['updated_by'],
        ]);

        return $statement->rowCount() >= 0;
    }

    public function delete(int $id): bool
    {
        $statement = $this->db->prepare('DELETE FROM news WHERE id = :id');
        $statement->execute(['id' => $id]);

        return $statement->rowCount() > 0;
    }

    public function countByImagePath(string $path, ?int $exceptId = null): int
    {
        if ($exceptId !== null && $exceptId > 0) {
            $row = $this->fetchOne(
                'SELECT COUNT(*) AS total FROM news WHERE image_path = :path AND id <> :id',
                ['path' => $path, 'id' => $exceptId]
            );
        } else {
            $row = $this->fetchOne(
                'SELECT COUNT(*) AS total FROM news WHERE image_path = :path',
                ['path' => $path]
            );
        }

        return (int) ($row['total'] ?? 0);
    }

    /**
     * @return array{0: string, 1: array<string, mixed>}
     */
    private function adminFilter(?string $status, string $search): array
    {
        $where = ['1 = 1'];
        $params = [];

        if ($status === 'draft' || $status === 'published') {
            $where[] = 'n.status = :status';
            $params['status'] = $status;
        }

        if ($search !== '') {
            $pattern = $this->likePattern($search);
            $where[] = "(n.title LIKE :search_title ESCAPE '!'
                         OR COALESCE(n.excerpt, '') LIKE :search_excerpt ESCAPE '!')";
            $params['search_title'] = $pattern;
            $params['search_excerpt'] = $pattern;
        }

        return [implode(' AND ', $where), $params];
    }

    /**
     * @return array{0: string, 1: array<string, mixed>}
     */
    private function publishedFilter(?string $categorySlug, string $search): array
    {
        $where = [
            "n.status = 'published'",
            'n.published_at IS NOT NULL',
            'n.published_at <= :now',
        ];
        $params = ['now' => date('Y-m-d H:i:s')];

        if ($categorySlug !== null && $categorySlug !== '') {
            $where[] = 'c.slug = :category_slug';
            $params['category_slug'] = $categorySlug;
        }

        if ($search !== '') {
            $pattern = $this->likePattern($search);
            $where[] = "(n.title LIKE :search_title ESCAPE '!'
                         OR COALESCE(n.excerpt, '') LIKE :search_excerpt ESCAPE '!')";
            $params['search_title'] = $pattern;
            $params['search_excerpt'] = $pattern;
        }

        return [implode(' AND ', $where), $params];
    }

    /**
     * Pola LIKE dengan karakter wildcard pengguna di-escape memakai karakter
     * tanda seru agar pencarian mencocokkan teks apa adanya.
     */
    private function likePattern(string $search): string
    {
        $escaped = str_replace(['!', '%', '_'], ['!!', '!%', '!_'], $search);

        return '%' . $escaped . '%';
    }
}
