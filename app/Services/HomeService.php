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
    private SettingRepository $settings;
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
        ?DocumentRepository $documents = null
    ) {
        $this->settings = $settings ?? new SettingRepository();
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
        $rawSettings = $this->settings->all();
        $limits = (array) config('app.home', []);

        $news = $this->news->latestPublished((int) ($limits['news_limit'] ?? 3));
        $statistics = $this->statistics->homeHighlights((int) ($limits['statistics_limit'] ?? 4));
        $programs = $this->programs->published((int) ($limits['programs_limit'] ?? 3));
        $services = $this->services->published((int) ($limits['services_limit'] ?? 4));
        $documents = $this->documents->latestPublished((int) ($limits['documents_limit'] ?? 4));

        $officialName = $this->value($rawSettings, 'official_name')
            ?? (string) ($institution['official_name'] ?? '');
        $agencyName = $this->value($rawSettings, 'agency_name')
            ?? (string) ($institution['agency_name'] ?? '');
        $governmentName = $this->value($rawSettings, 'government_name')
            ?? (string) ($institution['government_name'] ?? '');

        $settings = [
            'official_name' => $officialName,
            'agency_name' => $agencyName,
            'government_name' => $governmentName,
            'head_title' => $this->value($rawSettings, 'head_title') ?? (string) ($institution['head']['title'] ?? 'Kepala Cabang Dinas'),
            'head_name' => $this->value($rawSettings, 'head_name'),
            'head_nip' => $this->value($rawSettings, 'head_nip'),
            'head_rank' => $this->value($rawSettings, 'head_rank'),
            'working_area' => $this->value($rawSettings, 'working_area'),
            'legal_basis_name' => $this->value($rawSettings, 'legal_basis_name') ?? (string) ($institution['legal_basis']['name'] ?? ''),
            'meta_description' => $this->value($rawSettings, 'meta_description')
                ?? 'Situs resmi ' . $officialName . ', ' . $agencyName . '.',
            'logo_path' => $this->value($rawSettings, 'logo_path') ?? 'assets/img/logo-jawa-timur.png',
            'footer_note' => $this->value($rawSettings, 'footer_note'),
            'address' => $this->value($rawSettings, 'address'),
            'phone' => $this->value($rawSettings, 'phone'),
            'email' => $this->value($rawSettings, 'email'),
            'service_hours' => $this->value($rawSettings, 'service_hours'),
            'map_url' => $this->value($rawSettings, 'map_url'),
            'hero_title' => $this->value($rawSettings, 'hero_title') ?? $officialName,
            'hero_subtitle' => $this->value($rawSettings, 'hero_subtitle'),
            'hero_image' => $this->value($rawSettings, 'hero_image'),
            'hero_image_alt' => $this->value($rawSettings, 'hero_image_alt'),
            'hero_image_credit' => $this->value($rawSettings, 'hero_image_credit'),
            'preview_notice' => $this->value($rawSettings, 'preview_notice'),
            'instagram_url' => $this->value($rawSettings, 'instagram_url'),
            'youtube_url' => $this->value($rawSettings, 'youtube_url'),
        ];

        $lastUpdated = $this->latestTimestamp(array_merge($news, $statistics, $programs, $services, $documents));
        $statisticsUpdatedAt = $this->latestTimestamp($statistics);

        return [
            'pageTitle' => 'Beranda — ' . $officialName,
            'metaDescription' => str_replace(["\r", "\n"], ' ', $settings['meta_description']),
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

    /** @param array<string, string|null> $settings */
    private function value(array $settings, string $key): ?string
    {
        $value = $settings[$key] ?? null;

        if ($value === null || trim($value) === '') {
            return null;
        }

        return trim($value);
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
