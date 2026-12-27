<?php

declare(strict_types=1);

return [
    <<<'SQL'
    CREATE TABLE IF NOT EXISTS documents (
        id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
        title VARCHAR(200) NOT NULL,
        type VARCHAR(100) NOT NULL,
        number VARCHAR(100) NULL,
        published_at DATE NULL,
        uploaded_at DATETIME NULL,
        file_path VARCHAR(255) NULL,
        original_name VARCHAR(255) NULL,
        mime_type VARCHAR(100) NULL,
        file_size BIGINT UNSIGNED NULL,
        description TEXT NULL,
        status ENUM('draft', 'published') NOT NULL DEFAULT 'draft',
        created_by BIGINT UNSIGNED NULL,
        updated_by BIGINT UNSIGNED NULL,
        created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
        updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
        PRIMARY KEY (id),
        UNIQUE KEY uq_documents_file_path (file_path),
        KEY idx_documents_status_published (status, published_at),
        KEY idx_documents_type (type)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
    SQL,
];
