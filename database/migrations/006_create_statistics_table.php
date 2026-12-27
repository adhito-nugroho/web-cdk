<?php

declare(strict_types=1);

return [
    <<<'SQL'
    CREATE TABLE IF NOT EXISTS statistics (
        id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
        region VARCHAR(150) NOT NULL,
        indicator VARCHAR(200) NOT NULL,
        numeric_value DECIMAL(18, 4) NULL,
        unit VARCHAR(50) NULL,
        period_label VARCHAR(50) NOT NULL,
        source_name VARCHAR(255) NOT NULL,
        updated_date DATE NOT NULL,
        status ENUM('draft', 'published') NOT NULL DEFAULT 'draft',
        display_on_home TINYINT(1) NOT NULL DEFAULT 0,
        sort_order INT NOT NULL DEFAULT 0,
        notes TEXT NULL,
        created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
        updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
        PRIMARY KEY (id),
        KEY idx_statistics_status_home_sort (status, display_on_home, sort_order),
        KEY idx_statistics_indicator_region (indicator, region),
        KEY idx_statistics_period (period_label)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
    SQL,
];
