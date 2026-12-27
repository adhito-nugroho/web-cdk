<?php

declare(strict_types=1);

namespace App\Repositories;

final class OrganizationUnitRepository extends BaseRepository
{
    /** @return array<int, array<string, mixed>> */
    public function allOrdered(): array
    {
        return $this->fetchAll(
            <<<'SQL'
            SELECT
                id,
                name,
                slug,
                unit_type,
                duties,
                functions,
                leader_title,
                sort_order,
                parent_id,
                legal_reference
            FROM organization_units
            ORDER BY sort_order ASC, id ASC
            SQL
        );
    }
}
