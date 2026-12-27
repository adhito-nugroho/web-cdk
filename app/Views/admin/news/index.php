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
    return url_dengan_query('/admin/berita', [
        'q' => $search,
        'status' => $status,
        'page' => $pageNumber > 1 ? $pageNumber : null,
    ]);
};
?>
<div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
    <div>
        <p class="eyebrow text-forest-600">Publikasi</p>
        <h1 class="mt-1 text-2xl font-bold tracking-tight text-forest-950 sm:text-3xl">Berita</h1>
        <p class="mt-2 text-base text-stone-600">Kelola berita, draf, dan status penerbitan.</p>
    </div>
    <div class="flex flex-wrap gap-2">
        <a href="<?= e(url('/admin/berita/tambah')) ?>" class="btn btn-primary">Tambah berita</a>
    </div>
</div>

<form
    method="get"
    action="<?= e(url('/admin/berita')) ?>"
    role="search"
    aria-label="Cari dan filter berita"
    class="mt-6 rounded-2xl border border-stone-200 bg-white p-5 shadow-sm"
>
    <div class="grid gap-4 md:grid-cols-[minmax(0,1fr)_minmax(0,13rem)_auto] md:items-end">
        <div>
            <label for="admin-berita-q" class="block text-sm font-bold text-stone-700">Cari berita</label>
            <input
                id="admin-berita-q"
                name="q"
                type="search"
                value="<?= e($search) ?>"
                maxlength="<?= e((string) max(1, (int) config('app.publication.search_max_length', 100))) ?>"
                placeholder="Judul atau ringkasan"
                autocomplete="off"
                class="mt-1.5 block w-full rounded-lg border border-stone-300 bg-white px-3.5 py-2.5 text-base text-stone-900 focus:border-forest-600 focus:ring-2 focus:ring-forest-200"
            >
        </div>
        <div>
            <label for="admin-berita-status" class="block text-sm font-bold text-stone-700">Status</label>
            <select
                id="admin-berita-status"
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
                <a href="<?= e(url('/admin/berita')) ?>" class="btn btn-outline">Reset</a>
            <?php endif; ?>
        </div>
    </div>
</form>

<?php if ($total === 0): ?>
    <div class="mt-6 rounded-2xl border border-stone-200 bg-white p-6 shadow-sm">
        <?php if ($hasFilter): ?>
            <p class="text-base font-semibold text-stone-900">Tidak ada berita yang sesuai</p>
            <p class="mt-1 text-base text-stone-600">Coba kata kunci atau filter lain, atau reset filter pencarian.</p>
        <?php else: ?>
            <p class="text-base font-semibold text-stone-900">Belum ada berita</p>
            <p class="mt-1 text-base text-stone-600">Tambahkan berita pertama melalui tombol &ldquo;Tambah berita&rdquo;.</p>
        <?php endif; ?>
    </div>
