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

    /** @return array<int, array<string, mixed>> */
    public function allOrdered(): array
    {
        return $this->fetchAll(
            <<<'SQL'
            SELECT
                c.id,
                c.name,
                c.slug,
                c.color,
                c.is_active,
                c.sort_order,
                c.created_at,
                c.updated_at,
                (SELECT COUNT(*) FROM news n WHERE n.category_id = c.id) AS news_count
            FROM news_categories c
            ORDER BY c.sort_order ASC, c.name ASC, c.id ASC
            SQL
        );
    }

    /** @return array<string, mixed>|null */
    public function findById(int $id): ?array
    {
        return $this->fetchOne(
            <<<'SQL'
            SELECT id, name, slug, color, is_active, sort_order, created_at, updated_at
            FROM news_categories
            WHERE id = :id
            LIMIT 1
            SQL,
            ['id' => $id]
        );
    }

    public function nameExists(string $name, ?int $exceptId = null): bool
    {
        if ($exceptId !== null && $exceptId > 0) {
            $row = $this->fetchOne(
                'SELECT id FROM news_categories WHERE name = :name AND id <> :id LIMIT 1',
                ['name' => $name, 'id' => $exceptId]
            );
        } else {
            $row = $this->fetchOne(
                'SELECT id FROM news_categories WHERE name = :name LIMIT 1',
                ['name' => $name]
            );
        }

        return $row !== null;
    }

    public function slugExists(string $slug, ?int $exceptId = null): bool
    {
        if ($exceptId !== null && $exceptId > 0) {
            $row = $this->fetchOne(
                'SELECT id FROM news_categories WHERE slug = :slug AND id <> :id LIMIT 1',
                ['slug' => $slug, 'id' => $exceptId]
            );
        } else {
            $row = $this->fetchOne(
                'SELECT id FROM news_categories WHERE slug = :slug LIMIT 1',
                ['slug' => $slug]
            );
        }

        return $row !== null;
    }

    public function countNews(int $id): int
    {
        $row = $this->fetchOne(
            'SELECT COUNT(*) AS total FROM news WHERE category_id = :id',
            ['id' => $id]
        );

        return (int) ($row['total'] ?? 0);
    }

    public function create(array $data): int
    {
        $statement = $this->db->prepare(
            <<<'SQL'
            INSERT INTO news_categories (name, slug, color, is_active, sort_order)
            VALUES (:name, :slug, :color, :is_active, :sort_order)
            SQL
        );
        $statement->execute([
            'name' => $data['name'],
            'slug' => $data['slug'],
            'color' => $data['color'],
            'is_active' => !empty($data['is_active']) ? 1 : 0,
            'sort_order' => $data['sort_order'],
        ]);

        return (int) $this->db->lastInsertId();
    }

    public function update(int $id, array $data): bool
    {
        $statement = $this->db->prepare(
            <<<'SQL'
            UPDATE news_categories
            SET name = :name,
                color = :color,
                is_active = :is_active,
                sort_order = :sort_order
            WHERE id = :id
            SQL
        );
        $statement->execute([
            'id' => $id,
            'name' => $data['name'],
            'color' => $data['color'],
            'is_active' => !empty($data['is_active']) ? 1 : 0,
            'sort_order' => $data['sort_order'],
        ]);

        return $statement->rowCount() >= 0;
    }

    public function delete(int $id): bool
    {
        $statement = $this->db->prepare('DELETE FROM news_categories WHERE id = :id');
        $statement->execute(['id' => $id]);

        return $statement->rowCount() > 0;
    }

    /**
     * Memindahkan seluruh berita ke kategori lain lalu menghapus kategori asal
     * dalam satu transaksi.
     */
    public function deleteWithTransfer(int $id, int $transferTo): bool
    {
        $this->db->beginTransaction();

        try {
            $update = $this->db->prepare(
                'UPDATE news SET category_id = :new_category_id, updated_at = updated_at WHERE category_id = :old_category_id'
            );
            $update->execute([
                'new_category_id' => $transferTo,
                'old_category_id' => $id,
            ]);

            $delete = $this->db->prepare('DELETE FROM news_categories WHERE id = :id');
            $delete->execute(['id' => $id]);
            $deleted = $delete->rowCount() > 0;

            $this->db->commit();

            return $deleted;
        } catch (\Throwable $exception) {
            if ($this->db->inTransaction()) {
                $this->db->rollBack();
            }
            throw $exception;
        }
    }
}
