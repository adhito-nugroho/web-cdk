<?php
$listing = $listing ?? [];
$items = (array) ($listing['items'] ?? []);
$total = (int) ($listing['total'] ?? 0);
$start = (int) ($listing['start'] ?? 0);
$end = (int) ($listing['end'] ?? 0);
$page = (int) ($listing['page'] ?? 1);
$totalPages = (int) ($listing['totalPages'] ?? 0);
$status = (string) ($listing['status'] ?? '');
$search = (string) ($listing['search'] ?? '');
$hasFilter = $status !== '' || $search !== '';

$pageUrl = static function (int $pageNumber) use ($status, $search): string {
    return url_dengan_query('/admin/statistik', [
        'q' => $search,
        'status' => $status,
        'page' => $pageNumber > 1 ? $pageNumber : null,
    ]);
};
?>
<div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
    <div>
        <p class="eyebrow text-forest-600">Data</p>
        <h1 class="mt-1 text-2xl font-bold tracking-tight text-forest-950 sm:text-3xl">Statistik</h1>
        <p class="mt-2 text-base text-stone-600">Setiap statistik terbit wajib memiliki wilayah, indikator, periode, sumber, dan tanggal pembaruan.</p>
    </div>
    <a href="<?= e(url('/admin/statistik/tambah')) ?>" class="btn btn-primary">Tambah statistik</a>
</div>

<form
    method="get"
    action="<?= e(url('/admin/statistik')) ?>"
    role="search"
    aria-label="Cari dan filter statistik"
    class="mt-6 rounded-2xl border border-stone-200 bg-white p-5 shadow-sm"
>
    <div class="grid gap-4 md:grid-cols-[minmax(0,1fr)_minmax(0,13rem)_auto] md:items-end">
        <div>
            <label for="admin-statistik-q" class="block text-sm font-bold text-stone-700">Cari statistik</label>
            <input
                id="admin-statistik-q"
                name="q"
                type="search"
                value="<?= e($search) ?>"
                maxlength="<?= e((string) max(1, (int) config('app.publication.search_max_length', 100))) ?>"
                placeholder="Indikator, wilayah, atau sumber"
                autocomplete="off"
                class="mt-1.5 block w-full rounded-lg border border-stone-300 bg-white px-3.5 py-2.5 text-base text-stone-900 focus:border-forest-600 focus:ring-2 focus:ring-forest-200"
            >
        </div>
        <div>
            <label for="admin-statistik-status" class="block text-sm font-bold text-stone-700">Status</label>
            <select
                id="admin-statistik-status"
                name="status"
                class="mt-1.5 block w-full rounded-lg border border-stone-300 bg-white px-3.5 py-2.5 text-base text-stone-900 focus:border-forest-600 focus:ring-2 focus:ring-forest-200"
            >
                <option value="">Semua status</option>
                <option value="draft" <?= $status === 'draft' ? 'selected' : '' ?>>Draf</option>
                <option value="published" <?= $status === 'published' ? 'selected' : '' ?>>Terbit</option>
            </select>
        </div>
        <div class="flex flex-wrap gap-2">
            <button type="submit" class="btn btn-primary">Terapkan</button>
            <?php if ($hasFilter): ?>
                <a href="<?= e(url('/admin/statistik')) ?>" class="btn btn-outline">Reset</a>
            <?php endif; ?>
        </div>
    </div>
</form>

<?php if ($total === 0): ?>
    <div class="mt-6 rounded-2xl border border-stone-200 bg-white p-6 shadow-sm">
        <?php if ($hasFilter): ?>
            <p class="text-base font-semibold text-stone-900">Tidak ada statistik yang sesuai</p>
            <p class="mt-1 text-base text-stone-600">Coba kata kunci atau filter lain, atau reset filter pencarian.</p>
        <?php else: ?>
            <p class="text-base font-semibold text-stone-900">Belum ada data statistik</p>
            <p class="mt-1 text-base text-stone-600">Tambahkan data statistik pertama melalui tombol &ldquo;Tambah statistik&rdquo;.</p>
        <?php endif; ?>
    </div>
