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

    public function countAll(?string $status = null, string $search = ''): int
    {
        [$where, $params] = $this->adminFilter($status, $search);
        $row = $this->fetchOne("SELECT COUNT(*) AS total FROM documents WHERE {$where}", $params);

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
                created_at,
                updated_at
            FROM documents
            WHERE {$where}
            ORDER BY updated_at DESC, id DESC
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
                created_by,
                updated_by,
                created_at,
                updated_at
            FROM documents
            WHERE id = :id
            LIMIT 1
            SQL,
            ['id' => $id]
        );
    }

    public function create(array $data): int
    {
        $statement = $this->db->prepare(
            <<<'SQL'
            INSERT INTO documents
                (title, type, number, published_at, uploaded_at, file_path, original_name,
                 mime_type, file_size, description, status, created_by, updated_by)
            VALUES
                (:title, :type, :number, :published_at, :uploaded_at, :file_path, :original_name,
                 :mime_type, :file_size, :description, :status, :created_by, :updated_by)
            SQL
        );
        $statement->execute([
            'title' => $data['title'],
            'type' => $data['type'],
            'number' => $data['number'],
            'published_at' => $data['published_at'],
            'uploaded_at' => $data['uploaded_at'],
            'file_path' => $data['file_path'],
            'original_name' => $data['original_name'],
            'mime_type' => $data['mime_type'],
            'file_size' => $data['file_size'],
            'description' => $data['description'],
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
            UPDATE documents
            SET title = :title,
                type = :type,
                number = :number,
                published_at = :published_at,
                uploaded_at = :uploaded_at,
                file_path = :file_path,
                original_name = :original_name,
                mime_type = :mime_type,
                file_size = :file_size,
                description = :description,
                status = :status,
                updated_by = :updated_by
            WHERE id = :id
            SQL
        );
        $statement->execute([
            'id' => $id,
            'title' => $data['title'],
            'type' => $data['type'],
            'number' => $data['number'],
            'published_at' => $data['published_at'],
            'uploaded_at' => $data['uploaded_at'],
            'file_path' => $data['file_path'],
            'original_name' => $data['original_name'],
            'mime_type' => $data['mime_type'],
            'file_size' => $data['file_size'],
            'description' => $data['description'],
            'status' => $data['status'],
            'updated_by' => $data['updated_by'],
        ]);

        return $statement->rowCount() >= 0;
    }

    public function delete(int $id): bool
    {
        $statement = $this->db->prepare('DELETE FROM documents WHERE id = :id');
        $statement->execute(['id' => $id]);

        return $statement->rowCount() > 0;
    }

    public function countByFilePath(string $filePath, ?int $exceptId = null): int
    {
        if ($exceptId !== null && $exceptId > 0) {
            $row = $this->fetchOne(
                'SELECT COUNT(*) AS total FROM documents WHERE file_path = :file_path AND id <> :id',
                ['file_path' => $filePath, 'id' => $exceptId]
            );
        } else {
            $row = $this->fetchOne(
                'SELECT COUNT(*) AS total FROM documents WHERE file_path = :file_path',
                ['file_path' => $filePath]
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
            $where[] = 'status = :status';
            $params['status'] = $status;
        }

        if ($search !== '') {
            $escaped = str_replace(['!', '%', '_'], ['!!', '!%', '!_'], $search);
            $pattern = '%' . $escaped . '%';
            $where[] = "(title LIKE :search_title ESCAPE '!' OR COALESCE(number, '') LIKE :search_number ESCAPE '!')";
            $params['search_title'] = $pattern;
            $params['search_number'] = $pattern;
        }

        return [implode(' AND ', $where), $params];
    }
}
