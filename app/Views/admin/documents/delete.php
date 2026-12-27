<?php
$item = $item ?? [];
$id = (int) ($item['id'] ?? 0);
$isPublished = ((string) ($item['status'] ?? '')) === 'published';
?>
<div class="mx-auto max-w-2xl">
    <p class="eyebrow text-red-700">Konfirmasi</p>
    <h1 class="mt-1 text-2xl font-bold tracking-tight text-forest-950 sm:text-3xl">Hapus dokumen</h1>
    <p class="mt-2 text-base text-stone-600">Tindakan ini tidak dapat dibatalkan.</p>

    <div class="mt-6 rounded-2xl border border-stone-200 bg-white p-5 shadow-sm sm:p-6">
        <dl class="grid gap-3 text-base">
            <div>
                <dt class="text-sm font-bold uppercase tracking-wide text-stone-500">Judul</dt>
                <dd class="mt-0.5 font-semibold text-stone-900"><?= e((string) ($item['title'] ?? '')) ?></dd>
            </div>
            <div>
                <dt class="text-sm font-bold uppercase tracking-wide text-stone-500">Jenis</dt>
                <dd class="mt-0.5 text-stone-800"><?= e(nilai_atau_belum($item['type'] ?? null)) ?></dd>
            </div>
            <div>
                <dt class="text-sm font-bold uppercase tracking-wide text-stone-500">Status</dt>
                <dd class="mt-0.5 text-stone-800"><?= $isPublished ? 'Terbit' : 'Draf' ?></dd>
            </div>
            <div>
                <dt class="text-sm font-bold uppercase tracking-wide text-stone-500">Berkas</dt>
                <dd class="mt-0.5 text-stone-800">
                    <?= tersedia($item['original_name'] ?? null) ? e((string) $item['original_name']) : 'Belum ada berkas' ?>
                </dd>
            </div>
        </dl>

        <p class="mt-4 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-base text-red-950">
            Data dokumen beserta berkas PDF-nya akan dihapus permanen bila berkas tidak dipakai dokumen lain.
        </p>

        <form
            method="post"
            action="<?= e(url('/admin/dokumen/' . $id . '/hapus')) ?>"
            class="mt-5 flex flex-wrap gap-3"
        >
            <?= csrf_field() ?>
            <button type="submit" class="inline-flex min-h-11 items-center justify-center rounded-lg bg-red-700 px-5 py-2.5 text-base font-bold text-white hover:bg-red-800 focus-visible:outline-accent-500">
                Ya, hapus dokumen
            </button>
            <a href="<?= e(url('/admin/dokumen/' . $id . '/ubah')) ?>" class="btn btn-outline">Batal</a>
        </form>
    </div>
</div>
