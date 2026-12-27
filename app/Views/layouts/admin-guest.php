<?php

$flashMessages = $flashMessages ?? [];
$pageTitle = $pageTitle ?? 'Panel Admin';

$flashStyles = [
    'success' => 'border-green-300 bg-green-50 text-green-950',
    'error' => 'border-red-300 bg-red-50 text-red-950',
    'warning' => 'border-amber-300 bg-amber-50 text-amber-950',
    'info' => 'border-sky-300 bg-sky-50 text-sky-950',
];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($pageTitle) ?></title>
    <meta name="robots" content="noindex, nofollow">
    <meta name="theme-color" content="#102010">
    <link rel="icon" type="image/png" href="<?= e(asset('assets/img/favicon.png')) ?>">
    <link rel="stylesheet" href="<?= e(asset('assets/css/app.css')) ?>">
    <script defer src="<?= e(asset('assets/vendor/alpine.min.js')) ?>"></script>
</head>
<body class="flex min-h-screen flex-col bg-stone-100 text-stone-800 antialiased">
    <a href="#konten-utama" class="skip-link">Lewati ke konten utama</a>

    <header class="border-b border-stone-200 bg-white shadow-sm">
        <div class="mx-auto flex max-w-7xl items-center gap-3 px-4 py-3 sm:px-6 lg:px-8">
            <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-forest-900 text-accent-300" aria-hidden="true">
                <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 3l7 3v5c0 4.5-2.8 8.2-7 10-4.2-1.8-7-5.5-7-10V6l7-3z" />
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4" />
                </svg>
            </span>
            <span class="min-w-0">
                <span class="block text-base font-bold leading-tight text-forest-950">Panel Admin</span>
                <span class="block text-sm leading-snug text-stone-600">CDK Kehutanan Wilayah Kabupaten Bojonegoro</span>
            </span>
        </div>
    </header>

    <main id="konten-utama" tabindex="-1" class="flex flex-1 items-start justify-center px-4 py-8 outline-none sm:px-6 sm:py-12">
        <div class="w-full max-w-md">
            <?php if ($flashMessages !== []): ?>
                <div class="mb-4 grid gap-2">
                    <?php foreach ($flashMessages as $flash): ?>
                        <?php $style = $flashStyles[$flash['type']] ?? $flashStyles['info']; ?>
                        <div
                            class="rounded-xl border px-4 py-3 text-base font-medium <?= e($style) ?>"
                            role="<?= in_array($flash['type'], ['error', 'warning'], true) ? 'alert' : 'status' ?>"
                        >
                            <?= e($flash['message']) ?>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>

            <?= $content ?>
        </div>
    </main>

    <footer class="border-t border-stone-200 bg-white">
        <div class="mx-auto max-w-7xl px-4 py-4 text-sm text-stone-600 sm:px-6 lg:px-8">
            <a href="<?= e(url('/')) ?>" class="rounded font-semibold text-forest-700 hover:text-forest-900 hover:underline">
                Kembali ke situs publik
            </a>
        </div>
    </footer>
</body>
</html>
