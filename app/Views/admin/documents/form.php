<?php
$mode = (string) ($mode ?? 'create');
$item = $item ?? null;
$values = $values ?? [];
$errors = $errors ?? [];
$fileAvailable = (bool) ($fileAvailable ?? false);

$isEdit = $mode === 'edit' && is_array($item);
$itemId = $isEdit ? (int) $item['id'] : 0;
$action = $isEdit ? url('/admin/dokumen/' . $itemId) : url('/admin/dokumen');
$documentMaxMb = max(1, (int) config('app.uploads.document_max_mb', 10));

$hasStoredFile = tersedia($values['file_path'] ?? null) && !empty($values['original_name']);
$fieldError = static function (string $field) use ($errors): string {
    return isset($errors[$field]) ? (string) $errors[$field] : '';
};
$inputClass = 'mt-1.5 block w-full rounded-lg border border-stone-300 bg-white px-3.5 py-2.5 text-base text-stone-900 focus:border-forest-600 focus:ring-2 focus:ring-forest-200';
?>
<div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
    <div>
        <p class="eyebrow text-forest-600">Dokumen</p>
        <h1 class="mt-1 text-2xl font-bold tracking-tight text-forest-950 sm:text-3xl">
            <?= $isEdit ? 'Ubah Dokumen' : 'Tambah Dokumen' ?>
        </h1>
        <p class="mt-2 text-base text-stone-600">Tanggal terbit dan tanggal unggah dicatat terpisah.</p>
    </div>
    <a href="<?= e(url('/admin/dokumen')) ?>" class="btn btn-outline">Kembali ke daftar</a>
</div>

<div class="mt-6 grid gap-4">
    <?php partial('admin.partials.form-errors', ['errors' => $errors]); ?>
</div>

<form
    method="post"
    action="<?= e($action) ?>"
    enctype="multipart/form-data"
    class="mt-6 grid gap-6 lg:grid-cols-[minmax(0,1fr)_minmax(0,22rem)] lg:items-start"
