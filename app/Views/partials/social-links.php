<?php
/*
 * Daftar tautan media sosial resmi. Hanya URL http/https yang ditampilkan.
 *
 * Parameter:
 * - $socialLinks: array<string, string|null> dengan kunci instagram/youtube
 * - $tone: 'dark' untuk latar gelap (footer) atau 'light' untuk latar terang
 */
$links = [];

foreach (['instagram' => 'Instagram', 'youtube' => 'YouTube'] as $key => $label) {
    $url = $socialLinks[$key] ?? null;

    if (!is_string($url) || preg_match('#^https?://#i', $url) !== 1) {
        continue;
    }

    $links[$key] = ['label' => $label, 'url' => $url];
}

if ($links === []) {
    return;
}

$tone = $tone ?? 'dark';
$linkClass = $tone === 'light'
    ? 'inline-flex min-h-11 items-center gap-2 rounded-lg border border-stone-300 bg-white px-3 py-2 text-sm font-semibold text-forest-800 transition-colors hover:border-forest-400 hover:bg-forest-50'
    : 'inline-flex min-h-11 items-center gap-2 rounded-lg border border-white/20 px-3 py-2 text-sm font-semibold text-forest-100 transition-colors hover:border-white/40 hover:bg-white/10 hover:text-white';
?>
<ul class="flex flex-wrap gap-2.5">
    <?php foreach ($links as $key => $link): ?>
        <li>
            <a
                href="<?= e($link['url']) ?>"
                class="<?= $linkClass ?>"
                target="_blank"
                rel="noopener noreferrer"
                aria-label="<?= e($link['label']) ?> (terbuka di tab baru)"
            >
                <?php if ($key === 'instagram'): ?>
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                        <rect x="3" y="3" width="18" height="18" rx="5" />
                        <circle cx="12" cy="12" r="4" />
                        <circle cx="17.5" cy="6.5" r="1" fill="currentColor" stroke="none" />
                    </svg>
                <?php else: ?>
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                        <rect x="2.5" y="5.5" width="19" height="13" rx="4" />
                        <path d="M10.5 9.5l4.5 2.5-4.5 2.5z" fill="currentColor" stroke="none" />
                    </svg>
                <?php endif; ?>
                <span><?= e($link['label']) ?></span>
            </a>
        </li>
    <?php endforeach; ?>
</ul>
