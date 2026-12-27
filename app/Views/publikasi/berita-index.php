<?php
$listing = $listing ?? [];
$items = (array) ($listing['items'] ?? []);
$categories = (array) ($listing['categories'] ?? []);
$search = (string) ($listing['search'] ?? '');
$categorySlug = (string) ($listing['categorySlug'] ?? '');
$selectedCategory = $listing['selectedCategory'] ?? null;
$hasFilters = (bool) ($listing['hasFilters'] ?? false);
$invalidCategory = (bool) ($listing['invalidCategory'] ?? false);
$total = (int) ($listing['total'] ?? 0);
$start = (int) ($listing['start'] ?? 0);
$end = (int) ($listing['end'] ?? 0);
$page = (int) ($listing['page'] ?? 1);
$totalPages = (int) ($listing['totalPages'] ?? 0);
$searchMax = max(1, (int) config('app.publication.search_max_length', 100));

$pageUrl = static function (int $pageNumber) use ($search, $categorySlug): string {
    return url_dengan_query('/publikasi', [
        'q' => $search,
        'kategori' => $categorySlug,
        'page' => $pageNumber > 1 ? $pageNumber : null,
    ]);
};
?>
<?php partial('partials.page-header', [
    'eyebrow' => 'Publikasi',
    'title' => 'Berita dan Pengumuman',
    'description' => 'Berita, pengumuman, dan publikasi resmi ' . (string) ($settings['official_name'] ?? '') . '.',
    'breadcrumbs' => [
        ['label' => 'Beranda', 'href' => url('/')],
        ['label' => 'Publikasi'],
    ],
]); ?>

<?php partial('partials.publication-tabs', ['active' => 'berita']); ?>

<section class="bg-stone-50 py-12 sm:py-16">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <form
            method="get"
            action="<?= e(url('/publikasi')) ?>"
            role="search"
            aria-label="Cari dan filter berita"
            class="rounded-2xl border border-stone-200 bg-white p-5 shadow-sm sm:p-6"
        >
            <div class="grid gap-4 md:grid-cols-[minmax(0,1fr)_minmax(0,15rem)_auto] md:items-end">
                <div>
                    <label for="berita-q" class="block text-sm font-bold text-stone-700">Cari berita</label>
                    <input
                        id="berita-q"
                        name="q"
                        type="search"
                        value="<?= e($search) ?>"
                        maxlength="<?= e((string) $searchMax) ?>"
                        placeholder="Kata kunci judul atau ringkasan"
                        autocomplete="off"
                        class="mt-1.5 block w-full rounded-lg border border-stone-300 bg-white px-3.5 py-2.5 text-base text-stone-900 placeholder:text-stone-400 focus:border-forest-600 focus:ring-2 focus:ring-forest-200"
                    >
                </div>

                <div>
                    <label for="berita-kategori" class="block text-sm font-bold text-stone-700">Kategori</label>
                    <select
                        id="berita-kategori"
                        name="kategori"
                        class="mt-1.5 block w-full rounded-lg border border-stone-300 bg-white px-3.5 py-2.5 text-base text-stone-900 focus:border-forest-600 focus:ring-2 focus:ring-forest-200"
                    >
                        <option value="">Semua kategori</option>
                        <?php foreach ($categories as $category): ?>
                            <?php $slug = (string) ($category['slug'] ?? ''); ?>
                            <option value="<?= e($slug) ?>" <?= $categorySlug === $slug ? 'selected' : '' ?>>
                                <?= e((string) ($category['name'] ?? '')) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="flex flex-wrap gap-2">
                    <button type="submit" class="btn btn-primary">Terapkan</button>
                    <?php if ($hasFilters): ?>
                        <a href="<?= e(url('/publikasi')) ?>" class="btn btn-outline">Reset</a>
                    <?php endif; ?>
                </div>
            </div>
        </form>

        <?php if ($total > 0): ?>
            <p class="mt-6 text-base text-stone-600" role="status">
                Menampilkan <?= e((string) $start) ?>&ndash;<?= e((string) $end) ?> dari <?= e((string) $total) ?> berita
                <?php if ($search !== ''): ?>
                    untuk kata kunci <strong class="font-semibold text-stone-800">&ldquo;<?= e($search) ?>&rdquo;</strong>
                <?php endif; ?>
                <?php if (is_array($selectedCategory)): ?>
                    dalam kategori <strong class="font-semibold text-stone-800"><?= e((string) ($selectedCategory['name'] ?? '')) ?></strong>
                <?php endif; ?>.
            </p>

            <div class="mt-5 grid gap-5 md:grid-cols-2 lg:grid-cols-3">
                <?php foreach ($items as $item): ?>
                    <?php partial('partials.news-card', ['item' => $item]); ?>
                <?php endforeach; ?>
            </div>

            <?php partial('partials.pagination', [
                'currentPage' => $page,
                'totalPages' => $totalPages,
                'label' => 'Navigasi halaman berita',
                'pageUrl' => $pageUrl,
            ]); ?>
        <?php else: ?>
            <div class="mt-6">
                <?php if ($invalidCategory): ?>
                    <?php partial('partials.empty-state', [
                        'title' => 'Kategori tidak ditemukan',
                        'message' => 'Kategori yang dipilih tidak tersedia. Pilih kategori lain atau reset filter pencarian.',
                    ]); ?>
                <?php elseif ($hasFilters): ?>
                    <?php partial('partials.empty-state', [
                        'title' => 'Tidak ada berita yang sesuai',
                        'message' => 'Tidak ada berita terbit yang cocok dengan pencarian atau filter yang dipilih. Coba kata kunci lain atau reset filter.',
                    ]); ?>
                <?php else: ?>
                    <?php partial('partials.empty-state', [
                        'title' => 'Data belum tersedia',
                        'message' => 'Berita akan ditampilkan setelah tersedia dan berstatus terbit.',
                    ]); ?>
                <?php endif; ?>
            </div>
        <?php endif; ?>
    </div>
</section>
