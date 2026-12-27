<?php
$mode = (string) ($mode ?? 'create');
$item = $item ?? null;
$values = $values ?? [];
$errors = $errors ?? [];
$categories = $categories ?? [];

$isEdit = $mode === 'edit' && is_array($item);
$itemId = $isEdit ? (int) $item['id'] : 0;
$action = $isEdit ? url('/admin/berita/' . $itemId) : url('/admin/berita');
$currentImagePath = $values['image_path'] ?? null;
$currentImageUrl = tersedia($currentImagePath) ? media_url((string) $currentImagePath) : null;
$isDecorative = !empty($values['image_decorative']);
$imageMaxMb = max(1, (int) config('app.uploads.image_max_mb', 5));

$fieldError = static function (string $field) use ($errors): string {
    return isset($errors[$field]) ? (string) $errors[$field] : '';
};
$describedBy = static function (string $field, array $extra = []) use ($errors): string {
    $ids = $extra;
    if (isset($errors[$field])) {
        $ids[] = 'galat-' . $field;
    }
    return $ids === [] ? '' : ' aria-describedby="' . e(implode(' ', $ids)) . '"';
};
$inputClass = 'mt-1.5 block w-full rounded-lg border border-stone-300 bg-white px-3.5 py-2.5 text-base text-stone-900 focus:border-forest-600 focus:ring-2 focus:ring-forest-200';
?>
<div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
    <div>
        <p class="eyebrow text-forest-600">Berita</p>
        <h1 class="mt-1 text-2xl font-bold tracking-tight text-forest-950 sm:text-3xl">
            <?= $isEdit ? 'Ubah Berita' : 'Tambah Berita' ?>
        </h1>
        <?php if ($isEdit): ?>
            <p class="mt-2 text-base text-stone-600">
                Slug: <span class="font-semibold text-stone-800">/<?= e((string) ($item['slug'] ?? '')) ?></span>
            </p>
        <?php else: ?>
            <p class="mt-2 text-base text-stone-600">Slug dibuat otomatis dan unik dari judul saat berita pertama kali disimpan.</p>
        <?php endif; ?>
    </div>
    <?php if ($isEdit): ?>
        <div class="flex flex-wrap gap-2">
            <a href="<?= e(url('/admin/berita/' . $itemId . '/pratinjau')) ?>" class="btn btn-outline">Pratinjau</a>
            <a href="<?= e(url('/admin/berita')) ?>" class="btn btn-outline">Kembali ke daftar</a>
        </div>
    <?php else: ?>
        <a href="<?= e(url('/admin/berita')) ?>" class="btn btn-outline">Kembali ke daftar</a>
    <?php endif; ?>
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
            <label for="berita-title" class="block text-base font-semibold text-stone-800">
                Judul <span class="text-red-700" aria-hidden="true">*</span>
            </label>
            <input
                id="berita-title"
                name="title"
                type="text"
                value="<?= e((string) ($values['title'] ?? '')) ?>"
                maxlength="80"
                required
                aria-required="true"
                <?= $describedBy('title') ?>
                <?= $fieldError('title') !== '' ? 'aria-invalid="true"' : '' ?>
                class="<?= e($inputClass) ?>"
            >
            <p class="mt-1.5 text-sm text-stone-600">Maksimal 80 karakter.</p>
            <?php if ($fieldError('title') !== ''): ?>
                <p id="galat-title" class="mt-1.5 text-sm font-semibold text-red-700"><?= e($fieldError('title')) ?></p>
            <?php endif; ?>
        </div>

        <div>
            <label for="berita-category" class="block text-base font-semibold text-stone-800">
                Kategori <span class="text-red-700" aria-hidden="true">*</span>
            </label>
            <select
                id="berita-category"
                name="category_id"
                required
                aria-required="true"
                <?= $describedBy('category_id') ?>
                <?= $fieldError('category_id') !== '' ? 'aria-invalid="true"' : '' ?>
                class="<?= e($inputClass) ?>"
            >
                <option value="">— Pilih kategori —</option>
                <?php foreach ($categories as $category): ?>
                    <?php
                    $categoryId = (string) (int) $category['id'];
                    $selected = (string) ($values['category_id'] ?? '') === $categoryId;
                    $inactive = (int) ($category['is_active'] ?? 1) !== 1;
                    ?>
                    <option value="<?= e($categoryId) ?>" <?= $selected ? 'selected' : '' ?>>
                        <?= e((string) $category['name']) ?><?= $inactive ? ' (nonaktif)' : '' ?>
                    </option>
                <?php endforeach; ?>
            </select>
            <?php if ($fieldError('category_id') !== ''): ?>
                <p id="galat-category_id" class="mt-1.5 text-sm font-semibold text-red-700"><?= e($fieldError('category_id')) ?></p>
            <?php endif; ?>
        </div>

        <div>
            <label for="berita-excerpt" class="block text-base font-semibold text-stone-800">Ringkasan</label>
            <textarea
                id="berita-excerpt"
                name="excerpt"
                rows="4"
                maxlength="5000"
                <?= $describedBy('excerpt') ?>
                class="<?= e($inputClass) ?>"
            ><?= e((string) ($values['excerpt'] ?? '')) ?></textarea>
            <p class="mt-1.5 text-sm text-stone-600">Wajib diisi saat berita diterbitkan. Tampil pada kartu dan daftar berita.</p>
            <?php if ($fieldError('excerpt') !== ''): ?>
                <p id="galat-excerpt" class="mt-1.5 text-sm font-semibold text-red-700"><?= e($fieldError('excerpt')) ?></p>
            <?php endif; ?>
        </div>

        <div>
            <label for="berita-content" class="block text-base font-semibold text-stone-800">Isi berita</label>
            <textarea
                id="berita-content"
                name="content"
                rows="16"
                <?= $describedBy('content', ['bantuan-konten']) ?>
                class="<?= e($inputClass) ?>"
            ><?= e((string) ($values['content'] ?? '')) ?></textarea>
            <p id="bantuan-konten" class="mt-1.5 text-sm text-stone-600">
                Teks biasa. Pisahkan paragraf dengan satu baris kosong. Wajib diisi saat berita diterbitkan.
            </p>
            <?php if ($fieldError('content') !== ''): ?>
                <p id="galat-content" class="mt-1.5 text-sm font-semibold text-red-700"><?= e($fieldError('content')) ?></p>
            <?php endif; ?>
        </div>

        <fieldset class="rounded-xl border border-stone-200 p-4">
            <legend class="px-1 text-base font-bold text-stone-900">Sumber berita</legend>
            <div class="mt-2 grid gap-4">
                <div class="flex items-start gap-3">
                    <input
                        id="berita-external"
                        name="is_external"
                        type="checkbox"
                        value="1"
                        <?= !empty($values['is_external']) ? 'checked' : '' ?>
                        class="mt-1 h-5 w-5 rounded border-stone-400 text-forest-700 focus:ring-forest-600"
                    >
                    <label for="berita-external" class="text-base text-stone-800">
                        Berita ini berasal dari luar wilayah kerja CDK Kabupaten Bojonegoro
                    </label>
                </div>

                <div>
                    <label for="berita-source-name" class="block text-base font-semibold text-stone-800">Nama sumber</label>
                    <input
                        id="berita-source-name"
                        name="source_name"
                        type="text"
                        value="<?= e((string) ($values['source_name'] ?? '')) ?>"
                        maxlength="255"
                        <?= $describedBy('source_name') ?>
                        class="<?= e($inputClass) ?>"
                    >
                    <p class="mt-1.5 text-sm text-stone-600">Wajib diisi saat berita luar wilayah diterbitkan.</p>
                    <?php if ($fieldError('source_name') !== ''): ?>
                        <p id="galat-source_name" class="mt-1.5 text-sm font-semibold text-red-700"><?= e($fieldError('source_name')) ?></p>
                    <?php endif; ?>
                </div>

                <div>
                    <label for="berita-source-url" class="block text-base font-semibold text-stone-800">Tautan sumber (opsional)</label>
                    <input
                        id="berita-source-url"
                        name="source_url"
                        type="url"
                        value="<?= e((string) ($values['source_url'] ?? '')) ?>"
                        maxlength="500"
                        placeholder="https://"
                        <?= $describedBy('source_url') ?>
                        class="<?= e($inputClass) ?>"
                    >
                    <?php if ($fieldError('source_url') !== ''): ?>
                        <p id="galat-source_url" class="mt-1.5 text-sm font-semibold text-red-700"><?= e($fieldError('source_url')) ?></p>
                    <?php endif; ?>
                </div>
            </div>
        </fieldset>
    </div>

    <div class="grid gap-5">
        <div class="grid gap-5 rounded-2xl border border-stone-200 bg-white p-5 shadow-sm sm:p-6">
            <div>
                <label for="berita-status" class="block text-base font-semibold text-stone-800">Status publikasi</label>
                <select
                    id="berita-status"
                    name="status"
                    <?= $describedBy('status') ?>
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
                <label for="berita-published-at" class="block text-base font-semibold text-stone-800">Tanggal terbit</label>
                <input
                    id="berita-published-at"
                    name="published_at"
                    type="datetime-local"
                    value="<?= e((string) ($values['published_at'] ?? '')) ?>"
                    <?= $describedBy('published_at') ?>
                    class="<?= e($inputClass) ?>"
                >
                <p class="mt-1.5 text-sm text-stone-600">Wajib diisi saat berstatus terbit. Berita mendatang baru tampil setelah waktunya tiba.</p>
                <?php if ($fieldError('published_at') !== ''): ?>
                    <p id="galat-published_at" class="mt-1.5 text-sm font-semibold text-red-700"><?= e($fieldError('published_at')) ?></p>
                <?php endif; ?>
            </div>

            <button type="submit" class="btn btn-primary w-full">
                <?= $isEdit ? 'Simpan perubahan' : 'Simpan berita' ?>
            </button>
        </div>

        <fieldset class="grid gap-4 rounded-2xl border border-stone-200 bg-white p-5 shadow-sm sm:p-6">
            <legend class="sr-only">Gambar berita</legend>
            <div>
                <label for="berita-image" class="block text-base font-semibold text-stone-800">Gambar berita</label>
                <?php if ($currentImageUrl !== null): ?>
                    <figure class="mt-2 overflow-hidden rounded-xl border border-stone-200 bg-stone-100">
                        <img
                            src="<?= e($currentImageUrl) ?>"
                            alt="<?= e($isDecorative ? '' : (string) ($values['image_alt'] ?? '')) ?>"
                            class="aspect-video w-full object-cover"
                            width="640"
                            height="360"
                        >
                        <figcaption class="border-t border-stone-200 bg-white px-3 py-2 text-sm text-stone-600">
                            Gambar saat ini
                        </figcaption>
                    </figure>
                <?php endif; ?>
                <input
                    id="berita-image"
                    name="image"
                    type="file"
                    accept="image/jpeg,image/png,image/webp"
                    <?= $describedBy('image', ['bantuan-gambar']) ?>
                    class="mt-2 block w-full rounded-lg border border-stone-300 bg-white px-3 py-2 text-base text-stone-900 file:mr-3 file:rounded-md file:border-0 file:bg-forest-100 file:px-3 file:py-1.5 file:text-sm file:font-semibold file:text-forest-900"
                >
                <p id="bantuan-gambar" class="mt-1.5 text-sm text-stone-600">
                    JPEG, PNG, atau WebP yang valid, maksimal <?= e((string) $imageMaxMb) ?> MB. SVG ditolak.
                    <?= $currentImageUrl !== null ? ' Unggah berkas baru untuk mengganti gambar.' : '' ?>
                </p>
                <?php if ($fieldError('image') !== ''): ?>
                    <p id="galat-image" class="mt-1.5 text-sm font-semibold text-red-700"><?= e($fieldError('image')) ?></p>
                <?php endif; ?>
            </div>

            <?php if ($currentImageUrl !== null): ?>
                <div class="flex items-start gap-3">
                    <input
                        id="berita-remove-image"
                        name="remove_image"
                        type="checkbox"
                        value="1"
                        <?= !empty($values['remove_image']) ? 'checked' : '' ?>
                        class="mt-1 h-5 w-5 rounded border-stone-400 text-forest-700 focus:ring-forest-600"
                    >
                    <label for="berita-remove-image" class="text-base text-stone-800">Hapus gambar saat ini</label>
                </div>
            <?php endif; ?>

            <div>
                <label for="berita-image-alt" class="block text-base font-semibold text-stone-800">Teks alternatif gambar</label>
                <input
                    id="berita-image-alt"
                    name="image_alt"
                    type="text"
                    value="<?= e((string) ($values['image_alt'] ?? '')) ?>"
                    maxlength="255"
                    <?= $describedBy('image_alt', ['bantuan-alt']) ?>
                    class="<?= e($inputClass) ?>"
                >
                <p id="bantuan-alt" class="mt-1.5 text-sm text-stone-600">
                    Wajib diisi saat berita bergambar diterbitkan, kecuali gambar ditandai dekoratif.
                </p>
                <?php if ($fieldError('image_alt') !== ''): ?>
                    <p id="galat-image_alt" class="mt-1.5 text-sm font-semibold text-red-700"><?= e($fieldError('image_alt')) ?></p>
                <?php endif; ?>
            </div>

            <div class="flex items-start gap-3">
                <input
                    id="berita-image-decorative"
                    name="image_decorative"
                    type="checkbox"
                    value="1"
                    <?= $isDecorative ? 'checked' : '' ?>
                    class="mt-1 h-5 w-5 rounded border-stone-400 text-forest-700 focus:ring-forest-600"
                >
                <label for="berita-image-decorative" class="text-base text-stone-800">
                    Gambar dekoratif (tidak menyampaikan informasi; alt akan dikosongkan)
                </label>
            </div>
        </fieldset>
    </div>
</form>
