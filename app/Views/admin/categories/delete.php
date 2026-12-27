<?php
$item = $item ?? [];
$id = (int) ($item['id'] ?? 0);
$newsCount = (int) ($newsCount ?? 0);
$transferTargets = $transferTargets ?? [];
?>
<div class="mx-auto max-w-2xl">
    <p class="eyebrow text-red-700">Konfirmasi</p>
    <h1 class="mt-1 text-2xl font-bold tracking-tight text-forest-950 sm:text-3xl">Hapus kategori</h1>
    <p class="mt-2 text-base text-stone-600">Tindakan ini tidak dapat dibatalkan.</p>

    <div class="mt-6 rounded-2xl border border-stone-200 bg-white p-5 shadow-sm sm:p-6">
        <dl class="grid gap-3 text-base">
            <div>
                <dt class="text-sm font-bold uppercase tracking-wide text-stone-500">Nama kategori</dt>
                <dd class="mt-0.5 font-semibold text-stone-900"><?= e((string) ($item['name'] ?? '')) ?></dd>
            </div>
            <div>
                <dt class="text-sm font-bold uppercase tracking-wide text-stone-500">Jumlah berita</dt>
                <dd class="mt-0.5 text-stone-800"><?= e((string) $newsCount) ?> berita</dd>
            </div>
        </dl>

        <?php if ($newsCount > 0 && $transferTargets === []): ?>
            <p class="mt-4 rounded-xl border border-amber-300 bg-amber-50 px-4 py-3 text-base text-amber-950" role="alert">
                Kategori masih digunakan oleh <?= e((string) $newsCount) ?> berita dan belum ada kategori lain untuk memindahkan berita.
                Tambahkan kategori baru terlebih dahulu, pindahkan berita, lalu hapus kategori ini.
            </p>
            <p class="mt-5">
                <a href="<?= e(url('/admin/kategori')) ?>" class="btn btn-outline">Kembali ke daftar</a>
            </p>
        <?php else: ?>
            <?php if ($newsCount > 0): ?>
                <p class="mt-4 rounded-xl border border-amber-300 bg-amber-50 px-4 py-3 text-base text-amber-950">
                    Kategori masih digunakan oleh <?= e((string) $newsCount) ?> berita. Pilih kategori tujuan untuk memindahkan berita tersebut.
                    Riwayat berita tidak dihapus.
                </p>
            <?php endif; ?>

            <form
                method="post"
                action="<?= e(url('/admin/kategori/' . $id . '/hapus')) ?>"
                class="mt-5 grid gap-4"
            >
                <?= csrf_field() ?>
                <?php if ($newsCount > 0): ?>
                    <div>
                        <label for="kategori-transfer" class="block text-base font-semibold text-stone-800">
                            Pindahkan berita ke kategori <span class="text-red-700" aria-hidden="true">*</span>
                        </label>
                        <select
                            id="kategori-transfer"
                            name="transfer_to"
                            required
                            aria-required="true"
                            class="mt-1.5 block w-full rounded-lg border border-stone-300 bg-white px-3.5 py-2.5 text-base text-stone-900 focus:border-forest-600 focus:ring-2 focus:ring-forest-200"
                        >
                            <option value="">— Pilih kategori tujuan —</option>
                            <?php foreach ($transferTargets as $target): ?>
                                <option value="<?= e((string) (int) $target['id']) ?>">
                                    <?= e((string) $target['name']) ?><?= (int) ($target['is_active'] ?? 1) !== 1 ? ' (nonaktif)' : '' ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                <?php endif; ?>

                <div class="flex flex-wrap gap-3">
                    <button type="submit" class="inline-flex min-h-11 items-center justify-center rounded-lg bg-red-700 px-5 py-2.5 text-base font-bold text-white hover:bg-red-800 focus-visible:outline-accent-500">
                        <?= $newsCount > 0 ? 'Pindahkan berita dan hapus kategori' : 'Ya, hapus kategori' ?>
                    </button>
                    <a href="<?= e(url('/admin/kategori')) ?>" class="btn btn-outline">Batal</a>
                </div>
            </form>
        <?php endif; ?>
    </div>
</div>
