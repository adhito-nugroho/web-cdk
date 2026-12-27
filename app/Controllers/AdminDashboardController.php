<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Services\AdminDashboardService;

final class AdminDashboardController extends AdminController
{
    private AdminDashboardService $dashboard;

    public function __construct()
    {
        parent::__construct();
        $this->dashboard = new AdminDashboardService();
    }

    public function index(): void
    {
        $this->renderAdmin('admin/dashboard/index', 'Dashboard', 'dashboard', [
            'summary' => $this->dashboard->summary(),
        ]);
    }
}
