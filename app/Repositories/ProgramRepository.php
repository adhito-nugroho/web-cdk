<?php

declare(strict_types=1);

namespace App\Repositories;

final class ProgramRepository extends BaseRepository
{
    /** @return array<int, array<string, mixed>> */
    public function published(int $limit = 3): array
    {
        $limit = $this->limit($limit);
        if ($limit === 0) {
            return [];
        }

        $sql = <<<'SQL'
            SELECT
                p.id,
                p.name,
                p.slug,
                p.description,
                p.image_path,
                p.image_alt,
                p.sort_order,
                p.updated_at,
                u.name AS organization_unit_name
            FROM programs p
            INNER JOIN organization_units u ON u.id = p.organization_unit_id
            WHERE p.status = 'published'
            ORDER BY p.sort_order ASC, p.name ASC
            LIMIT %d
            SQL;

        return $this->fetchAll(sprintf($sql, $limit));
    }
}
