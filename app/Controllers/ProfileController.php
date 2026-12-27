<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Services\ProfileService;

final class ProfileController extends PublicController
{
    private ProfileService $profileService;

    public function __construct()
    {
        parent::__construct();
        $this->profileService = new ProfileService(null, $this->site);
    }

    public function index(): void
    {
        $this->renderPublic(
            'profil/index',
            'Profil',
            'profil',
            ['profile' => $this->profileService->getData()],
            'Profil kelembagaan Cabang Dinas Kehutanan Wilayah Kabupaten Bojonegoro: kedudukan, dasar hukum, tugas dan fungsi, struktur organisasi, wilayah kerja, dan pimpinan.'
        );
    }
}