<?php else: ?>
    <p class="mt-6 text-base text-stone-600" role="status">
        Menampilkan <?= e((string) $start) ?>&ndash;<?= e((string) $end) ?> dari <?= e((string) $total) ?> berita.
    </p>

    <div class="mt-3 overflow-hidden rounded-2xl border border-stone-200 bg-white shadow-sm">
        <div class="relative overflow-x-auto" role="region" aria-label="Daftar berita panel admin" tabindex="0">
            <table class="min-w-[960px] w-full divide-y divide-stone-200">
                <caption class="sr-only">Daftar berita pada panel admin</caption>
                <thead class="bg-stone-50">
                    <tr>
                        <th scope="col" class="px-4 py-3 text-left text-sm font-bold uppercase tracking-wide text-stone-600">Judul</th>
                        <th scope="col" class="px-4 py-3 text-left text-sm font-bold uppercase tracking-wide text-stone-600">Kategori</th>
                        <th scope="col" class="px-4 py-3 text-left text-sm font-bold uppercase tracking-wide text-stone-600">Status</th>
                        <th scope="col" class="px-4 py-3 text-left text-sm font-bold uppercase tracking-wide text-stone-600">Tanggal terbit</th>
                        <th scope="col" class="px-4 py-3 text-left text-sm font-bold uppercase tracking-wide text-stone-600">Diperbarui</th>
                        <th scope="col" class="px-4 py-3 text-left text-sm font-bold uppercase tracking-wide text-stone-600">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-stone-100">
                    <?php foreach ($items as $item): ?>
                        <?php
                        $id = (int) $item['id'];
                        $isPublished = ((string) ($item['status'] ?? '')) === 'published';
                        $categoryColor = is_string($item['category_color'] ?? null) && preg_match('/^#[0-9a-fA-F]{6}$/', $item['category_color']) === 1
                            ? $item['category_color']
                            : '#166534';
                        ?>
                        <tr>
                            <td class="px-4 py-4 align-top">
                                <span class="block text-base font-semibold text-stone-900"><?= e((string) ($item['title'] ?? '')) ?></span>
                                <span class="mt-0.5 block text-sm text-stone-500">/<?= e((string) ($item['slug'] ?? '')) ?></span>
                            </td>
                            <td class="px-4 py-4 align-top">
                                <span
                                    class="inline-block rounded-full px-2.5 py-0.5 text-sm font-semibold"
                                    style="background-color: <?= e($categoryColor) ?>; color: <?= e(warna_teks_kontras($categoryColor)) ?>;"
                                >
                                    <?= e((string) ($item['category_name'] ?? '')) ?>
                                </span>
                            </td>
                            <td class="px-4 py-4 align-top">
                                <span class="inline-block rounded-full px-2.5 py-0.5 text-sm font-bold <?= $isPublished ? 'bg-green-100 text-green-900' : 'bg-stone-200 text-stone-800' ?>">
                                    <?= $isPublished ? 'Terbit' : 'Draf' ?>
                                </span>
                            </td>
                            <td class="px-4 py-4 align-top text-sm text-stone-700">
                                <?= e(format_tanggal(isset($item['published_at']) ? (string) $item['published_at'] : null, 'Belum ditentukan')) ?>
                            </td>
                            <td class="px-4 py-4 align-top text-sm text-stone-700">
                                <?= e(format_tanggal(isset($item['updated_at']) ? (string) $item['updated_at'] : null, 'Data belum tersedia')) ?>
                            </td>
                            <td class="px-4 py-4 align-top">
                                <div class="flex flex-wrap gap-1.5">
                                    <a
                                        href="<?= e(url('/admin/berita/' . $id . '/pratinjau')) ?>"
                                        class="inline-flex min-h-10 items-center rounded-lg border border-stone-300 px-3 py-1.5 text-sm font-semibold text-stone-800 hover:bg-stone-50"
                                    >Pratinjau<span class="sr-only">: <?= e((string) ($item['title'] ?? '')) ?></span></a>
                                    <a
                                        href="<?= e(url('/admin/berita/' . $id . '/ubah')) ?>"
                                        class="inline-flex min-h-10 items-center rounded-lg border border-forest-300 px-3 py-1.5 text-sm font-semibold text-forest-800 hover:bg-forest-50"
                                    >Ubah<span class="sr-only">: <?= e((string) ($item['title'] ?? '')) ?></span></a>
                                    <a
                                        href="<?= e(url('/admin/berita/' . $id . '/hapus')) ?>"
                                        class="inline-flex min-h-10 items-center rounded-lg border border-red-300 px-3 py-1.5 text-sm font-semibold text-red-800 hover:bg-red-50"
                                    >Hapus<span class="sr-only">: <?= e((string) ($item['title'] ?? '')) ?></span></a>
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
        'label' => 'Navigasi halaman berita panel admin',
        'pageUrl' => $pageUrl,
    ]); ?>
<?php endif; ?>
