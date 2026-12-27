<?php
$errors = $errors ?? [];
$values = $values ?? ['username' => ''];
$loggedOut = (bool) ($loggedOut ?? false);
$retryMinutes = $retryMinutes ?? null;
$formError = (string) ($errors['_form'] ?? '');
?>
<section class="rounded-2xl border border-stone-200 bg-white p-6 shadow-sm sm:p-8" aria-labelledby="judul-login">
    <h1 id="judul-login" class="text-2xl font-bold tracking-tight text-forest-950">Masuk Panel Admin</h1>
    <p class="mt-2 text-base text-stone-600">
        Gunakan akun pengelola yang telah diberikan oleh Super Admin.
    </p>

    <?php if ($loggedOut): ?>
        <div class="mt-5 rounded-xl border border-green-300 bg-green-50 px-4 py-3 text-base font-medium text-green-950" role="status">
            Anda telah keluar dari panel admin.
        </div>
    <?php endif; ?>

    <?php if ($formError !== ''): ?>
        <div class="mt-5 rounded-xl border border-red-300 bg-red-50 px-4 py-3 text-base font-medium text-red-950" role="alert">
            <?= e($formError) ?>
            <?php if ($retryMinutes !== null): ?>
                <span class="mt-1 block text-sm font-normal">
                    Sisa waktu tunggu sekitar <?= e((string) $retryMinutes) ?> menit.
                </span>
            <?php endif; ?>
        </div>
    <?php endif; ?>

    <form method="post" action="<?= e(url('/admin/login')) ?>" class="mt-6 grid gap-5" novalidate>
        <?= csrf_field() ?>

        <div>
            <label for="login-username" class="block text-base font-semibold text-stone-800">Nama pengguna</label>
            <input
                id="login-username"
                name="username"
                type="text"
                value="<?= e((string) ($values['username'] ?? '')) ?>"
                autocomplete="username"
                autocapitalize="none"
                spellcheck="false"
                required
                class="mt-1.5 block w-full rounded-lg border border-stone-300 bg-white px-3 py-2.5 text-base text-stone-900 shadow-sm focus:border-forest-600 focus:outline-none"
            >
        </div>

        <div>
            <label for="login-password" class="block text-base font-semibold text-stone-800">Kata sandi</label>
            <input
                id="login-password"
                name="password"
                type="password"
                autocomplete="current-password"
                required
                class="mt-1.5 block w-full rounded-lg border border-stone-300 bg-white px-3 py-2.5 text-base text-stone-900 shadow-sm focus:border-forest-600 focus:outline-none"
            >
        </div>

        <button type="submit" class="btn btn-primary w-full">Masuk</button>
    </form>
</section>
