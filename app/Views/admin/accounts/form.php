<?php
$mode = (string) ($mode ?? 'create');
$item = $item ?? null;
$values = $values ?? [];
$errors = $errors ?? [];
$roles = $roles ?? (array) ($roleLabels ?? []);

$isEdit = $mode === 'edit' && is_array($item);
$itemId = $isEdit ? (int) $item['id'] : 0;
$action = $isEdit ? url('/admin/akun/' . $itemId) : url('/admin/akun');
$passwordMin = max(8, (int) config('admin.password_min_length', 12));

$fieldError = static function (string $field) use ($errors): string {
    return isset($errors[$field]) ? (string) $errors[$field] : '';
};
$inputClass = 'mt-1.5 block w-full rounded-lg border border-stone-300 bg-white px-3.5 py-2.5 text-base text-stone-900 focus:border-forest-600 focus:ring-2 focus:ring-forest-200';
?>
<div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
    <div>
        <p class="eyebrow text-forest-600">Akun Admin</p>
        <h1 class="mt-1 text-2xl font-bold tracking-tight text-forest-950 sm:text-3xl">
            <?= $isEdit ? 'Ubah Akun Admin' : 'Tambah Akun Admin' ?>
        </h1>
        <?php if ($isEdit): ?>
            <p class="mt-2 text-base text-stone-600">
                Dibuat <?= e(format_tanggal(isset($item['created_at']) ? (string) $item['created_at'] : null)) ?>
                · Login terakhir <?= e(format_tanggal(isset($item['last_login_at']) ? (string) $item['last_login_at'] : null, 'Belum pernah')) ?>
            </p>
        <?php endif; ?>
    </div>
    <a href="<?= e(url('/admin/akun')) ?>" class="btn btn-outline">Kembali ke daftar</a>
</div>

<div class="mt-6 grid max-w-2xl gap-4">
    <?php partial('admin.partials.form-errors', ['errors' => $errors]); ?>
</div>

