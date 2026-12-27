<?php

$admin = $admin ?? [];
$activeNav = $activeNav ?? '';
$flashMessages = $flashMessages ?? [];
$csrfToken = $csrfToken ?? '';
$roleLabels = $roleLabels ?? (array) config('admin.roles', []);
$pageTitle = $pageTitle ?? 'Panel Admin';

$navItems = [
    ['key' => 'dashboard', 'label' => 'Dashboard', 'href' => url('/admin')],
    ['key' => 'news', 'label' => 'Berita', 'href' => url('/admin/berita')],
    ['key' => 'categories', 'label' => 'Kategori', 'href' => url('/admin/kategori')],
    ['key' => 'documents', 'label' => 'Dokumen', 'href' => url('/admin/dokumen')],
    ['key' => 'statistics', 'label' => 'Statistik', 'href' => url('/admin/statistik')],
];

if (($admin['role'] ?? '') === 'super_admin') {
    $navItems[] = ['key' => 'accounts', 'label' => 'Akun Admin', 'href' => url('/admin/akun')];
}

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
<body class="min-h-screen bg-stone-100 text-stone-800 antialiased">
    <a href="#konten-utama" class="skip-link">Lewati ke konten utama</a>

    <header
        class="sticky top-0 z-40 border-b border-stone-200 bg-white shadow-sm"
        x-data="{ open: false }"
        @keydown.escape.window="open = false"
    >
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between gap-3 py-3">
                <a href="<?= e(url('/admin')) ?>" class="flex min-w-0 items-center gap-3 rounded-lg">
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
                </a>

                <nav class="hidden items-center gap-0.5 xl:flex" aria-label="Navigasi panel admin">
                    <?php foreach ($navItems as $item): ?>
                        <?php $active = $activeNav === $item['key']; ?>
                        <a
                            href="<?= e($item['href']) ?>"
                            class="<?= $active
                                ? 'rounded-lg bg-forest-50 px-3 py-2 text-[0.9375rem] font-bold text-forest-900'
                                : 'rounded-lg px-3 py-2 text-[0.9375rem] font-medium text-stone-700 hover:bg-stone-100 hover:text-forest-900' ?>"
                            <?= $active ? 'aria-current="page"' : '' ?>
                        >
                            <?= e($item['label']) ?>
                        </a>
                    <?php endforeach; ?>
                </nav>

                <div class="hidden items-center gap-2 xl:flex">
                    <span class="max-w-44 truncate text-sm text-stone-600" title="<?= e((string) ($admin['username'] ?? '')) ?>">
                        <?= e((string) ($admin['name'] ?? '')) ?>
                    </span>
                    <form method="post" action="<?= e(url('/admin/logout')) ?>">
                        <?= csrf_field() ?>
                        <button type="submit" class="btn btn-outline min-h-10 px-3 py-1.5 text-sm">Keluar</button>
                    </form>
                </div>

                <button
                    type="button"
                    class="inline-flex h-11 w-11 shrink-0 items-center justify-center rounded-lg border border-stone-300 text-forest-900 hover:bg-stone-100 xl:hidden"
                    @click="open = !open"
                    :aria-expanded="open ? 'true' : 'false'"
                    aria-expanded="false"
                    aria-controls="menu-admin"
                >
                    <span class="sr-only" x-text="open ? 'Tutup menu' : 'Buka menu'">Buka menu</span>
                    <svg x-show="!open" class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <path stroke-linecap="round" d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
                    <svg x-show="open" x-cloak class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <path stroke-linecap="round" d="M6 6l12 12M18 6L6 18" />
                    </svg>
                </button>
            </div>

            <nav
                id="menu-admin"
                class="border-t border-stone-200 py-3 xl:hidden"
                aria-label="Navigasi panel admin seluler"
                x-show="open"
                x-cloak
                x-transition.opacity.duration.150ms
            >
                <ul class="grid gap-1">
                    <?php foreach ($navItems as $item): ?>
                        <?php $active = $activeNav === $item['key']; ?>
                        <li>
                            <a
                                href="<?= e($item['href']) ?>"
                                class="<?= $active
                                    ? 'block rounded-lg bg-forest-50 px-3 py-2.5 font-bold text-forest-900'
                                    : 'block rounded-lg px-3 py-2.5 font-medium text-stone-700 hover:bg-stone-100 hover:text-forest-900' ?>"
                                <?= $active ? 'aria-current="page"' : '' ?>
                                @click="open = false"
                            >
                                <?= e($item['label']) ?>
                            </a>
                        </li>
                    <?php endforeach; ?>
                </ul>
                <div class="mt-3 flex flex-wrap items-center justify-between gap-2 border-t border-stone-200 pt-3">
                    <span class="text-sm text-stone-600">
                        Masuk sebagai <strong class="font-semibold text-stone-800"><?= e((string) ($admin['name'] ?? '')) ?></strong>
                        (<?= e((string) ($roleLabels[$admin['role'] ?? ''] ?? ($admin['role'] ?? ''))) ?>)
                    </span>
                    <form method="post" action="<?= e(url('/admin/logout')) ?>">
                        <?= csrf_field() ?>
                        <button type="submit" class="btn btn-outline min-h-10 px-3 py-1.5 text-sm">Keluar</button>
                    </form>
                </div>
            </nav>
        </div>
    </header>

    <main id="konten-utama" tabindex="-1" class="mx-auto w-full max-w-7xl px-4 py-6 outline-none sm:px-6 sm:py-8 lg:px-8">
        <?php if ($flashMessages !== []): ?>
            <div class="mb-5 grid gap-2">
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
    </main>

    <footer class="border-t border-stone-200 bg-white">
        <div class="mx-auto flex max-w-7xl flex-col gap-1 px-4 py-4 text-sm text-stone-600 sm:flex-row sm:items-center sm:justify-between sm:px-6 lg:px-8">
            <p>Panel pengelolaan konten — hanya untuk pengelola berwenang.</p>
            <p>
                <a href="<?= e(url('/')) ?>" class="rounded font-semibold text-forest-700 hover:text-forest-900 hover:underline">
                    Lihat situs publik
                </a>
            </p>
        </div>
    </footer>
</body>
</html>