>
    <?= csrf_field() ?>

    <div class="grid gap-5 rounded-2xl border border-stone-200 bg-white p-5 shadow-sm sm:p-6">
        <div>
            <label for="dokumen-title" class="block text-base font-semibold text-stone-800">
                Judul dokumen <span class="text-red-700" aria-hidden="true">*</span>
            </label>
            <input
                id="dokumen-title"
                name="title"
                type="text"
                value="<?= e((string) ($values['title'] ?? '')) ?>"
                maxlength="200"
                required
                aria-required="true"
                <?= $fieldError('title') !== '' ? 'aria-invalid="true" aria-describedby="galat-title"' : '' ?>
                class="<?= e($inputClass) ?>"
            >
            <?php if ($fieldError('title') !== ''): ?>
                <p id="galat-title" class="mt-1.5 text-sm font-semibold text-red-700"><?= e($fieldError('title')) ?></p>
            <?php endif; ?>
        </div>

        <div class="grid gap-5 sm:grid-cols-2">
            <div>
                <label for="dokumen-type" class="block text-base font-semibold text-stone-800">Jenis dokumen</label>
                <input
                    id="dokumen-type"
                    name="type"
                    type="text"
                    list="daftar-jenis-dokumen"
                    value="<?= e((string) ($values['type'] ?? '')) ?>"
                    maxlength="100"
                    placeholder="Peraturan, Surat Edaran, Laporan, ..."
                    <?= $fieldError('type') !== '' ? 'aria-invalid="true" aria-describedby="galat-type"' : 'aria-describedby="bantuan-type"' ?>
                    class="<?= e($inputClass) ?>"
                >
                <datalist id="daftar-jenis-dokumen">
                    <option value="Peraturan"></option>
                    <option value="Keputusan"></option>
                    <option value="Surat Edaran"></option>
                    <option value="Pengumuman"></option>
                    <option value="Laporan"></option>
                    <option value="Dokumen Perencanaan"></option>
                </datalist>
                <p id="bantuan-type" class="mt-1.5 text-sm text-stone-600">Wajib diisi saat dokumen diterbitkan.</p>
                <?php if ($fieldError('type') !== ''): ?>
                    <p id="galat-type" class="mt-1.5 text-sm font-semibold text-red-700"><?= e($fieldError('type')) ?></p>
                <?php endif; ?>
            </div>

            <div>
                <label for="dokumen-number" class="block text-base font-semibold text-stone-800">Nomor dokumen (opsional)</label>
                <input
                    id="dokumen-number"
                    name="number"
                    type="text"
                    value="<?= e((string) ($values['number'] ?? '')) ?>"
                    maxlength="100"
                    <?= $fieldError('number') !== '' ? 'aria-invalid="true" aria-describedby="galat-number"' : '' ?>
                    class="<?= e($inputClass) ?>"
                >
                <?php if ($fieldError('number') !== ''): ?>
                    <p id="galat-number" class="mt-1.5 text-sm font-semibold text-red-700"><?= e($fieldError('number')) ?></p>
                <?php endif; ?>
            </div>
        </div>

        <div class="grid gap-5 sm:grid-cols-2">
            <div>
                <label for="dokumen-published-at" class="block text-base font-semibold text-stone-800">Tanggal terbit</label>
                <input
                    id="dokumen-published-at"
                    name="published_at"
                    type="date"
                    value="<?= e((string) ($values['published_at'] ?? '')) ?>"
                    <?= $fieldError('published_at') !== '' ? 'aria-invalid="true" aria-describedby="galat-published_at"' : '' ?>
                    class="<?= e($inputClass) ?>"
                >
                <p class="mt-1.5 text-sm text-stone-600">Wajib diisi saat dokumen diterbitkan.</p>
                <?php if ($fieldError('published_at') !== ''): ?>
                    <p id="galat-published_at" class="mt-1.5 text-sm font-semibold text-red-700"><?= e($fieldError('published_at')) ?></p>
                <?php endif; ?>
            </div>

            <div>
                <label for="dokumen-uploaded-at" class="block text-base font-semibold text-stone-800">Tanggal unggah</label>
                <input
                    id="dokumen-uploaded-at"
                    name="uploaded_at"
                    type="datetime-local"
                    value="<?= e((string) ($values['uploaded_at'] ?? '')) ?>"
                    <?= $fieldError('uploaded_at') !== '' ? 'aria-invalid="true" aria-describedby="galat-uploaded_at"' : '' ?>
                    class="<?= e($inputClass) ?>"
                >
                <p class="mt-1.5 text-sm text-stone-600">Wajib diisi saat dokumen diterbitkan.</p>
                <?php if ($fieldError('uploaded_at') !== ''): ?>
                    <p id="galat-uploaded_at" class="mt-1.5 text-sm font-semibold text-red-700"><?= e($fieldError('uploaded_at')) ?></p>
                <?php endif; ?>
            </div>
        </div>

        <div>
            <label for="dokumen-description" class="block text-base font-semibold text-stone-800">Deskripsi (opsional)</label>
            <textarea
                id="dokumen-description"
                name="description"
                rows="5"
                maxlength="5000"
                <?= $fieldError('description') !== '' ? 'aria-invalid="true" aria-describedby="galat-description"' : '' ?>
                class="<?= e($inputClass) ?>"
            ><?= e((string) ($values['description'] ?? '')) ?></textarea>
            <?php if ($fieldError('description') !== ''): ?>
                <p id="galat-description" class="mt-1.5 text-sm font-semibold text-red-700"><?= e($fieldError('description')) ?></p>
            <?php endif; ?>
        </div>
    </div>

    <div class="grid gap-5">
        <div class="grid gap-5 rounded-2xl border border-stone-200 bg-white p-5 shadow-sm sm:p-6">
            <div>
                <label for="dokumen-status" class="block text-base font-semibold text-stone-800">Status publikasi</label>
                <select
                    id="dokumen-status"
                    name="status"
                    <?= $fieldError('status') !== '' ? 'aria-invalid="true" aria-describedby="galat-status"' : '' ?>
                    class="<?= e($inputClass) ?>"
                >
                    <option value="draft" <?= (string) ($values['status'] ?? 'draft') === 'draft' ? 'selected' : '' ?>>Draf</option>
                    <option value="published" <?= (string) ($values['status'] ?? 'draft') === 'published' ? 'selected' : '' ?>>Terbit</option>
                </select>
                <?php if ($fieldError('status') !== ''): ?>
                    <p id="galat-status" class="mt-1.5 text-sm font-semibold text-red-700"><?= e($fieldError('status')) ?></p>
                <?php endif; ?>
            </div>

            <button type="submit" class="btn btn-primary w-full">
                <?= $isEdit ? 'Simpan perubahan' : 'Simpan dokumen' ?>
            </button>
        </div>

        <fieldset class="grid gap-4 rounded-2xl border border-stone-200 bg-white p-5 shadow-sm sm:p-6">
            <legend class="sr-only">Berkas dokumen</legend>
            <div>
                <label for="dokumen-file" class="block text-base font-semibold text-stone-800">Berkas PDF</label>
                <?php if ($hasStoredFile): ?>
                    <div class="mt-2 rounded-xl border border-stone-200 bg-stone-50 px-3 py-2.5 text-sm text-stone-700">
                        <p class="font-semibold text-stone-900"><?= e((string) $values['original_name']) ?></p>
                        <p class="mt-0.5">
                            <?= e(format_ukuran_file($values['file_size'] ?? null)) ?>
                            · <?= $fileAvailable ? 'Berkas tersedia di penyimpanan' : 'Berkas belum tersedia di penyimpanan' ?>
                        </p>
                    </div>
                <?php endif; ?>
                <input
                    id="dokumen-file"
                    name="file"
                    type="file"
                    accept="application/pdf,.pdf"
                    <?= $fieldError('file') !== '' ? 'aria-invalid="true" aria-describedby="galat-file bantuan-file"' : 'aria-describedby="bantuan-file"' ?>
                    class="mt-2 block w-full rounded-lg border border-stone-300 bg-white px-3 py-2 text-base text-stone-900 file:mr-3 file:rounded-md file:border-0 file:bg-forest-100 file:px-3 file:py-1.5 file:text-sm file:font-semibold file:text-forest-900"
                >
                <p id="bantuan-file" class="mt-1.5 text-sm text-stone-600">
                    Hanya PDF yang valid, maksimal <?= e((string) $documentMaxMb) ?> MB.
                    <?= $hasStoredFile ? ' Unggah berkas baru untuk mengganti berkas lama.' : ' Wajib diunggah saat dokumen diterbitkan.' ?>
                </p>
                <?php if ($fieldError('file') !== ''): ?>
                    <p id="galat-file" class="mt-1.5 text-sm font-semibold text-red-700"><?= e($fieldError('file')) ?></p>
                <?php endif; ?>
            </div>

            <?php if ($hasStoredFile): ?>
                <div class="flex items-start gap-3">
                    <input
                        id="dokumen-remove-file"
                        name="remove_file"
                        type="checkbox"
                        value="1"
                        <?= !empty($values['remove_file']) ? 'checked' : '' ?>
                        class="mt-1 h-5 w-5 rounded border-stone-400 text-forest-700 focus:ring-forest-600"
                    >
                    <label for="dokumen-remove-file" class="text-base text-stone-800">
                        Hapus berkas tersimpan (dokumen tersimpan tanpa berkas)
                    </label>
                </div>
            <?php endif; ?>
        </fieldset>
    </div>
</form>
