<?php
$mode = (string) ($mode ?? 'create');
$item = $item ?? null;
$values = $values ?? [];
$errors = $errors ?? [];

$isEdit = $mode === 'edit' && is_array($item);
$itemId = $isEdit ? (int) $item['id'] : 0;
$action = $isEdit ? url('/admin/statistik/' . $itemId) : url('/admin/statistik');

$fieldError = static function (string $field) use ($errors): string {
    return isset($errors[$field]) ? (string) $errors[$field] : '';
};
$inputClass = 'mt-1.5 block w-full rounded-lg border border-stone-300 bg-white px-3.5 py-2.5 text-base text-stone-900 focus:border-forest-600 focus:ring-2 focus:ring-forest-200';
?>
<div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
    <div>
        <p class="eyebrow text-forest-600">Statistik</p>
        <h1 class="mt-1 text-2xl font-bold tracking-tight text-forest-950 sm:text-3xl">
            <?= $isEdit ? 'Ubah Statistik' : 'Tambah Statistik' ?>
        </h1>
        <p class="mt-2 text-base text-stone-600">Draf boleh belum lengkap; statistik hanya dapat diterbitkan bila metadata wajib terisi.</p>
    </div>
    <a href="<?= e(url('/admin/statistik')) ?>" class="btn btn-outline">Kembali ke daftar</a>
</div>

<div class="mt-6 grid gap-4">
    <?php partial('admin.partials.form-errors', ['errors' => $errors]); ?>
</div>

