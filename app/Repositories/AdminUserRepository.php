<?php

declare(strict_types=1);

namespace App\Repositories;

final class AdminUserRepository extends BaseRepository
{
    /** @return array<string, mixed>|null */
    public function findByUsername(string $username): ?array
    {
        return $this->fetchOne(
            <<<'SQL'
            SELECT id, name, username, password_hash, role, is_active, last_login_at, created_at, updated_at
            FROM admin_users
            WHERE username = :username
            LIMIT 1
            SQL,
            ['username' => $username]
        );
    }

    /** @return array<string, mixed>|null */
    public function findById(int $id): ?array
    {
        return $this->fetchOne(
            <<<'SQL'
            SELECT id, name, username, password_hash, role, is_active, last_login_at, created_at, updated_at
            FROM admin_users
            WHERE id = :id
            LIMIT 1
            SQL,
            ['id' => $id]
        );
    }

    /** @return array<int, array<string, mixed>> */
    public function allOrdered(): array
    {
        return $this->fetchAll(
            <<<'SQL'
            SELECT id, name, username, role, is_active, last_login_at, created_at, updated_at
            FROM admin_users
            ORDER BY is_active DESC, name ASC, id ASC
            SQL
        );
    }

    public function usernameExists(string $username, ?int $exceptId = null): bool
    {
        if ($exceptId !== null && $exceptId > 0) {
            $row = $this->fetchOne(
                'SELECT id FROM admin_users WHERE username = :username AND id <> :id LIMIT 1',
                ['username' => $username, 'id' => $exceptId]
            );
        } else {
            $row = $this->fetchOne(
                'SELECT id FROM admin_users WHERE username = :username LIMIT 1',
                ['username' => $username]
            );
        }

        return $row !== null;
    }

    public function create(array $data): int
    {
        $statement = $this->db->prepare(
            <<<'SQL'
            INSERT INTO admin_users (name, username, password_hash, role, is_active)
            VALUES (:name, :username, :password_hash, :role, :is_active)
            SQL
        );
        $statement->execute([
            'name' => $data['name'],
            'username' => $data['username'],
            'password_hash' => $data['password_hash'],
            'role' => $data['role'],
            'is_active' => !empty($data['is_active']) ? 1 : 0,
        ]);

        return (int) $this->db->lastInsertId();
    }

    public function update(int $id, array $data): bool
    {
        $statement = $this->db->prepare(
            <<<'SQL'
            UPDATE admin_users
            SET name = :name,
                username = :username,
                password_hash = :password_hash,
                role = :role,
                is_active = :is_active
            WHERE id = :id
            SQL
        );
        $statement->execute([
            'id' => $id,
            'name' => $data['name'],
            'username' => $data['username'],
            'password_hash' => $data['password_hash'],
            'role' => $data['role'],
            'is_active' => !empty($data['is_active']) ? 1 : 0,
        ]);

        return $statement->rowCount() >= 0;
    }

    public function recordLogin(int $id): void
    {
        $statement = $this->db->prepare(
            'UPDATE admin_users SET last_login_at = :last_login_at, updated_at = updated_at WHERE id = :id'
        );
        $statement->execute(['id' => $id, 'last_login_at' => date('Y-m-d H:i:s')]);
    }

    public function updatePasswordHash(int $id, string $passwordHash): bool
    {
        $statement = $this->db->prepare(
            'UPDATE admin_users SET password_hash = :password_hash WHERE id = :id'
        );

        return $statement->execute(['id' => $id, 'password_hash' => $passwordHash]);
    }

    public function countActiveSuperAdmins(?int $excludeId = null): int
    {
        if ($excludeId !== null && $excludeId > 0) {
            $row = $this->fetchOne(
                "SELECT COUNT(*) AS total FROM admin_users
                 WHERE role = 'super_admin' AND is_active = 1 AND id <> :id",
                ['id' => $excludeId]
            );
        } else {
            $row = $this->fetchOne(
                "SELECT COUNT(*) AS total FROM admin_users WHERE role = 'super_admin' AND is_active = 1"
            );
        }

        return (int) ($row['total'] ?? 0);
    }
}
