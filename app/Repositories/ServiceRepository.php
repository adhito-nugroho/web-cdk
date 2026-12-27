<?php

declare(strict_types=1);

namespace App\Repositories;

final class ServiceRepository extends BaseRepository
{
    /** @return array<int, array<string, mixed>> */
    public function published(int $limit = 4): array
    {
        $limit = $this->limit($limit);
        if ($limit === 0) {
            return [];
        }

        $sql = <<<'SQL'
            SELECT
                s.id,
                s.name,
                s.slug,
                s.description,
                s.sort_order,
                s.updated_at,
                u.name AS organization_unit_name
            FROM services s
            INNER JOIN organization_units u ON u.id = s.organization_unit_id
            WHERE s.status = 'published'
            ORDER BY s.sort_order ASC, s.name ASC
            LIMIT %d
            SQL;

        return $this->fetchAll(sprintf($sql, $limit));
    }
}
