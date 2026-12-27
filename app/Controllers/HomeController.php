<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\View;
use App\Services\HomeService;

final class HomeController
{
    private HomeService $homeService;

    public function __construct()
    {
        $this->homeService = new HomeService();
    }

    public function index(): void
    {
        $data = $this->homeService->getData();

        echo View::render('home/index', $data);
    }
}
