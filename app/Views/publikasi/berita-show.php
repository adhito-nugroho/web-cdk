<?php
$item = $item ?? [];
$title = (string) ($item['title'] ?? '');
$categoryColor = is_string($item['category_color'] ?? null) && preg_match('/^#[0-9a-fA-F]{6}$/', $item['category_color']) === 1
    ? $item['category_color']
    : '#166534';
$categoryTextColor = warna_teks_kontras($categoryColor);
$publishedAt = $item['published_at'] ?? null;
$publishedTimestamp = tersedia($publishedAt) ? strtotime((string) $publishedAt) : false;
$dateTime = $publishedTimestamp !== false ? date('Y-m-d\TH:i:s', $publishedTimestamp) : '';
$excerpt = trim((string) ($item['excerpt'] ?? ''));
$paragraphs = paragraf_teks(isset($item['content']) ? (string) $item['content'] : null);
$sourceUrl = is_string($item['source_url'] ?? null) && preg_match('#^https?://#i', $item['source_url']) === 1
    ? $item['source_url']
    : null;
$imageUrl = tersedia($item['image_path'] ?? null) ? media_url((string) $item['image_path']) : null;
$imageAlt = array_key_exists('image_alt', $item) && $item['image_alt'] !== null
    ? (string) $item['image_alt']
    : $title;
?>
<?php partial('partials.page-header', [
    'eyebrow' => tersedia($item['category_name'] ?? null) ? (string) $item['category_name'] : 'Berita',
    'title' => $title,
    'description' => '',
    'breadcrumbs' => [
        ['label' => 'Beranda', 'href' => url('/')],
        ['label' => 'Publikasi', 'href' => url('/publikasi')],
        ['label' => $title],
    ],
]); ?>

<article class="bg-white py-10 sm:py-14">
    <div class="mx-auto max-w-3xl px-4 sm:px-6 lg:px-8">
        <div class="flex flex-wrap items-center gap-2 border-b border-stone-200 pb-5">
            <time datetime="<?= e($dateTime) ?>" class="text-base font-medium text-stone-600">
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

        <?php if ($imageUrl !== null): ?>
            <figure class="mt-6 overflow-hidden rounded-2xl border border-stone-200 bg-stone-100">
                <img
                    src="<?= e($imageUrl) ?>"
                    alt="<?= e($imageAlt) ?>"
                    class="aspect-video w-full object-cover"
                    width="1280"
                    height="720"
                >
            </figure>
        <?php endif; ?>

        <?php if ($excerpt !== ''): ?>
            <p class="mt-6 text-lg font-medium leading-relaxed text-stone-800">
                <?= e($excerpt) ?>
            </p>
        <?php endif; ?>

        <?php if ($paragraphs !== []): ?>
            <div class="mt-5 grid gap-4 text-lg leading-relaxed text-stone-700">
                <?php foreach ($paragraphs as $paragraph): ?>
                    <p><?= nl2br(e($paragraph)) ?></p>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div class="mt-6">
                <?php partial('partials.empty-state', [
                    'title' => 'Data belum tersedia',
                    'message' => 'Isi berita belum tersedia untuk ditampilkan.',
                ]); ?>
            </div>
        <?php endif; ?>

        <?php if (tersedia($item['source_name'] ?? null) || $sourceUrl !== null): ?>
            <aside class="mt-8 rounded-2xl border border-stone-200 bg-stone-50 p-5" aria-label="Sumber berita">
                <p class="text-sm font-bold uppercase tracking-wide text-forest-700">Sumber</p>
                <?php if (tersedia($item['source_name'] ?? null)): ?>
                    <p class="mt-1 text-base text-stone-800"><?= e($item['source_name']) ?></p>
                <?php endif; ?>
                <?php if ($sourceUrl !== null): ?>
                    <p class="mt-2">
                        <a
                            href="<?= e($sourceUrl) ?>"
                            class="inline-flex items-center gap-1.5 rounded text-base font-semibold text-forest-700 hover:text-forest-900 hover:underline"
                            target="_blank"
                            rel="noopener noreferrer nofollow"
                        >
                            Buka sumber asli
                            <span class="sr-only">(terbuka di tab baru)</span>
                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M14 5h5v5M19 5l-8 8M10 6H7a2 2 0 00-2 2v9a2 2 0 002 2h9a2 2 0 002-2v-3" />
                            </svg>
                        </a>
                    </p>
                <?php endif; ?>
            </aside>
        <?php endif; ?>

        <div class="mt-10 border-t border-stone-200 pt-6">
            <a href="<?= e(url('/publikasi')) ?>" class="btn btn-outline">
                <span aria-hidden="true">&larr;</span>
                Kembali ke daftar berita
            </a>
        </div>
    </div>
</article>