<form method="post" action="<?= e($action) ?>" class="mt-6 grid gap-6 lg:grid-cols-[minmax(0,1fr)_minmax(0,22rem)] lg:items-start">
    <?= csrf_field() ?>

    <div class="grid gap-5 rounded-2xl border border-stone-200 bg-white p-5 shadow-sm sm:p-6">
        <div>
            <label for="statistik-indicator" class="block text-base font-semibold text-stone-800">Indikator</label>
            <input
                id="statistik-indicator"
                name="indicator"
                type="text"
                value="<?= e((string) ($values['indicator'] ?? '')) ?>"
                maxlength="200"
                placeholder="Contoh: Luas hutan rakyat"
                <?= $fieldError('indicator') !== '' ? 'aria-invalid="true" aria-describedby="galat-indicator"' : '' ?>
                class="<?= e($inputClass) ?>"
            >
            <?php if ($fieldError('indicator') !== ''): ?>
                <p id="galat-indicator" class="mt-1.5 text-sm font-semibold text-red-700"><?= e($fieldError('indicator')) ?></p>
            <?php endif; ?>
        </div>

        <div>
            <label for="statistik-region" class="block text-base font-semibold text-stone-800">Wilayah</label>
            <input
                id="statistik-region"
                name="region"
                type="text"
                value="<?= e((string) ($values['region'] ?? '')) ?>"
                maxlength="150"
                placeholder="Contoh: Kabupaten Bojonegoro"
                <?= $fieldError('region') !== '' ? 'aria-invalid="true" aria-describedby="galat-region"' : '' ?>
                class="<?= e($inputClass) ?>"
            >
            <?php if ($fieldError('region') !== ''): ?>
                <p id="galat-region" class="mt-1.5 text-sm font-semibold text-red-700"><?= e($fieldError('region')) ?></p>
            <?php endif; ?>
        </div>

        <div class="grid gap-5 sm:grid-cols-2">
            <div>
                <label for="statistik-value" class="block text-base font-semibold text-stone-800">Nilai numerik (opsional)</label>
                <input
                    id="statistik-value"
                    name="numeric_value"
                    type="text"
                    inputmode="decimal"
                    value="<?= e((string) ($values['numeric_value'] ?? '')) ?>"
                    placeholder="Contoh: 1234.5"
                    aria-describedby="bantuan-nilai<?= $fieldError('numeric_value') !== '' ? ' galat-numeric_value' : '' ?>"
                    <?= $fieldError('numeric_value') !== '' ? 'aria-invalid="true"' : '' ?>
                    class="<?= e($inputClass) ?>"
                >
                <p id="bantuan-nilai" class="mt-1.5 text-sm text-stone-600">
                    Gunakan titik untuk desimal (maksimal 4 angka desimal). Kosongkan bila data belum tersedia; situs publik menampilkan &ldquo;Data belum tersedia&rdquo;.
                </p>
                <?php if ($fieldError('numeric_value') !== ''): ?>
                    <p id="galat-numeric_value" class="mt-1.5 text-sm font-semibold text-red-700"><?= e($fieldError('numeric_value')) ?></p>
                <?php endif; ?>
            </div>

            <div>
                <label for="statistik-unit" class="block text-base font-semibold text-stone-800">Satuan</label>
                <input
                    id="statistik-unit"
                    name="unit"
                    type="text"
                    value="<?= e((string) ($values['unit'] ?? '')) ?>"
                    maxlength="50"
                    placeholder="Contoh: hektare, pohon, unit"
                    <?= $fieldError('unit') !== '' ? 'aria-invalid="true" aria-describedby="galat-unit"' : '' ?>
                    class="<?= e($inputClass) ?>"
                >
                <p class="mt-1.5 text-sm text-stone-600">Wajib diisi bila nilai numerik tersedia.</p>
                <?php if ($fieldError('unit') !== ''): ?>
                    <p id="galat-unit" class="mt-1.5 text-sm font-semibold text-red-700"><?= e($fieldError('unit')) ?></p>
                <?php endif; ?>
            </div>
        </div>

        <div class="grid gap-5 sm:grid-cols-2">
            <div>
                <label for="statistik-period" class="block text-base font-semibold text-stone-800">Periode</label>
                <input
                    id="statistik-period"
                    name="period_label"
                    type="text"
                    value="<?= e((string) ($values['period_label'] ?? '')) ?>"
                    maxlength="50"
                    placeholder="Contoh: 2025 / Semester I 2026"
                    <?= $fieldError('period_label') !== '' ? 'aria-invalid="true" aria-describedby="galat-period_label"' : '' ?>
                    class="<?= e($inputClass) ?>"
                >
                <p class="mt-1.5 text-sm text-stone-600">Wajib diisi saat diterbitkan.</p>
                <?php if ($fieldError('period_label') !== ''): ?>
                    <p id="galat-period_label" class="mt-1.5 text-sm font-semibold text-red-700"><?= e($fieldError('period_label')) ?></p>
                <?php endif; ?>
            </div>

            <div>
                <label for="statistik-updated-date" class="block text-base font-semibold text-stone-800">Tanggal pembaruan</label>
                <input
                    id="statistik-updated-date"
                    name="updated_date"
                    type="date"
                    value="<?= e((string) ($values['updated_date'] ?? '')) ?>"
                    <?= $fieldError('updated_date') !== '' ? 'aria-invalid="true" aria-describedby="galat-updated_date"' : '' ?>
                    class="<?= e($inputClass) ?>"
                >
                <p class="mt-1.5 text-sm text-stone-600">Wajib diisi saat diterbitkan.</p>
                <?php if ($fieldError('updated_date') !== ''): ?>
                    <p id="galat-updated_date" class="mt-1.5 text-sm font-semibold text-red-700"><?= e($fieldError('updated_date')) ?></p>
                <?php endif; ?>
            </div>
        </div>

        <div>
            <label for="statistik-source" class="block text-base font-semibold text-stone-800">Sumber data</label>
            <input
                id="statistik-source"
                name="source_name"
                type="text"
                value="<?= e((string) ($values['source_name'] ?? '')) ?>"
                maxlength="255"
                placeholder="Unit atau dokumen sumber resmi"
                <?= $fieldError('source_name') !== '' ? 'aria-invalid="true" aria-describedby="galat-source_name"' : '' ?>
                class="<?= e($inputClass) ?>"
            >
            <p class="mt-1.5 text-sm text-stone-600">Wajib diisi saat diterbitkan.</p>
            <?php if ($fieldError('source_name') !== ''): ?>
                <p id="galat-source_name" class="mt-1.5 text-sm font-semibold text-red-700"><?= e($fieldError('source_name')) ?></p>
            <?php endif; ?>
        </div>

        <div>
            <label for="statistik-notes" class="block text-base font-semibold text-stone-800">Catatan (opsional)</label>
            <textarea
                id="statistik-notes"
                name="notes"
                rows="4"
                maxlength="5000"
                <?= $fieldError('notes') !== '' ? 'aria-invalid="true" aria-describedby="galat-notes"' : '' ?>
                class="<?= e($inputClass) ?>"
            ><?= e((string) ($values['notes'] ?? '')) ?></textarea>
            <?php if ($fieldError('notes') !== ''): ?>
                <p id="galat-notes" class="mt-1.5 text-sm font-semibold text-red-700"><?= e($fieldError('notes')) ?></p>
            <?php endif; ?>
        </div>
    </div>

    <div class="grid gap-5 rounded-2xl border border-stone-200 bg-white p-5 shadow-sm sm:p-6">
        <div>
            <label for="statistik-status" class="block text-base font-semibold text-stone-800">Status publikasi</label>
            <select
                id="statistik-status"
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

        <div>
            <label for="statistik-sort" class="block text-base font-semibold text-stone-800">Urutan tampil</label>
            <input
                id="statistik-sort"
                name="sort_order"
                type="number"
                step="1"
                value="<?= e((string) ($values['sort_order'] ?? '0')) ?>"
                <?= $fieldError('sort_order') !== '' ? 'aria-invalid="true" aria-describedby="galat-sort_order"' : '' ?>
                class="<?= e($inputClass) ?>"
            >
            <p class="mt-1.5 text-sm text-stone-600">Angka kecil tampil lebih dahulu.</p>
            <?php if ($fieldError('sort_order') !== ''): ?>
                <p id="galat-sort_order" class="mt-1.5 text-sm font-semibold text-red-700"><?= e($fieldError('sort_order')) ?></p>
            <?php endif; ?>
        </div>

        <div class="flex items-start gap-3">
            <input type="hidden" name="display_on_home" value="0">
            <input
                id="statistik-home"
                name="display_on_home"
                type="checkbox"
                value="1"
                <?= !empty($values['display_on_home']) ? 'checked' : '' ?>
                class="mt-1 h-5 w-5 rounded border-stone-400 text-forest-700 focus:ring-forest-600"
            >
            <label for="statistik-home" class="text-base text-stone-800">Tampilkan di beranda situs publik</label>
        </div>

        <button type="submit" class="btn btn-primary w-full">
            <?= $isEdit ? 'Simpan perubahan' : 'Simpan statistik' ?>
        </button>
    </div>
</form>
