<?php
$item = $item ?? [];
$title = (string) ($item['title'] ?? '');
$slug = (string) ($item['slug'] ?? '');
$newsUrl = url('/publikasi/berita/' . rawurlencode($slug));
$categoryColor = is_string($item['category_color'] ?? null) && preg_match('/^#[0-9a-fA-F]{6}$/', $item['category_color']) === 1
    ? $item['category_color']
    : '#166534';
$categoryTextColor = warna_teks_kontras($categoryColor);
$publishedAt = $item['published_at'] ?? null;
$publishedTimestamp = tersedia($publishedAt) ? strtotime((string) $publishedAt) : false;
$dateTime = $publishedTimestamp !== false ? date('Y-m-d\TH:i:s', $publishedTimestamp) : '';
$excerpt = trim((string) ($item['excerpt'] ?? ''));
if ($excerpt === '') {
    $excerpt = trim((string) ($item['content'] ?? ''));
}
$excerptText = ringkasan_teks($excerpt, 170);
$imageUrl = tersedia($item['image_path'] ?? null) ? media_url((string) $item['image_path']) : null;
$imageAlt = array_key_exists('image_alt', $item) && $item['image_alt'] !== null
    ? (string) $item['image_alt']
    : $title;
?>
<article class="flex flex-col overflow-hidden rounded-2xl border border-stone-200 bg-white shadow-sm">
    <div class="aspect-video bg-gradient-to-br from-forest-100 via-forest-50 to-stone-100">
        <?php if ($imageUrl !== null): ?>
            <img
                src="<?= e($imageUrl) ?>"
                alt="<?= e($imageAlt) ?>"
                class="h-full w-full object-cover"
                loading="lazy"
                width="640"
                height="360"
            >
        <?php else: ?>
            <div class="flex h-full items-center justify-center">
                <div class="text-center">
                    <svg class="mx-auto h-10 w-10 text-forest-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
                        <rect x="3" y="5" width="18" height="14" rx="2" />
                        <circle cx="8.5" cy="10" r="1.5" />
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21 15l-4.5-4.5L7 20" />
                    </svg>
                    <span class="mt-2 block text-sm font-medium text-stone-500">Gambar belum tersedia</span>
                </div>
            </div>
        <?php endif; ?>
    </div>

    <div class="flex flex-1 flex-col p-5">
        <div class="flex flex-wrap items-center gap-2">
            <time datetime="<?= e($dateTime) ?>" class="text-sm font-medium text-stone-500">
                <?= e(format_tanggal(is_string($publishedAt) ? $publishedAt : null)) ?>
            </time>
            <?php if (tersedia($item['category_name'] ?? null)): ?>
                <span
                    class="rounded-full px-2.5 py-0.5 text-sm font-semibold"
                    style="background-color: <?= e($categoryColor) ?>; color: <?= e($categoryTextColor) ?>;"
                >
                    <?= e($item['category_name']) ?>
                </span>
            <?php endif; ?>
        </div>

        <h2 class="mt-2 text-xl font-bold leading-snug text-stone-900">
            <a href="<?= e($newsUrl) ?>" class="rounded hover:text-forest-700 hover:underline"><?= e($title) ?></a>
        </h2>

        <?php if ($excerptText !== ''): ?>
            <p class="mt-2 text-base leading-relaxed text-stone-700"><?= e($excerptText) ?></p>
        <?php endif; ?>

        <?php if (tersedia($item['source_name'] ?? null)): ?>
            <p class="mt-3 text-sm text-stone-500">Sumber: <?= e($item['source_name']) ?></p>
        <?php endif; ?>

        <p class="mt-auto pt-4">
            <a
                href="<?= e($newsUrl) ?>"
                class="inline-flex items-center gap-1.5 rounded text-base font-semibold text-forest-700 hover:text-forest-900 hover:underline"
            >
                Baca selengkapnya
                <span class="sr-only"> tentang <?= e($title) ?></span>
                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14M13 6l6 6-6 6" />
                </svg>
            </a>
        </p>
    </div>
</article>
