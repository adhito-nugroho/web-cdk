<?php
$listing = $listing ?? [];
$items = (array) ($listing['items'] ?? []);
$total = (int) ($listing['total'] ?? 0);
$start = (int) ($listing['start'] ?? 0);
$end = (int) ($listing['end'] ?? 0);
$page = (int) ($listing['page'] ?? 1);
$totalPages = (int) ($listing['totalPages'] ?? 0);

$pageUrl = static function (int $pageNumber): string {
    return url_dengan_query('/publikasi/dokumen', [
        'page' => $pageNumber > 1 ? $pageNumber : null,
    ]);
};
?>
<?php partial('partials.page-header', [
    'eyebrow' => 'Publikasi',
    'title' => 'Dokumen Publik',
    'description' => 'Dokumen publik resmi ' . (string) ($settings['official_name'] ?? '') . ' beserta jenis, nomor, tanggal terbit, tanggal unggah, dan ukuran berkas.',
    'breadcrumbs' => [
        ['label' => 'Beranda', 'href' => url('/')],
        ['label' => 'Publikasi', 'href' => url('/publikasi')],
        ['label' => 'Dokumen'],
    ],
]); ?>

<?php partial('partials.publication-tabs', ['active' => 'dokumen']); ?>

<section class="bg-stone-50 py-12 sm:py-16">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <?php if ($total > 0): ?>
            <p class="text-base text-stone-600" role="status">
                Menampilkan <?= e((string) $start) ?>&ndash;<?= e((string) $end) ?> dari <?= e((string) $total) ?> dokumen.
            </p>

            <div class="mt-5 overflow-hidden rounded-2xl border border-stone-200 bg-white shadow-sm">
                <div class="overflow-x-auto" role="region" aria-label="Daftar dokumen publik" tabindex="0">
                    <table class="w-full min-w-[960px] divide-y divide-stone-200">
                        <caption class="sr-only">
                            Daftar dokumen publik <?= e((string) ($settings['official_name'] ?? '')) ?>
                        </caption>
                        <thead class="bg-stone-50">
                            <tr>
                                <th scope="col" class="px-5 py-3 text-left text-sm font-bold uppercase tracking-wide text-stone-600">Judul</th>
                                <th scope="col" class="px-5 py-3 text-left text-sm font-bold uppercase tracking-wide text-stone-600">Jenis</th>
                                <th scope="col" class="px-5 py-3 text-left text-sm font-bold uppercase tracking-wide text-stone-600">Tanggal terbit</th>
                                <th scope="col" class="px-5 py-3 text-left text-sm font-bold uppercase tracking-wide text-stone-600">Tanggal unggah</th>
                                <th scope="col" class="px-5 py-3 text-left text-sm font-bold uppercase tracking-wide text-stone-600">Ukuran</th>
                                <th scope="col" class="px-5 py-3 text-left text-sm font-bold uppercase tracking-wide text-stone-600">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-stone-100">
                            <?php foreach ($items as $document): ?>
                                <?php
                                $documentId = (int) ($document['id'] ?? 0);
                                $documentTitle = (string) ($document['title'] ?? '');
                                $publishedAt = $document['published_at'] ?? null;
                                $uploadedAt = $document['uploaded_at'] ?? null;
                                $publishedTimestamp = tersedia($publishedAt) ? strtotime((string) $publishedAt) : false;
                                $uploadedTimestamp = tersedia($uploadedAt) ? strtotime((string) $uploadedAt) : false;
                                $hasFile = tersedia($document['file_path'] ?? null);
                                ?>
                                <tr>
                                    <td class="px-5 py-4 align-top">
                                        <span class="block text-base font-semibold leading-snug text-stone-900"><?= e($documentTitle) ?></span>
                                        <?php if (tersedia($document['description'] ?? null)): ?>
                                            <span class="mt-1 block text-sm leading-relaxed text-stone-600">
                                                <?= e(ringkasan_teks((string) $document['description'], 140)) ?>
                                            </span>
                                        <?php endif; ?>
                                        <span class="mt-1 block text-sm text-stone-500">Format PDF</span>
                                    </td>
                                    <td class="px-5 py-4 align-top text-base text-stone-700">
                                        <?= e(nilai_atau_belum($document['type'] ?? null)) ?>
                                        <?php if (tersedia($document['number'] ?? null)): ?>
                                            <span class="mt-0.5 block text-sm text-stone-500">Nomor <?= e($document['number']) ?></span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="px-5 py-4 align-top text-base text-stone-700">
                                        <time datetime="<?= e($publishedTimestamp !== false ? date('Y-m-d', $publishedTimestamp) : '') ?>">
                                            <?= e(format_tanggal(is_string($publishedAt) ? $publishedAt : null)) ?>
                                        </time>
                                    </td>
                                    <td class="px-5 py-4 align-top text-base text-stone-700">
                                        <time datetime="<?= e($uploadedTimestamp !== false ? date('Y-m-d\TH:i:s', $uploadedTimestamp) : '') ?>">
                                            <?= e(format_tanggal(is_string($uploadedAt) ? $uploadedAt : null)) ?>
                                        </time>
                                    </td>
                                    <td class="whitespace-nowrap px-5 py-4 align-top text-base text-stone-700">
                                        <?= e(format_ukuran_file($document['file_size'] ?? null)) ?>
                                    </td>
                                    <td class="px-5 py-4 align-top">
                                        <?php if ($hasFile): ?>
                                            <a
                                                href="<?= e(url('/publikasi/dokumen/' . $documentId . '/unduh')) ?>"
                                                class="btn btn-primary whitespace-nowrap"
                                                aria-label="Unduh PDF: <?= e($documentTitle) ?>"
                                            >
                                                Unduh PDF
                                            </a>
                                        <?php else: ?>
                                            <span class="text-sm text-stone-500">Berkas belum tersedia</span>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <?php partial('partials.pagination', [
                'currentPage' => $page,
                'totalPages' => $totalPages,
                'label' => 'Navigasi halaman dokumen',
                'pageUrl' => $pageUrl,
            ]); ?>
        <?php else: ?>
            <?php partial('partials.empty-state', [
                'title' => 'Data belum tersedia',
                'message' => 'Dokumen akan ditampilkan setelah tersedia dan berstatus terbit.',
            ]); ?>
        <?php endif; ?>
    </div>
</section>
