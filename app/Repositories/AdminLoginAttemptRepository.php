<?php

declare(strict_types=1);

namespace App\Repositories;

final class AdminLoginAttemptRepository extends BaseRepository
{
    /** @return array<int, string> Daftar waktu percobaan gagal, terlama lebih dahulu. */
    public function recentFailures(string $username, string $ipAddress, string $since): array
    {
        $rows = $this->fetchAll(
            <<<'SQL'
            SELECT attempted_at
            FROM admin_login_attempts
            WHERE username = :username
              AND ip_address = :ip_address
              AND succeeded = 0
              AND attempted_at >= :since
            ORDER BY attempted_at ASC, id ASC
            SQL,
            [
                'username' => $username,
                'ip_address' => $ipAddress,
                'since' => $since,
            ]
        );

        return array_map(static fn (array $row): string => (string) $row['attempted_at'], $rows);
    }

    public function record(string $username, string $ipAddress, bool $succeeded): void
    {
        $statement = $this->db->prepare(
            <<<'SQL'
            INSERT INTO admin_login_attempts (username, ip_address, succeeded, attempted_at)
            VALUES (:username, :ip_address, :succeeded, :attempted_at)
            SQL
        );
        $statement->execute([
            'username' => $username,
            'ip_address' => $ipAddress,
            'succeeded' => $succeeded ? 1 : 0,
            'attempted_at' => date('Y-m-d H:i:s'),
        ]);
    }

    public function clearFailures(string $username, string $ipAddress): void
    {
        $statement = $this->db->prepare(
            <<<'SQL'
            DELETE FROM admin_login_attempts
            WHERE username = :username
              AND ip_address = :ip_address
              AND succeeded = 0
            SQL
        );
        $statement->execute([
            'username' => $username,
            'ip_address' => $ipAddress,
        ]);
    }
}
