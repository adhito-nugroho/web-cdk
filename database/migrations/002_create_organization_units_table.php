<?php

declare(strict_types=1);

return [
    <<<'SQL'
    CREATE TABLE IF NOT EXISTS organization_units (
        id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
        name VARCHAR(200) NOT NULL,
        slug VARCHAR(190) NOT NULL,
        unit_type ENUM('subbagian', 'seksi', 'kelompok_jabatan_fungsional', 'jabatan_pelaksana') NOT NULL,
        duties TEXT NULL,
        functions TEXT NULL,
        leader_title VARCHAR(150) NULL,
        sort_order INT NOT NULL DEFAULT 0,
        parent_id BIGINT UNSIGNED NULL,
        legal_reference VARCHAR(255) NULL,
        created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
        updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
        PRIMARY KEY (id),
        UNIQUE KEY uq_organization_units_slug (slug),
        KEY idx_organization_units_parent (parent_id),
        KEY idx_organization_units_sort (sort_order),
        CONSTRAINT fk_organization_units_parent
            FOREIGN KEY (parent_id) REFERENCES organization_units (id)
            ON DELETE SET NULL ON UPDATE CASCADE
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
    SQL,
];
