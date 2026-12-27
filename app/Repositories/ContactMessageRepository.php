<?php

declare(strict_types=1);

namespace App\Repositories;

final class ContactMessageRepository extends BaseRepository
{
    public function countUnread(): int
    {
        $row = $this->fetchOne(
            'SELECT COUNT(*) AS total FROM contact_messages WHERE is_read = 0'
        );

        return (int) ($row['total'] ?? 0);
    }
}
