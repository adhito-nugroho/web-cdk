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
