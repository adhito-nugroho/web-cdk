<?php

declare(strict_types=1);

namespace App\Services;

use App\Repositories\ContactMessageRepository;
use App\Repositories\DocumentRepository;
use App\Repositories\NewsRepository;
use App\Repositories\StatisticRepository;

final class AdminDashboardService
{
    private NewsRepository $news;
    private DocumentRepository $documents;
    private StatisticRepository $statistics;
    private ContactMessageRepository $messages;

    public function __construct(
        ?NewsRepository $news = null,
        ?DocumentRepository $documents = null,
        ?StatisticRepository $statistics = null,
        ?ContactMessageRepository $messages = null
    ) {
        $this->news = $news ?? new NewsRepository();
        $this->documents = $documents ?? new DocumentRepository();
        $this->statistics = $statistics ?? new StatisticRepository();
        $this->messages = $messages ?? new ContactMessageRepository();
    }

    /** @return array<string, array<string, int>> */
    public function summary(): array
    {
        $newsPublished = $this->news->countAll('published');
        $newsDraft = $this->news->countAll('draft');
        $documentsPublished = $this->documents->countAll('published');
        $documentsDraft = $this->documents->countAll('draft');
        $statisticsPublished = $this->statistics->countAll('published');
        $statisticsDraft = $this->statistics->countAll('draft');

        return [
            'news' => [
                'total' => $newsPublished + $newsDraft,
                'published' => $newsPublished,
                'draft' => $newsDraft,
            ],
            'documents' => [
                'total' => $documentsPublished + $documentsDraft,
                'published' => $documentsPublished,
                'draft' => $documentsDraft,
            ],
            'statistics' => [
                'total' => $statisticsPublished + $statisticsDraft,
                'published' => $statisticsPublished,
                'draft' => $statisticsDraft,
            ],
            'messages' => [
                'unread' => $this->messages->countUnread(),
            ],
        ];
    }
}
