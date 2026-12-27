<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\View;
use App\Services\SiteService;

abstract class PublicController
{
    protected SiteService $site;

    public function __construct()
    {
        $this->site = new SiteService();
    }

    /**
     * @param array<string, mixed> $data
     */
    protected function renderPublic(
        string $view,
        string $pageTitle,
        ?string $currentNav,
        array $data = [],
        ?string $metaDescription = null
    ): void {
        echo View::render(
            $view,
            $this->site->pageData($currentNav, $pageTitle, $metaDescription, $data)
        );
    }
}
