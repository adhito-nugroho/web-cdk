<?php

declare(strict_types=1);

return [
    <<<'SQL'
    ALTER TABLE news
        ADD COLUMN is_external TINYINT(1) NOT NULL DEFAULT 0 AFTER source_url
    SQL,
];
