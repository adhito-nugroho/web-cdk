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
    return url_dengan_query('/admin/dokumen', [
        'q' => $search,
        'status' => $status,
        'page' => $pageNumber > 1 ? $pageNumber : null,
    ]);
};
?>
<div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
    <div>
        <p class="eyebrow text-forest-600">Publikasi</p>
        <h1 class="mt-1 text-2xl font-bold tracking-tight text-forest-950 sm:text-3xl">Dokumen</h1>
        <p class="mt-2 text-base text-stone-600">Kelola dokumen PDF publik beserta metadata dan tanggalnya.</p>
    </div>
    <a href="<?= e(url('/admin/dokumen/tambah')) ?>" class="btn btn-primary">Tambah dokumen</a>
</div>

<form
    method="get"
    action="<?= e(url('/admin/dokumen')) ?>"
    role="search"
    aria-label="Cari dan filter dokumen"
    class="mt-6 rounded-2xl border border-stone-200 bg-white p-5 shadow-sm"
>
    <div class="grid gap-4 md:grid-cols-[minmax(0,1fr)_minmax(0,13rem)_auto] md:items-end">
        <div>
            <label for="admin-dokumen-q" class="block text-sm font-bold text-stone-700">Cari dokumen</label>
            <input
                id="admin-dokumen-q"
                name="q"
                type="search"
                value="<?= e($search) ?>"
                maxlength="<?= e((string) max(1, (int) config('app.publication.search_max_length', 100))) ?>"
                placeholder="Judul atau nomor"
                autocomplete="off"
                class="mt-1.5 block w-full rounded-lg border border-stone-300 bg-white px-3.5 py-2.5 text-base text-stone-900 focus:border-forest-600 focus:ring-2 focus:ring-forest-200"
            >
        </div>
        <div>
            <label for="admin-dokumen-status" class="block text-sm font-bold text-stone-700">Status</label>
            <select
                id="admin-dokumen-status"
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
                <a href="<?= e(url('/admin/dokumen')) ?>" class="btn btn-outline">Reset</a>
            <?php endif; ?>
        </div>
    </div>
</form>

<?php if ($total === 0): ?>
    <div class="mt-6 rounded-2xl border border-stone-200 bg-white p-6 shadow-sm">
        <?php if ($hasFilter): ?>
            <p class="text-base font-semibold text-stone-900">Tidak ada dokumen yang sesuai</p>
            <p class="mt-1 text-base text-stone-600">Coba kata kunci atau filter lain, atau reset filter pencarian.</p>
        <?php else: ?>
            <p class="text-base font-semibold text-stone-900">Belum ada dokumen</p>
            <p class="mt-1 text-base text-stone-600">Tambahkan dokumen pertama melalui tombol &ldquo;Tambah dokumen&rdquo;.</p>
        <?php endif; ?>
    </div>
