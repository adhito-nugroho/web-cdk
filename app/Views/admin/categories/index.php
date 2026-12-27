<?php
$categories = $categories ?? [];
?>
<div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
    <div>
        <p class="eyebrow text-forest-600">Berita</p>
        <h1 class="mt-1 text-2xl font-bold tracking-tight text-forest-950 sm:text-3xl">Kategori Berita</h1>
        <p class="mt-2 text-base text-stone-600">Atur nama, warna, status aktif, dan urutan tampil kategori.</p>
    </div>
    <a href="<?= e(url('/admin/kategori/tambah')) ?>" class="btn btn-primary">Tambah kategori</a>
</div>

<?php if ($categories === []): ?>
    <div class="mt-6 rounded-2xl border border-stone-200 bg-white p-6 shadow-sm">
        <p class="text-base font-semibold text-stone-900">Belum ada kategori</p>
        <p class="mt-1 text-base text-stone-600">Tambahkan kategori pertama sebelum membuat berita.</p>
    </div>
<?php else: ?>
    <div class="mt-6 overflow-hidden rounded-2xl border border-stone-200 bg-white shadow-sm">
        <div class="relative overflow-x-auto" role="region" aria-label="Daftar kategori berita" tabindex="0">
            <table class="min-w-[780px] w-full divide-y divide-stone-200">
                <caption class="sr-only">Daftar kategori berita</caption>
                <thead class="bg-stone-50">
                    <tr>
                        <th scope="col" class="px-4 py-3 text-left text-sm font-bold uppercase tracking-wide text-stone-600">Urutan</th>
                        <th scope="col" class="px-4 py-3 text-left text-sm font-bold uppercase tracking-wide text-stone-600">Nama</th>
                        <th scope="col" class="px-4 py-3 text-left text-sm font-bold uppercase tracking-wide text-stone-600">Warna</th>
                        <th scope="col" class="px-4 py-3 text-left text-sm font-bold uppercase tracking-wide text-stone-600">Jumlah berita</th>
                        <th scope="col" class="px-4 py-3 text-left text-sm font-bold uppercase tracking-wide text-stone-600">Status</th>
                        <th scope="col" class="px-4 py-3 text-left text-sm font-bold uppercase tracking-wide text-stone-600">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-stone-100">
                    <?php foreach ($categories as $category): ?>
                        <?php
                        $id = (int) $category['id'];
                        $color = is_string($category['color'] ?? null) && preg_match('/^#[0-9a-fA-F]{6}$/', $category['color']) === 1
                            ? $category['color']
                            : '#166534';
                        $active = (int) ($category['is_active'] ?? 1) === 1;
                        ?>
                        <tr>
                            <td class="px-4 py-4 align-top text-base text-stone-700"><?= e((string) (int) ($category['sort_order'] ?? 0)) ?></td>
                            <td class="px-4 py-4 align-top">
                                <span class="block text-base font-semibold text-stone-900"><?= e((string) ($category['name'] ?? '')) ?></span>
                                <span class="mt-0.5 block text-sm text-stone-500">/<?= e((string) ($category['slug'] ?? '')) ?></span>
                            </td>
                            <td class="px-4 py-4 align-top">
                                <span class="inline-flex items-center gap-2 text-base text-stone-800">
                                    <span
                                        class="inline-block h-5 w-5 shrink-0 rounded-full border border-stone-300"
                                        style="background-color: <?= e($color) ?>;"
                                        aria-hidden="true"
                                    ></span>
                                    <span><?= e($color) ?></span>
                                </span>
                            </td>
                            <td class="px-4 py-4 align-top text-base text-stone-700"><?= e((string) (int) ($category['news_count'] ?? 0)) ?></td>
                            <td class="px-4 py-4 align-top">
                                <span class="inline-block rounded-full px-2.5 py-0.5 text-sm font-bold <?= $active ? 'bg-green-100 text-green-900' : 'bg-stone-200 text-stone-800' ?>">
                                    <?= $active ? 'Aktif' : 'Nonaktif' ?>
                                </span>
                            </td>
                            <td class="px-4 py-4 align-top">
                                <div class="flex flex-wrap gap-1.5">
                                    <a
                                        href="<?= e(url('/admin/kategori/' . $id . '/ubah')) ?>"
                                        class="inline-flex min-h-10 items-center rounded-lg border border-forest-300 px-3 py-1.5 text-sm font-semibold text-forest-800 hover:bg-forest-50"
                                    >Ubah<span class="sr-only">: <?= e((string) ($category['name'] ?? '')) ?></span></a>
                                    <a
                                        href="<?= e(url('/admin/kategori/' . $id . '/hapus')) ?>"
                                        class="inline-flex min-h-10 items-center rounded-lg border border-red-300 px-3 py-1.5 text-sm font-semibold text-red-800 hover:bg-red-50"
                                    >Hapus<span class="sr-only">: <?= e((string) ($category['name'] ?? '')) ?></span></a>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
<?php endif; ?>
