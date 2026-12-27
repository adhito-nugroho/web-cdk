<?php

declare(strict_types=1);

namespace App\Repositories;

final class StatisticRepository extends BaseRepository
{
    /** @return array<int, array<string, mixed>> */
    public function homeHighlights(int $limit = 4): array
    {
        $limit = $this->limit($limit);
        if ($limit === 0) {
            return [];
        }

        $sql = <<<'SQL'
            SELECT
                id,
                region,
                indicator,
                numeric_value,
                unit,
                period_label,
                source_name,
                updated_date,
                notes,
                sort_order,
                updated_at
            FROM statistics
            WHERE status = 'published'
              AND display_on_home = 1
            ORDER BY sort_order ASC, updated_date DESC, id DESC
            LIMIT %d
            SQL;

        return $this->fetchAll(sprintf($sql, $limit));
    }

    public function countAll(?string $status = null, string $search = ''): int
    {
        [$where, $params] = $this->adminFilter($status, $search);
        $row = $this->fetchOne("SELECT COUNT(*) AS total FROM statistics WHERE {$where}", $params);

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
                region,
                indicator,
                numeric_value,
                unit,
                period_label,
                source_name,
                updated_date,
                status,
                display_on_home,
                sort_order,
                notes,
                created_at,
                updated_at
            FROM statistics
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
                region,
                indicator,
                numeric_value,
                unit,
                period_label,
                source_name,
                updated_date,
                status,
                display_on_home,
                sort_order,
                notes,
                created_at,
                updated_at
            FROM statistics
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
            INSERT INTO statistics
                (region, indicator, numeric_value, unit, period_label, source_name,
                 updated_date, status, display_on_home, sort_order, notes)
            VALUES
                (:region, :indicator, :numeric_value, :unit, :period_label, :source_name,
                 :updated_date, :status, :display_on_home, :sort_order, :notes)
            SQL
        );
        $statement->execute([
            'region' => $data['region'],
            'indicator' => $data['indicator'],
            'numeric_value' => $data['numeric_value'],
            'unit' => $data['unit'],
            'period_label' => $data['period_label'],
            'source_name' => $data['source_name'],
            'updated_date' => $data['updated_date'],
            'status' => $data['status'],
            'display_on_home' => !empty($data['display_on_home']) ? 1 : 0,
            'sort_order' => $data['sort_order'],
            'notes' => $data['notes'],
        ]);

        return (int) $this->db->lastInsertId();
    }

    public function update(int $id, array $data): bool
    {
        $statement = $this->db->prepare(
            <<<'SQL'
            UPDATE statistics
            SET region = :region,
                indicator = :indicator,
                numeric_value = :numeric_value,
                unit = :unit,
                period_label = :period_label,
                source_name = :source_name,
                updated_date = :updated_date,
                status = :status,
                display_on_home = :display_on_home,
                sort_order = :sort_order,
                notes = :notes
            WHERE id = :id
            SQL
        );
        $statement->execute([
            'id' => $id,
            'region' => $data['region'],
            'indicator' => $data['indicator'],
            'numeric_value' => $data['numeric_value'],
            'unit' => $data['unit'],
            'period_label' => $data['period_label'],
            'source_name' => $data['source_name'],
            'updated_date' => $data['updated_date'],
            'status' => $data['status'],
            'display_on_home' => !empty($data['display_on_home']) ? 1 : 0,
            'sort_order' => $data['sort_order'],
            'notes' => $data['notes'],
        ]);

        return $statement->rowCount() >= 0;
    }

    public function delete(int $id): bool
    {
        $statement = $this->db->prepare('DELETE FROM statistics WHERE id = :id');
        $statement->execute(['id' => $id]);

        return $statement->rowCount() > 0;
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
            $where[] = "(indicator LIKE :search_indicator ESCAPE '!'
                         OR region LIKE :search_region ESCAPE '!'
                         OR source_name LIKE :search_source ESCAPE '!')";
            $params['search_indicator'] = $pattern;
            $params['search_region'] = $pattern;
            $params['search_source'] = $pattern;
        }

        return [implode(' AND ', $where), $params];
    }
}
