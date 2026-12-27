<?php

declare(strict_types=1);

namespace App\Repositories;

final class NewsCategoryRepository extends BaseRepository
{
    /** @return array<int, array<string, mixed>> */
    public function active(): array
    {
        return $this->fetchAll(
            <<<'SQL'
            SELECT id, name, slug, color, sort_order
            FROM news_categories
            WHERE is_active = 1
            ORDER BY sort_order ASC, name ASC
            SQL
        );
    }
}
