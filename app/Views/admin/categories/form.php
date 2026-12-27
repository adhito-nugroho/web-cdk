<?php
$mode = (string) ($mode ?? 'create');
$item = $item ?? null;
$values = $values ?? [];
$errors = $errors ?? [];
$colorOptions = $colorOptions ?? [];

$isEdit = $mode === 'edit' && is_array($item);
$itemId = $isEdit ? (int) $item['id'] : 0;
$action = $isEdit ? url('/admin/kategori/' . $itemId) : url('/admin/kategori');
$inputClass = 'mt-1.5 block w-full rounded-lg border border-stone-300 bg-white px-3.5 py-2.5 text-base text-stone-900 focus:border-forest-600 focus:ring-2 focus:ring-forest-200';
$fieldError = static function (string $field) use ($errors): string {
    return isset($errors[$field]) ? (string) $errors[$field] : '';
};
?>
<div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
    <div>
        <p class="eyebrow text-forest-600">Kategori</p>
        <h1 class="mt-1 text-2xl font-bold tracking-tight text-forest-950 sm:text-3xl">
            <?= $isEdit ? 'Ubah Kategori' : 'Tambah Kategori' ?>
        </h1>
        <?php if ($isEdit): ?>
            <p class="mt-2 text-base text-stone-600">Slug: <span class="font-semibold text-stone-800">/<?= e((string) ($item['slug'] ?? '')) ?></span></p>
        <?php endif; ?>
    </div>
    <a href="<?= e(url('/admin/kategori')) ?>" class="btn btn-outline">Kembali ke daftar</a>
</div>

<div class="mt-6 grid max-w-2xl gap-4">
    <?php partial('admin.partials.form-errors', ['errors' => $errors]); ?>
</div>

<form method="post" action="<?= e($action) ?>" class="mt-6 grid max-w-2xl gap-5 rounded-2xl border border-stone-200 bg-white p-5 shadow-sm sm:p-6">
    <?= csrf_field() ?>

    <div>
        <label for="kategori-name" class="block text-base font-semibold text-stone-800">
            Nama kategori <span class="text-red-700" aria-hidden="true">*</span>
        </label>
        <input
            id="kategori-name"
            name="name"
            type="text"
            value="<?= e((string) ($values['name'] ?? '')) ?>"
            maxlength="100"
            required
            aria-required="true"
            <?= $fieldError('name') !== '' ? 'aria-invalid="true" aria-describedby="galat-name"' : '' ?>
            class="<?= e($inputClass) ?>"
        >
        <p class="mt-1.5 text-sm text-stone-600">Nama harus unik. Slug dibuat otomatis saat kategori dibuat.</p>
        <?php if ($fieldError('name') !== ''): ?>
            <p id="galat-name" class="mt-1.5 text-sm font-semibold text-red-700"><?= e($fieldError('name')) ?></p>
        <?php endif; ?>
    </div>

    <div>
        <label for="kategori-color" class="block text-base font-semibold text-stone-800">Warna label</label>
        <select
            id="kategori-color"
            name="color"
            <?= $fieldError('color') !== '' ? 'aria-invalid="true" aria-describedby="galat-color"' : '' ?>
            class="<?= e($inputClass) ?>"
        >
            <?php foreach ($colorOptions as $hex => $label): ?>
                <option value="<?= e((string) $hex) ?>" <?= (string) ($values['color'] ?? '') === (string) $hex ? 'selected' : '' ?>>
                    <?= e((string) $label) ?> (<?= e((string) $hex) ?>)
                </option>
            <?php endforeach; ?>
        </select>
        <p class="mt-1.5 text-sm text-stone-600">Warna dipilih dari daftar yang telah diuji kontras teksnya.</p>
        <?php if ($fieldError('color') !== ''): ?>
            <p id="galat-color" class="mt-1.5 text-sm font-semibold text-red-700"><?= e($fieldError('color')) ?></p>
        <?php endif; ?>
    </div>

    <div>
        <label for="kategori-sort" class="block text-base font-semibold text-stone-800">Urutan tampil</label>
        <input
            id="kategori-sort"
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
        <input type="hidden" name="is_active" value="0">
        <input
            id="kategori-active"
            name="is_active"
            type="checkbox"
            value="1"
            <?= !empty($values['is_active']) ? 'checked' : '' ?>
            class="mt-1 h-5 w-5 rounded border-stone-400 text-forest-700 focus:ring-forest-600"
        >
        <label for="kategori-active" class="text-base text-stone-800">
            Kategori aktif (tampil sebagai pilihan filter di situs publik)
        </label>
    </div>

    <div class="flex flex-wrap gap-3">
        <button type="submit" class="btn btn-primary"><?= $isEdit ? 'Simpan perubahan' : 'Simpan kategori' ?></button>
        <a href="<?= e(url('/admin/kategori')) ?>" class="btn btn-outline">Batal</a>
    </div>
</form>
