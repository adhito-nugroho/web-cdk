<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Services\NewsService;

final class NewsController extends PublicController
{
    private NewsService $newsService;

    public function __construct()
    {
        parent::__construct();
        $this->newsService = new NewsService();
    }

    public function index(): void
    {
        $listing = $this->newsService->listing($_GET);

        $this->renderPublic(
            'publikasi/berita-index',
            'Publikasi',
            'publikasi',
            ['listing' => $listing],
            'Berita, pengumuman, dan publikasi resmi Cabang Dinas Kehutanan Wilayah Kabupaten Bojonegoro.'
        );
    }

    /** @param array<string, string> $params */
    public function show(array $params): void
    {
        $item = $this->newsService->detail((string) ($params['slug'] ?? ''));

        if ($item === null) {
            (new ErrorController())->notFound('Berita yang Anda cari tidak ditemukan atau belum diterbitkan.');
            return;
        }

        $excerpt = trim(strip_tags((string) ($item['excerpt'] ?? '')));
        if ($excerpt === '') {
            $excerpt = trim(strip_tags((string) ($item['content'] ?? '')));
        }
        $description = $excerpt !== '' ? ringkasan_teks($excerpt, 160) : null;

        $this->renderPublic(
            'publikasi/berita-show',
            (string) $item['title'],
            'publikasi',
            ['item' => $item],
            $description
        );
    }
}
