<?php

declare(strict_types=1);

return [
    <<<'SQL'
    ALTER TABLE statistics
        MODIFY COLUMN region VARCHAR(150) NULL,
        MODIFY COLUMN indicator VARCHAR(200) NULL,
        MODIFY COLUMN period_label VARCHAR(50) NULL,
        MODIFY COLUMN source_name VARCHAR(255) NULL,
        MODIFY COLUMN updated_date DATE NULL
    SQL,
];
