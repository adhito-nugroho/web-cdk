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

    public function countPublished(): int
    {
        $row = $this->fetchOne(
            "SELECT COUNT(*) AS total FROM documents WHERE status = 'published'"
        );

        return (int) ($row['total'] ?? 0);
    }

    /** @return array<int, array<string, mixed>> */
    public function publishedPage(int $limit, int $offset): array
    {
        $limit = max(1, min($limit, 50));
        $offset = max(0, $offset);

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
                description,
                updated_at
            FROM documents
            WHERE status = 'published'
            ORDER BY published_at DESC, uploaded_at DESC, id DESC
            LIMIT %d OFFSET %d
            SQL;

        return $this->fetchAll(sprintf($sql, $limit, $offset));
    }

    /** @return array<string, mixed>|null */
    public function findPublishedById(int $id): ?array
    {
        return $this->fetchOne(
            <<<'SQL'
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
                description,
                status,
                updated_at
            FROM documents
            WHERE id = :id
              AND status = 'published'
            LIMIT 1
            SQL,
            ['id' => $id]
        );
    }
}
