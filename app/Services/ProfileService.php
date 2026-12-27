<?php

declare(strict_types=1);

namespace App\Services;

use App\Repositories\OrganizationUnitRepository;

final class ProfileService
{
    private OrganizationUnitRepository $units;
    private SiteService $site;

    public function __construct(?OrganizationUnitRepository $units = null, ?SiteService $site = null)
    {
        $this->units = $units ?? new OrganizationUnitRepository();
        $this->site = $site ?? new SiteService();
    }

    /** @return array<string, mixed> */
    public function getData(): array
    {
        $institution = (array) config('institution', []);
        $settings = $this->site->settings();
        $allowedSlugs = array_map('strval', (array) config('institution.official_unit_slugs', []));

        $officialUnits = [];
        foreach ($this->units->allOrdered() as $unit) {
            if (in_array((string) ($unit['slug'] ?? ''), $allowedSlugs, true)) {
                $officialUnits[] = $unit;
            }
        }

        return [
            'institution' => $institution,
            'legalBasis' => (array) ($institution['legal_basis'] ?? []),
            'position' => (array) ($institution['position'] ?? []),
            'head' => (array) ($institution['head'] ?? []),
            'task' => (array) ($institution['task'] ?? []),
            'functions' => (array) ($institution['functions'] ?? []),
            'functionsReference' => (string) ($institution['functions_reference'] ?? ''),
            'structureReference' => (string) ($institution['structure_reference'] ?? ''),
            'structure' => $this->buildTree($officialUnits),
            'history' => $settings['profile_history'] ?? null,
            'workingArea' => $settings['working_area'] ?? null,
            'headTitle' => $settings['head_title'] ?? (string) ($institution['head']['title'] ?? 'Kepala Cabang Dinas'),
            'headName' => $settings['head_name'] ?? null,
            'headNip' => $settings['head_nip'] ?? null,
            'headRank' => $settings['head_rank'] ?? null,
        ];
    }

    /**
     * Menyusun unit resmi menjadi pohon struktur berdasarkan parent_id.
     *
     * @param array<int, array<string, mixed>> $units
     * @return array<int, array<string, mixed>>
     */
    private function buildTree(array $units): array
    {
        $ids = array_map(static fn (array $unit): int => (int) $unit['id'], $units);
        $childrenByParent = [];
        $roots = [];

        foreach ($units as $unit) {
            $parentId = $unit['parent_id'] !== null ? (int) $unit['parent_id'] : null;

            if ($parentId !== null && in_array($parentId, $ids, true)) {
                $childrenByParent[$parentId][] = $unit;
            } else {
                $roots[] = $unit;
            }
        }

        $attachChildren = static function (array $unit) use (&$attachChildren, $childrenByParent): array {
            $children = $childrenByParent[(int) $unit['id']] ?? [];
            $unit['children'] = array_map($attachChildren, $children);

            return $unit;
        };

        return array_map($attachChildren, $roots);
    }
}
