<?php

declare(strict_types=1);

return [
    <<<'SQL'
    CREATE TABLE IF NOT EXISTS news (
        id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
        category_id BIGINT UNSIGNED NOT NULL,
        title VARCHAR(80) NOT NULL,
        slug VARCHAR(190) NOT NULL,
        excerpt TEXT NULL,
        content LONGTEXT NULL,
        image_path VARCHAR(255) NULL,
        image_alt VARCHAR(255) NULL,
        source_name VARCHAR(255) NULL,
        source_url VARCHAR(500) NULL,
        published_at DATETIME NULL,
        status ENUM('draft', 'published') NOT NULL DEFAULT 'draft',
        created_by BIGINT UNSIGNED NULL,
        updated_by BIGINT UNSIGNED NULL,
        created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
        updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
        PRIMARY KEY (id),
        UNIQUE KEY uq_news_slug (slug),
        KEY idx_news_status_published (status, published_at),
        KEY idx_news_category_status (category_id, status),
        CONSTRAINT fk_news_category
            FOREIGN KEY (category_id) REFERENCES news_categories (id)
            ON DELETE RESTRICT ON UPDATE CASCADE
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
    SQL,
];
