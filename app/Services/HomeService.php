<?php

declare(strict_types=1);

namespace App\Services;

use App\Repositories\DocumentRepository;
use App\Repositories\NewsRepository;
use App\Repositories\ProgramRepository;
use App\Repositories\ServiceRepository;
use App\Repositories\SettingRepository;
use App\Repositories\StatisticRepository;

final class HomeService
{
    private SiteService $site;
    private NewsRepository $news;
    private StatisticRepository $statistics;
    private ProgramRepository $programs;
    private ServiceRepository $services;
    private DocumentRepository $documents;

    public function __construct(
        ?SettingRepository $settings = null,
        ?NewsRepository $news = null,
        ?StatisticRepository $statistics = null,
        ?ProgramRepository $programs = null,
        ?ServiceRepository $services = null,
        ?DocumentRepository $documents = null,
        ?SiteService $site = null
    ) {
        $this->site = $site ?? new SiteService($settings);
        $this->news = $news ?? new NewsRepository();
        $this->statistics = $statistics ?? new StatisticRepository();
        $this->programs = $programs ?? new ProgramRepository();
        $this->services = $services ?? new ServiceRepository();
        $this->documents = $documents ?? new DocumentRepository();
    }

    /** @return array<string, mixed> */
    public function getData(): array
    {
        $institution = (array) config('institution', []);
        $limits = (array) config('app.home', []);

        $news = $this->news->latestPublished((int) ($limits['news_limit'] ?? 3));
        $statistics = $this->statistics->homeHighlights((int) ($limits['statistics_limit'] ?? 4));
        $programs = $this->programs->published((int) ($limits['programs_limit'] ?? 3));
        $services = $this->services->published((int) ($limits['services_limit'] ?? 4));
        $documents = $this->documents->latestPublished((int) ($limits['documents_limit'] ?? 4));

        $settings = $this->site->settings();
        $officialName = (string) ($settings['official_name'] ?? ($institution['official_name'] ?? ''));

        $lastUpdated = $this->latestTimestamp(array_merge($news, $statistics, $programs, $services, $documents));
        $statisticsUpdatedAt = $this->latestTimestamp($statistics);

        return [
            'pageTitle' => 'Beranda — ' . $officialName,
            'metaDescription' => str_replace(["\r", "\n"], ' ', (string) $settings['meta_description']),
            'settings' => $settings,
            'institution' => $institution,
            'navigation' => (array) config('navigation', []),
            'currentNav' => 'beranda',
            'news' => $news,
            'statistics' => $statistics,
            'programs' => $programs,
            'services' => $services,
            'documents' => $documents,
            'lastUpdated' => $lastUpdated,
            'statisticsUpdatedAt' => $statisticsUpdatedAt,
        ];
    }

    /** @param array<int, array<string, mixed>> $items */
    private function latestTimestamp(array $items): ?string
    {
        $latest = null;
        $latestTimestamp = 0;

        foreach ($items as $item) {
            foreach (['updated_at', 'published_at'] as $field) {
                $value = $item[$field] ?? null;
                if (!is_string($value) || trim($value) === '') {
                    continue;
                }

                $timestamp = strtotime($value);
                if ($timestamp !== false && $timestamp > $latestTimestamp) {
                    $latestTimestamp = $timestamp;
                    $latest = $value;
                }

                break;
            }
        }

        return $latest;
    }
}
