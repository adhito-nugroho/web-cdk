<?php

declare(strict_types=1);

namespace App\Services;

use App\Repositories\SettingRepository;

/**
 * Menyusun data situs yang dipakai bersama oleh halaman publik: penggabungan
 * pengaturan database dengan identitas terkunci pada config/institution.php.
 */
final class SiteService
{
    private SettingRepository $settingsRepository;

    public function __construct(?SettingRepository $settingsRepository = null)
    {
        $this->settingsRepository = $settingsRepository ?? new SettingRepository();
    }

    /**
     * @return array<string, string|null>
     */
    public function settings(): array
    {
        $institution = (array) config('institution', []);
        $legalBasis = (array) ($institution['legal_basis'] ?? []);
        $head = (array) ($institution['head'] ?? []);
        $rawSettings = $this->settingsRepository->all();

        $officialName = $this->value($rawSettings, 'official_name')
            ?? (string) ($institution['official_name'] ?? '');
        $agencyName = $this->value($rawSettings, 'agency_name')
            ?? (string) ($institution['agency_name'] ?? '');

        return [
            'official_name' => $officialName,
            'agency_name' => $agencyName,
            'government_name' => $this->value($rawSettings, 'government_name')
                ?? (string) ($institution['government_name'] ?? ''),
            'head_title' => $this->value($rawSettings, 'head_title')
                ?? (string) ($head['title'] ?? 'Kepala Cabang Dinas'),
            'head_name' => $this->value($rawSettings, 'head_name'),
            'head_nip' => $this->value($rawSettings, 'head_nip'),
            'head_rank' => $this->value($rawSettings, 'head_rank'),
            'working_area' => $this->value($rawSettings, 'working_area'),
            'legal_basis_name' => $this->value($rawSettings, 'legal_basis_name')
                ?? (string) ($legalBasis['name'] ?? ''),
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
            'profile_history' => $this->value($rawSettings, 'profile_history'),
        ];
    }

    /**
     * Data dasar layout publik untuk halaman selain beranda.
     *
     * @param array<string, mixed> $extra
     * @return array<string, mixed>
     */
    public function pageData(
        ?string $currentNav,
        string $pageTitle,
        ?string $metaDescription = null,
        array $extra = []
    ): array {
        $settings = $this->settings();
        $institution = (array) config('institution', []);
        $officialName = (string) ($settings['official_name'] ?: ($institution['official_name'] ?? ''));

        $pageTitle = trim($pageTitle);
        $fullTitle = $pageTitle !== '' ? $pageTitle . ' — ' . $officialName : $officialName;

        $description = $metaDescription !== null ? trim($metaDescription) : '';
        if ($description === '') {
            $description = (string) ($settings['meta_description']
                ?? ('Situs resmi ' . $officialName . '.'));
        }

        return array_merge([
            'pageTitle' => $fullTitle,
            'metaDescription' => str_replace(["\r", "\n"], ' ', $description),
            'settings' => $settings,
            'institution' => $institution,
            'navigation' => (array) config('navigation', []),
            'currentNav' => $currentNav,
        ], $extra);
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
}
