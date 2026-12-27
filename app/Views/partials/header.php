<?php
$isActive = static fn (array $item): bool => ($currentNav ?? null) === ($item['key'] ?? null);
?>
<div class="bg-forest-950 text-forest-100">
    <div class="mx-auto flex max-w-7xl flex-col gap-1 px-4 py-2 text-sm sm:flex-row sm:items-center sm:justify-between sm:gap-4 sm:px-6 lg:px-8">
        <p class="font-medium">Situs resmi <?= e($governmentName) ?></p>
        <p class="text-forest-200"><?= e($legalBasisName) ?></p>
    </div>
</div>

<header
    class="sticky top-0 z-40 border-b border-stone-200 bg-white/95 backdrop-blur"
    x-data="{ open: false }"
    @keydown.escape.window="open = false"
>
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between gap-3 py-3">
            <a href="<?= e(url('/')) ?>" class="flex min-w-0 items-center gap-3 rounded-lg">
                <?php if ($hasLogo): ?>
                    <img
                        src="<?= e(asset($logoPath)) ?>"
                        alt="Lambang Pemerintah Provinsi Jawa Timur"
                        width="45"
                        height="64"
                        class="h-14 w-auto shrink-0 sm:h-16"
                    >
                <?php endif; ?>
                <span class="min-w-0">
                    <span class="block text-base font-bold leading-tight text-forest-900 sm:text-lg">
                        <?= e($officialName) ?>
                    </span>
                    <span class="mt-0.5 block text-sm leading-snug text-stone-600 sm:text-base">
                        <?= e($agencyName) ?>
                    </span>
                </span>
            </a>

            <nav class="hidden items-center gap-0.5 lg:flex" aria-label="Navigasi utama">
                <?php foreach ($navigation as $item): ?>
                    <?php $active = $isActive($item); ?>
                    <a
                        href="<?= e(url((string) $item['href'])) ?>"
                        class="<?= $active
                            ? 'rounded-lg bg-forest-50 px-3 py-2 text-[0.9375rem] font-bold text-forest-900'
                            : 'rounded-lg px-3 py-2 text-[0.9375rem] font-medium text-stone-700 hover:bg-stone-100 hover:text-forest-900' ?>"
                        <?= $active ? 'aria-current="page"' : '' ?>
                    >
                        <?= e($item['label']) ?>
                    </a>
                <?php endforeach; ?>
            </nav>

            <button
                type="button"
                class="inline-flex h-11 w-11 shrink-0 items-center justify-center rounded-lg border border-stone-300 text-forest-900 hover:bg-stone-100 focus-visible:outline-accent-500 lg:hidden"
                @click="open = !open"
                :aria-expanded="open ? 'true' : 'false'"
                aria-controls="menu-seluler"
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
            id="menu-seluler"
            class="border-t border-stone-200 py-3 lg:hidden"
            aria-label="Navigasi seluler"
            x-show="open"
            x-cloak
            x-transition.opacity.duration.150ms
        >
            <ul class="grid gap-1">
                <?php foreach ($navigation as $item): ?>
                    <?php $active = $isActive($item); ?>
                    <li>
                        <a
                            href="<?= e(url((string) $item['href'])) ?>"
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
        </nav>
    </div>
</header>
