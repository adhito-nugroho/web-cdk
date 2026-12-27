<?php

declare(strict_types=1);

namespace App\Repositories;

final class DocumentRepository extends BaseRepository
{
    /** @return array<int, array<string, mixed>> */
    public function latestPublished(int $limit = 4): array
    {
        $limit = $this->limit($limit);
        if ($limit === 0) {
            return [];
        }

        $sql = <<<'SQL'
            SELECT
                id,
                title,
                type,
                number,
                published_at,
                uploaded_at,
                file_path,
                original_name,
                mime_type,
                file_size,
                updated_at
            FROM documents
            WHERE status = 'published'
            ORDER BY published_at DESC, uploaded_at DESC, id DESC
            LIMIT %d
            SQL;

        return $this->fetchAll(sprintf($sql, $limit));
    }
}
