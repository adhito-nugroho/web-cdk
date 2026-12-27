<?php

declare(strict_types=1);

namespace App\Services;

use App\Repositories\DocumentRepository;

final class DocumentService
{
    private DocumentRepository $documents;

    public function __construct(?DocumentRepository $documents = null)
    {
        $this->documents = $documents ?? new DocumentRepository();
    }

    /**
     * @param array<string, mixed> $query
     * @return array<string, mixed>
     */
    public function listing(array $query): array
    {
        $perPage = max(1, (int) config('app.publication.documents_per_page', 10));
        $page = halaman_valid($query['page'] ?? null);
        $total = $this->documents->countPublished();
        $totalPages = $total > 0 ? (int) ceil($total / $perPage) : 0;

        if ($totalPages > 0 && $page > $totalPages) {
            $page = $totalPages;
        }

        $items = $total === 0
            ? []
            : $this->documents->publishedPage($perPage, ($page - 1) * $perPage);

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
        ];
    }

    /** @return array<string, mixed>|null */
    public function findForDownload(int $id): ?array
    {
        if ($id < 1) {
            return null;
        }

        return $this->documents->findPublishedById($id);
    }
}
