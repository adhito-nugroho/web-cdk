<?php

declare(strict_types=1);

namespace App\Services;

use App\Repositories\NewsCategoryRepository;
use App\Repositories\NewsRepository;

final class NewsService
{
    private NewsRepository $news;
    private NewsCategoryRepository $categories;

    public function __construct(
        ?NewsRepository $news = null,
        ?NewsCategoryRepository $categories = null
    ) {
        $this->news = $news ?? new NewsRepository();
        $this->categories = $categories ?? new NewsCategoryRepository();
    }

    /**
     * Menyusun daftar berita terbit dengan pencarian, filter kategori, dan
     * pagination yang dapat digunakan bersamaan.
     *
     * @param array<string, mixed> $query
     * @return array<string, mixed>
     */
    public function listing(array $query): array
    {
        $maxLength = max(1, (int) config('app.publication.search_max_length', 100));

        $rawSearch = $query['q'] ?? '';
        $search = is_string($rawSearch) ? trim($rawSearch) : '';
        if (mb_strlen($search) > $maxLength) {
            $search = mb_substr($search, 0, $maxLength);
        }

        $rawCategory = $query['kategori'] ?? '';
        $categorySlug = is_string($rawCategory) ? trim($rawCategory) : '';
        if (mb_strlen($categorySlug) > 120) {
            $categorySlug = '';
        }

        $categories = $this->categories->active();
        $selectedCategory = null;
        $invalidCategory = false;

        if ($categorySlug !== '') {
            foreach ($categories as $category) {
                if ((string) $category['slug'] === $categorySlug) {
                    $selectedCategory = $category;
                    break;
                }
            }

            if ($selectedCategory === null) {
                $invalidCategory = true;
            }
        }

        $perPage = max(1, (int) config('app.publication.news_per_page', 6));
        $page = halaman_valid($query['page'] ?? null);
        $categoryFilter = $selectedCategory !== null ? (string) $selectedCategory['slug'] : null;

        $total = $invalidCategory ? 0 : $this->news->countPublished($categoryFilter, $search);
        $totalPages = $total > 0 ? (int) ceil($total / $perPage) : 0;

        if ($totalPages > 0 && $page > $totalPages) {
            $page = $totalPages;
        }

        $items = ($invalidCategory || $total === 0)
            ? []
            : $this->news->publishedPage($perPage, ($page - 1) * $perPage, $categoryFilter, $search);

        $start = $total > 0 && $items !== [] ? (($page - 1) * $perPage) + 1 : 0;
        $end = $start > 0 ? $start + count($items) - 1 : 0;

        return [
            'items' => $items,
            'total' => $total,
            'page' => $page,
            'perPage' => $perPage,
            'totalPages' => $totalPages,
            'start' => $start,
            'end' => $end,
            'search' => $search,
            'categorySlug' => $categorySlug,
            'selectedCategory' => $selectedCategory,
            'invalidCategory' => $invalidCategory,
            'categories' => $categories,
            'hasFilters' => $search !== '' || $categorySlug !== '',
        ];
    }

    /** @return array<string, mixed>|null */
    public function detail(string $slug): ?array
    {
        $slug = trim($slug);

        if ($slug === '' || strlen($slug) > 190) {
            return null;
        }

        return $this->news->findPublishedBySlug($slug);
    }
}
