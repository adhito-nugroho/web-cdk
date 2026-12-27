<?php

declare(strict_types=1);

return [
    <<<'SQL'
    CREATE TABLE IF NOT EXISTS programs (
        id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
        name VARCHAR(200) NOT NULL,
        slug VARCHAR(190) NOT NULL,
        description TEXT NULL,
        image_path VARCHAR(255) NULL,
        image_alt VARCHAR(255) NULL,
        sort_order INT NOT NULL DEFAULT 0,
        organization_unit_id BIGINT UNSIGNED NOT NULL,
        legal_reference VARCHAR(255) NULL,
        status ENUM('draft', 'published') NOT NULL DEFAULT 'draft',
        created_by BIGINT UNSIGNED NULL,
        updated_by BIGINT UNSIGNED NULL,
        created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
        updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
        PRIMARY KEY (id),
        UNIQUE KEY uq_programs_slug (slug),
        KEY idx_programs_status_sort (status, sort_order),
        KEY idx_programs_organization_unit (organization_unit_id),
        CONSTRAINT fk_programs_organization_unit
            FOREIGN KEY (organization_unit_id) REFERENCES organization_units (id)
            ON DELETE RESTRICT ON UPDATE CASCADE
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
    SQL,
];
