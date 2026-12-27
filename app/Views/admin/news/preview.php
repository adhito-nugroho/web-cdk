<?php
$item = $item ?? [];
$title = (string) ($item['title'] ?? '');
$isPublished = ((string) ($item['status'] ?? '')) === 'published';
$categoryColor = is_string($item['category_color'] ?? null) && preg_match('/^#[0-9a-fA-F]{6}$/', $item['category_color']) === 1
    ? $item['category_color']
    : '#166534';
$publishedAt = $item['published_at'] ?? null;
$imagePath = $item['image_path'] ?? null;
$imageUrl = tersedia($imagePath) ? media_url((string) $imagePath) : null;
$imageAlt = $item['image_alt'] ?? null;
$altText = $imageAlt === null ? $title : (string) $imageAlt;
$excerpt = trim((string) ($item['excerpt'] ?? ''));
$paragraphs = paragraf_teks(isset($item['content']) ? (string) $item['content'] : null);
$sourceUrl = is_string($item['source_url'] ?? null) && preg_match('#^https?://#i', $item['source_url']) === 1
    ? $item['source_url']
    : null;
$id = (int) ($item['id'] ?? 0);
?>
<div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
    <div>
        <p class="eyebrow text-forest-600">Pratinjau draf</p>
        <h1 class="mt-1 text-2xl font-bold tracking-tight text-forest-950 sm:text-3xl">Pratinjau berita</h1>
        <p class="mt-2 text-base text-stone-600">
            Tampilan ini hanya dapat dilihat oleh pengelola yang masuk.
            Status saat ini: <strong class="font-semibold text-stone-800"><?= $isPublished ? 'Terbit' : 'Draf' ?></strong>.
        </p>
    </div>
    <div class="flex flex-wrap gap-2">
        <a href="<?= e(url('/admin/berita/' . $id . '/ubah')) ?>" class="btn btn-primary">Ubah berita</a>
        <a href="<?= e(url('/admin/berita')) ?>" class="btn btn-outline">Kembali ke daftar</a>
    </div>
</div>

<div class="mt-6 rounded-xl border border-amber-300 bg-amber-50 px-4 py-3 text-base font-medium text-amber-950" role="note">
    Pratinjau internal — belum tentu tampil di situs publik.
    <?php if ($isPublished && $publishedAt !== null): ?>
        <a
            href="<?= e(url('/publikasi/berita/' . rawurlencode((string) ($item['slug'] ?? '')))) ?>"
            class="font-bold underline hover:no-underline"
        >Buka halaman publik</a>
    <?php endif; ?>
</div>

<article class="mt-6 rounded-2xl border border-stone-200 bg-white p-5 shadow-sm sm:p-8" aria-labelledby="judul-pratinjau">
    <h2 id="judul-pratinjau" class="text-3xl font-bold leading-tight tracking-tight text-stone-900"><?= e($title) ?></h2>

    <div class="mt-4 flex flex-wrap items-center gap-2 border-b border-stone-200 pb-4">
        <time datetime="<?= e((string) ($publishedAt ?? '')) ?>" class="text-base font-medium text-stone-600">
            <?= e(format_tanggal(is_string($publishedAt) ? $publishedAt : null)) ?>
        </time>
        <?php if (tersedia($item['category_name'] ?? null)): ?>
            <span
                class="rounded-full px-2.5 py-0.5 text-sm font-semibold"
                style="background-color: <?= e($categoryColor) ?>; color: <?= e(warna_teks_kontras($categoryColor)) ?>;"
            >
                <?= e((string) $item['category_name']) ?>
            </span>
        <?php endif; ?>
    </div>

    <?php if ($imageUrl !== null): ?>
        <figure class="mt-5 overflow-hidden rounded-2xl border border-stone-200 bg-stone-100">
            <img
                src="<?= e($imageUrl) ?>"
                alt="<?= e($altText) ?>"
                class="aspect-video w-full object-cover"
                width="1280"
                height="720"
            >
        </figure>
    <?php endif; ?>

    <?php if ($excerpt !== ''): ?>
        <p class="mt-6 text-lg font-medium leading-relaxed text-stone-800"><?= e($excerpt) ?></p>
    <?php endif; ?>

    <?php if ($paragraphs !== []): ?>
        <div class="mt-5 grid gap-4 text-lg leading-relaxed text-stone-700">
            <?php foreach ($paragraphs as $paragraph): ?>
                <p><?= nl2br(e($paragraph)) ?></p>
            <?php endforeach; ?>
        </div>
    <?php else: ?>
        <p class="mt-6 rounded-xl border border-dashed border-stone-300 bg-stone-50 px-4 py-6 text-center text-base text-stone-600">
            Isi berita belum diisi.
        </p>
    <?php endif; ?>

    <?php if (tersedia($item['source_name'] ?? null) || $sourceUrl !== null): ?>
        <aside class="mt-8 rounded-2xl border border-stone-200 bg-stone-50 p-5" aria-label="Sumber berita">
            <p class="text-sm font-bold uppercase tracking-wide text-forest-700">Sumber</p>
            <?php if (tersedia($item['source_name'] ?? null)): ?>
                <p class="mt-1 text-base text-stone-800"><?= e((string) $item['source_name']) ?></p>
            <?php endif; ?>
            <?php if ($sourceUrl !== null): ?>
                <p class="mt-2">
                    <a
                        href="<?= e($sourceUrl) ?>"
                        class="inline-flex rounded text-base font-semibold text-forest-700 hover:text-forest-900 hover:underline"
                        target="_blank"
                        rel="noopener noreferrer nofollow"
                    >Buka sumber asli <span class="sr-only">(terbuka di tab baru)</span></a>
                </p>
            <?php endif; ?>
        </aside>
    <?php endif; ?>
</article>