<?php else: ?>
    <p class="mt-6 text-base text-stone-600" role="status">
        Menampilkan <?= e((string) $start) ?>&ndash;<?= e((string) $end) ?> dari <?= e((string) $total) ?> dokumen.
    </p>

    <div class="mt-3 overflow-hidden rounded-2xl border border-stone-200 bg-white shadow-sm">
        <div class="relative overflow-x-auto" role="region" aria-label="Daftar dokumen panel admin" tabindex="0">
            <table class="min-w-[1120px] w-full divide-y divide-stone-200">
                <caption class="sr-only">Daftar dokumen pada panel admin</caption>
                <thead class="bg-stone-50">
                    <tr>
                        <th scope="col" class="px-4 py-3 text-left text-sm font-bold uppercase tracking-wide text-stone-600">Judul</th>
                        <th scope="col" class="px-4 py-3 text-left text-sm font-bold uppercase tracking-wide text-stone-600">Jenis</th>
                        <th scope="col" class="px-4 py-3 text-left text-sm font-bold uppercase tracking-wide text-stone-600">Status</th>
                        <th scope="col" class="px-4 py-3 text-left text-sm font-bold uppercase tracking-wide text-stone-600">Tanggal terbit</th>
                        <th scope="col" class="px-4 py-3 text-left text-sm font-bold uppercase tracking-wide text-stone-600">Tanggal unggah</th>
                        <th scope="col" class="px-4 py-3 text-left text-sm font-bold uppercase tracking-wide text-stone-600">Ukuran</th>
                        <th scope="col" class="px-4 py-3 text-left text-sm font-bold uppercase tracking-wide text-stone-600">Berkas</th>
                        <th scope="col" class="px-4 py-3 text-left text-sm font-bold uppercase tracking-wide text-stone-600">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-stone-100">
                    <?php foreach ($items as $document): ?>
                        <?php
                        $id = (int) $document['id'];
                        $isPublished = ((string) ($document['status'] ?? '')) === 'published';
                        $hasFile = tersedia($document['file_path'] ?? null);
                        ?>
                        <tr>
                            <td class="px-4 py-4 align-top">
                                <span class="block text-base font-semibold text-stone-900"><?= e((string) ($document['title'] ?? '')) ?></span>
                                <?php if (tersedia($document['number'] ?? null)): ?>
                                    <span class="mt-0.5 block text-sm text-stone-500">Nomor <?= e((string) $document['number']) ?></span>
                                <?php endif; ?>
                            </td>
                            <td class="px-4 py-4 align-top text-base text-stone-700"><?= e(nilai_atau_belum($document['type'] ?? null)) ?></td>
                            <td class="px-4 py-4 align-top">
                                <span class="inline-block rounded-full px-2.5 py-0.5 text-sm font-bold <?= $isPublished ? 'bg-green-100 text-green-900' : 'bg-stone-200 text-stone-800' ?>">
                                    <?= $isPublished ? 'Terbit' : 'Draf' ?>
                                </span>
                            </td>
                            <td class="px-4 py-4 align-top text-sm text-stone-700">
                                <?= e(format_tanggal(isset($document['published_at']) ? (string) $document['published_at'] : null, 'Belum ditentukan')) ?>
                            </td>
                            <td class="px-4 py-4 align-top text-sm text-stone-700">
                                <?= e(format_tanggal(isset($document['uploaded_at']) ? (string) $document['uploaded_at'] : null, 'Belum diunggah')) ?>
                            </td>
                            <td class="px-4 py-4 align-top text-sm text-stone-700"><?= e(format_ukuran_file($document['file_size'] ?? null)) ?></td>
                            <td class="px-4 py-4 align-top text-sm font-semibold <?= $hasFile ? 'text-forest-800' : 'text-stone-500' ?>">
                                <?= $hasFile ? 'PDF tersimpan' : 'Belum ada' ?>
                            </td>
                            <td class="px-4 py-4 align-top">
                                <div class="flex flex-wrap gap-1.5">
                                    <a
                                        href="<?= e(url('/admin/dokumen/' . $id . '/ubah')) ?>"
                                        class="inline-flex min-h-10 items-center rounded-lg border border-forest-300 px-3 py-1.5 text-sm font-semibold text-forest-800 hover:bg-forest-50"
                                    >Ubah<span class="sr-only">: <?= e((string) ($document['title'] ?? '')) ?></span></a>
                                    <a
                                        href="<?= e(url('/admin/dokumen/' . $id . '/hapus')) ?>"
                                        class="inline-flex min-h-10 items-center rounded-lg border border-red-300 px-3 py-1.5 text-sm font-semibold text-red-800 hover:bg-red-50"
                                    >Hapus<span class="sr-only">: <?= e((string) ($document['title'] ?? '')) ?></span></a>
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
        'label' => 'Navigasi halaman dokumen panel admin',
        'pageUrl' => $pageUrl,
    ]); ?>
<?php endif; ?>