<?php else: ?>
    <p class="mt-6 text-base text-stone-600" role="status">
        Menampilkan <?= e((string) $start) ?>&ndash;<?= e((string) $end) ?> dari <?= e((string) $total) ?> data statistik.
    </p>

    <div class="mt-3 overflow-hidden rounded-2xl border border-stone-200 bg-white shadow-sm">
        <div class="relative overflow-x-auto" role="region" aria-label="Daftar statistik panel admin" tabindex="0">
            <table class="min-w-[1180px] w-full divide-y divide-stone-200">
                <caption class="sr-only">Daftar data statistik pada panel admin</caption>
                <thead class="bg-stone-50">
                    <tr>
                        <th scope="col" class="px-4 py-3 text-left text-sm font-bold uppercase tracking-wide text-stone-600">Indikator</th>
                        <th scope="col" class="px-4 py-3 text-left text-sm font-bold uppercase tracking-wide text-stone-600">Nilai</th>
                        <th scope="col" class="px-4 py-3 text-left text-sm font-bold uppercase tracking-wide text-stone-600">Periode</th>
                        <th scope="col" class="px-4 py-3 text-left text-sm font-bold uppercase tracking-wide text-stone-600">Sumber</th>
                        <th scope="col" class="px-4 py-3 text-left text-sm font-bold uppercase tracking-wide text-stone-600">Diperbarui</th>
                        <th scope="col" class="px-4 py-3 text-left text-sm font-bold uppercase tracking-wide text-stone-600">Status</th>
                        <th scope="col" class="px-4 py-3 text-left text-sm font-bold uppercase tracking-wide text-stone-600">Beranda</th>
                        <th scope="col" class="px-4 py-3 text-left text-sm font-bold uppercase tracking-wide text-stone-600">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-stone-100">
                    <?php foreach ($items as $statistic): ?>
                        <?php
                        $id = (int) $statistic['id'];
                        $isPublished = ((string) ($statistic['status'] ?? '')) === 'published';
                        $onHome = (int) ($statistic['display_on_home'] ?? 0) === 1;
                        $hasValue = tersedia($statistic['numeric_value'] ?? null);
                        ?>
                        <tr>
                            <td class="px-4 py-4 align-top">
                                <span class="block text-base font-semibold text-stone-900"><?= e(nilai_atau_belum($statistic['indicator'] ?? null)) ?></span>
                                <span class="mt-0.5 block text-sm text-stone-500"><?= e(nilai_atau_belum($statistic['region'] ?? null)) ?></span>
                            </td>
                            <td class="px-4 py-4 align-top text-base text-stone-800">
                                <?php if ($hasValue): ?>
                                    <?= e(format_angka($statistic['numeric_value'])) ?><?= tersedia($statistic['unit'] ?? null) ? ' ' . e((string) $statistic['unit']) : '' ?>
                                <?php else: ?>
                                    <span class="text-sm text-stone-600">Data belum tersedia</span>
                                <?php endif; ?>
                            </td>
                            <td class="px-4 py-4 align-top text-sm text-stone-700"><?= e(nilai_atau_belum($statistic['period_label'] ?? null)) ?></td>
                            <td class="px-4 py-4 align-top text-sm text-stone-700"><?= e(nilai_atau_belum($statistic['source_name'] ?? null)) ?></td>
                            <td class="px-4 py-4 align-top text-sm text-stone-700">
                                <?= e(format_tanggal(isset($statistic['updated_date']) ? (string) $statistic['updated_date'] : null, 'Belum ditentukan')) ?>
                            </td>
                            <td class="px-4 py-4 align-top">
                                <span class="inline-block rounded-full px-2.5 py-0.5 text-sm font-bold <?= $isPublished ? 'bg-green-100 text-green-900' : 'bg-stone-200 text-stone-800' ?>">
                                    <?= $isPublished ? 'Terbit' : 'Draf' ?>
                                </span>
                            </td>
                            <td class="px-4 py-4 align-top text-sm text-stone-700"><?= $onHome ? 'Ya' : 'Tidak' ?></td>
                            <td class="px-4 py-4 align-top">
                                <div class="flex flex-wrap gap-1.5">
                                    <a
                                        href="<?= e(url('/admin/statistik/' . $id . '/ubah')) ?>"
                                        class="inline-flex min-h-10 items-center rounded-lg border border-forest-300 px-3 py-1.5 text-sm font-semibold text-forest-800 hover:bg-forest-50"
                                    >Ubah<span class="sr-only">: <?= e(nilai_atau_belum($statistic['indicator'] ?? null)) ?></span></a>
                                    <a
                                        href="<?= e(url('/admin/statistik/' . $id . '/hapus')) ?>"
                                        class="inline-flex min-h-10 items-center rounded-lg border border-red-300 px-3 py-1.5 text-sm font-semibold text-red-800 hover:bg-red-50"
                                    >Hapus<span class="sr-only">: <?= e(nilai_atau_belum($statistic['indicator'] ?? null)) ?></span></a>
                                </div>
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
        'label' => 'Navigasi halaman statistik panel admin',
        'pageUrl' => $pageUrl,
    ]); ?>
<?php endif; ?>
