<?php

declare(strict_types=1);

namespace App\Repositories;

final class SettingRepository extends BaseRepository
{
    /** @return array<string, string|null> */
    public function all(): array
    {
        $rows = $this->fetchAll('SELECT setting_key, setting_value FROM settings ORDER BY setting_key');
        $settings = [];

        foreach ($rows as $row) {
            $settings[(string) $row['setting_key']] = $row['setting_value'] === null
                ? null
                : (string) $row['setting_value'];
        }

        return $settings;
    }
}
