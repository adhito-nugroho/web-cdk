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
}
