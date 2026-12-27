<?php

$institution = $institution ?? (array) config('institution', []);
$settings = $settings ?? [];
$navigation = $navigation ?? (array) config('navigation', []);
$currentNav = $currentNav ?? null;

$officialName = $settings['official_name'] ?? ($institution['official_name'] ?? '');
$agencyName = $settings['agency_name'] ?? ($institution['agency_name'] ?? '');
$governmentName = $settings['government_name'] ?? ($institution['government_name'] ?? '');
$legalBasisName = $settings['legal_basis_name'] ?? ($institution['legal_basis']['name'] ?? '');
$logoPath = $settings['logo_path'] ?? 'assets/img/logo-jawa-timur.png';
$hasLogo = is_file(PUBLIC_PATH . '/' . ltrim((string) $logoPath, '/'));

$pageTitle = $pageTitle ?? $officialName;
$metaDescription = $metaDescription ?? ('Situs resmi ' . $officialName . ', ' . $agencyName . '.');
?>
<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($pageTitle) ?></title>
    <meta name="description" content="<?= e($metaDescription) ?>">
    <meta name="theme-color" content="#102010">
    <meta property="og:type" content="website">
    <meta property="og:locale" content="id_ID">
    <meta property="og:site_name" content="<?= e($officialName) ?>">
    <meta property="og:title" content="<?= e($pageTitle) ?>">
    <meta property="og:description" content="<?= e($metaDescription) ?>">
    <link rel="icon" type="image/png" href="<?= e(asset('assets/img/favicon.png')) ?>">
    <link rel="stylesheet" href="<?= e(asset('assets/css/app.css')) ?>">
    <script defer src="<?= e(asset('assets/vendor/alpine.min.js')) ?>"></script>
</head>
<body class="min-h-screen overflow-x-hidden bg-stone-50 text-stone-800 antialiased">
    <a href="#konten-utama" class="skip-link">Lewati ke konten utama</a>

    <?php if (tersedia($settings['preview_notice'] ?? null)): ?>
        <div class="border-b border-amber-300 bg-amber-50 text-amber-950" role="note">
            <div class="mx-auto flex max-w-7xl items-start gap-2 px-4 py-2.5 text-sm sm:px-6 lg:px-8">
                <svg class="mt-0.5 h-4 w-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v4M12 17h.01" />
                    <path stroke-linecap="round" stroke-linejoin="round" d="M10.3 4.3L2.6 18a2 2 0 001.7 3h15.4a2 2 0 001.7-3L13.7 4.3a2 2 0 00-3.4 0z" />
                </svg>
                <p class="font-medium"><?= e($settings['preview_notice']) ?></p>
            </div>
        </div>
    <?php endif; ?>

    <?php partial('partials.header', [
        'institution' => $institution,
        'settings' => $settings,
        'navigation' => $navigation,
        'currentNav' => $currentNav,
        'officialName' => $officialName,
        'agencyName' => $agencyName,
        'legalBasisName' => $legalBasisName,
        'logoPath' => $logoPath,
        'hasLogo' => $hasLogo,
        'governmentName' => $governmentName,
    ]); ?>

    <main id="konten-utama" tabindex="-1" class="outline-none">
        <?= $content ?>
    </main>

    <?php partial('partials.footer', [
        'institution' => $institution,
        'settings' => $settings,
        'navigation' => $navigation,
        'officialName' => $officialName,
        'agencyName' => $agencyName,
        'legalBasisName' => $legalBasisName,
        'logoPath' => $logoPath,
        'hasLogo' => $hasLogo,
        'governmentName' => $governmentName,
        'lastUpdated' => $lastUpdated ?? null,
    ]); ?>
</body>
</html>
