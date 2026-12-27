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
}