<form method="post" action="<?= e($action) ?>" class="mt-6 grid max-w-2xl gap-5 rounded-2xl border border-stone-200 bg-white p-5 shadow-sm sm:p-6" autocomplete="off">
    <?= csrf_field() ?>

    <div>
        <label for="akun-name" class="block text-base font-semibold text-stone-800">
            Nama lengkap <span class="text-red-700" aria-hidden="true">*</span>
        </label>
        <input
            id="akun-name"
            name="name"
            type="text"
            value="<?= e((string) ($values['name'] ?? '')) ?>"
            maxlength="150"
            required
            aria-required="true"
            autocomplete="off"
            <?= $fieldError('name') !== '' ? 'aria-invalid="true" aria-describedby="galat-name"' : '' ?>
            class="<?= e($inputClass) ?>"
        >
        <?php if ($fieldError('name') !== ''): ?>
            <p id="galat-name" class="mt-1.5 text-sm font-semibold text-red-700"><?= e($fieldError('name')) ?></p>
        <?php endif; ?>
    </div>

    <div>
        <label for="akun-username" class="block text-base font-semibold text-stone-800">
            Nama pengguna <span class="text-red-700" aria-hidden="true">*</span>
        </label>
        <input
            id="akun-username"
            name="username"
            type="text"
            value="<?= e((string) ($values['username'] ?? '')) ?>"
            maxlength="50"
            required
            aria-required="true"
            autocapitalize="none"
            spellcheck="false"
            autocomplete="off"
            <?= $fieldError('username') !== '' ? 'aria-invalid="true" aria-describedby="galat-username bantuan-username"' : 'aria-describedby="bantuan-username"' ?>
            class="<?= e($inputClass) ?>"
        >
        <p id="bantuan-username" class="mt-1.5 text-sm text-stone-600">
            3&ndash;50 karakter: huruf kecil, angka, titik, garis bawah, atau tanda hubung. Dinormalisasi menjadi huruf kecil dan harus unik.
        </p>
        <?php if ($fieldError('username') !== ''): ?>
            <p id="galat-username" class="mt-1.5 text-sm font-semibold text-red-700"><?= e($fieldError('username')) ?></p>
        <?php endif; ?>
    </div>

    <div>
        <label for="akun-role" class="block text-base font-semibold text-stone-800">Peran</label>
        <select
            id="akun-role"
            name="role"
            <?= $fieldError('role') !== '' ? 'aria-invalid="true" aria-describedby="galat-role"' : '' ?>
            class="<?= e($inputClass) ?>"
        >
            <?php foreach ($roles as $roleKey => $roleLabel): ?>
                <option value="<?= e((string) $roleKey) ?>" <?= (string) ($values['role'] ?? '') === (string) $roleKey ? 'selected' : '' ?>>
                    <?= e((string) $roleLabel) ?>
                </option>
            <?php endforeach; ?>
        </select>
        <p class="mt-1.5 text-sm text-stone-600">Super Admin dapat mengelola akun admin. Minimal harus ada satu Super Admin aktif.</p>
        <?php if ($fieldError('role') !== ''): ?>
            <p id="galat-role" class="mt-1.5 text-sm font-semibold text-red-700"><?= e($fieldError('role')) ?></p>
        <?php endif; ?>
    </div>

    <div class="flex items-start gap-3">
        <input type="hidden" name="is_active" value="0">
        <input
            id="akun-active"
            name="is_active"
            type="checkbox"
            value="1"
            <?= !empty($values['is_active']) ? 'checked' : '' ?>
            class="mt-1 h-5 w-5 rounded border-stone-400 text-forest-700 focus:ring-forest-600"
        >
        <label for="akun-active" class="text-base text-stone-800">Akun aktif (dapat masuk ke panel admin)</label>
    </div>

    <fieldset class="grid gap-5 rounded-xl border border-stone-200 p-4">
        <legend class="px-1 text-base font-bold text-stone-900">
            <?= $isEdit ? 'Ubah kata sandi (opsional)' : 'Kata sandi' ?>
        </legend>

        <div>
            <label for="akun-password" class="block text-base font-semibold text-stone-800">
                Kata sandi <?php if (!$isEdit): ?><span class="text-red-700" aria-hidden="true">*</span><?php endif; ?>
            </label>
            <input
                id="akun-password"
                name="password"
                type="password"
                value=""
                minlength="<?= e((string) $passwordMin) ?>"
                maxlength="200"
                autocomplete="new-password"
                <?= $isEdit ? '' : 'required aria-required="true"' ?>
                <?= $fieldError('password') !== '' ? 'aria-invalid="true" aria-describedby="galat-password bantuan-password"' : 'aria-describedby="bantuan-password"' ?>
                class="<?= e($inputClass) ?>"
            >
            <p id="bantuan-password" class="mt-1.5 text-sm text-stone-600">
                Minimal <?= e((string) $passwordMin) ?> karakter.
                <?= $isEdit ? 'Biarkan kosong bila tidak ingin mengubah kata sandi.' : '' ?>
            </p>
            <?php if ($fieldError('password') !== ''): ?>
                <p id="galat-password" class="mt-1.5 text-sm font-semibold text-red-700"><?= e($fieldError('password')) ?></p>
            <?php endif; ?>
        </div>

        <div>
            <label for="akun-password-confirm" class="block text-base font-semibold text-stone-800">Konfirmasi kata sandi</label>
            <input
                id="akun-password-confirm"
                name="password_confirm"
                type="password"
                value=""
                autocomplete="new-password"
                <?= $fieldError('password_confirm') !== '' ? 'aria-invalid="true" aria-describedby="galat-password_confirm"' : '' ?>
                class="<?= e($inputClass) ?>"
            >
            <?php if ($fieldError('password_confirm') !== ''): ?>
                <p id="galat-password_confirm" class="mt-1.5 text-sm font-semibold text-red-700"><?= e($fieldError('password_confirm')) ?></p>
            <?php endif; ?>
        </div>
    </fieldset>

    <div class="flex flex-wrap gap-3">
        <button type="submit" class="btn btn-primary"><?= $isEdit ? 'Simpan perubahan' : 'Buat akun' ?></button>
        <a href="<?= e(url('/admin/akun')) ?>" class="btn btn-outline">Batal</a>
    </div>
</form>
