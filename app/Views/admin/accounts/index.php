<?php
$accounts = $accounts ?? [];
$currentAdminId = (int) ($currentAdminId ?? 0);
$roleLabels = (array) ($roleLabels ?? []);
?>
<div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
    <div>
        <p class="eyebrow text-forest-600">Pengguna</p>
        <h1 class="mt-1 text-2xl font-bold tracking-tight text-forest-950 sm:text-3xl">Akun Admin</h1>
        <p class="mt-2 text-base text-stone-600">
            Akun tidak dihapus agar jejak pengelolaan tetap terjaga. Nonaktifkan akun untuk mencabut akses masuk.
        </p>
    </div>
    <a href="<?= e(url('/admin/akun/tambah')) ?>" class="btn btn-primary">Tambah akun</a>
</div>

<?php if ($accounts === []): ?>
    <div class="mt-6 rounded-2xl border border-stone-200 bg-white p-6 shadow-sm">
        <p class="text-base font-semibold text-stone-900">Belum ada akun admin</p>
    </div>
<?php else: ?>
    <div class="mt-6 overflow-hidden rounded-2xl border border-stone-200 bg-white shadow-sm">
        <div class="relative overflow-x-auto" role="region" aria-label="Daftar akun admin" tabindex="0">
            <table class="min-w-[860px] w-full divide-y divide-stone-200">
                <caption class="sr-only">Daftar akun admin</caption>
                <thead class="bg-stone-50">
                    <tr>
                        <th scope="col" class="px-4 py-3 text-left text-sm font-bold uppercase tracking-wide text-stone-600">Nama</th>
                        <th scope="col" class="px-4 py-3 text-left text-sm font-bold uppercase tracking-wide text-stone-600">Nama pengguna</th>
                        <th scope="col" class="px-4 py-3 text-left text-sm font-bold uppercase tracking-wide text-stone-600">Peran</th>
                        <th scope="col" class="px-4 py-3 text-left text-sm font-bold uppercase tracking-wide text-stone-600">Status</th>
                        <th scope="col" class="px-4 py-3 text-left text-sm font-bold uppercase tracking-wide text-stone-600">Login terakhir</th>
                        <th scope="col" class="px-4 py-3 text-left text-sm font-bold uppercase tracking-wide text-stone-600">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-stone-100">
                    <?php foreach ($accounts as $account): ?>
                        <?php
                        $id = (int) $account['id'];
                        $isCurrent = $id === $currentAdminId;
                        $active = (int) ($account['is_active'] ?? 1) === 1;
                        $role = (string) ($account['role'] ?? '');
                        ?>
                        <tr>
                            <td class="px-4 py-4 align-top">
                                <span class="block text-base font-semibold text-stone-900">
                                    <?= e((string) ($account['name'] ?? '')) ?>
                                    <?php if ($isCurrent): ?>
                                        <span class="ml-1 align-middle text-sm font-normal text-stone-600">(Anda)</span>
                                    <?php endif; ?>
                                </span>
                            </td>
                            <td class="px-4 py-4 align-top text-base text-stone-700"><?= e((string) ($account['username'] ?? '')) ?></td>
                            <td class="px-4 py-4 align-top text-base text-stone-700"><?= e((string) ($roleLabels[$role] ?? $role)) ?></td>
                            <td class="px-4 py-4 align-top">
                                <span class="inline-block rounded-full px-2.5 py-0.5 text-sm font-bold <?= $active ? 'bg-green-100 text-green-900' : 'bg-stone-200 text-stone-800' ?>">
                                    <?= $active ? 'Aktif' : 'Nonaktif' ?>
                                </span>
                            </td>
                            <td class="px-4 py-4 align-top text-sm text-stone-700">
                                <?= e(format_tanggal(isset($account['last_login_at']) ? (string) $account['last_login_at'] : null, 'Belum pernah')) ?>
                            </td>
                            <td class="px-4 py-4 align-top">
                                <a
                                    href="<?= e(url('/admin/akun/' . $id . '/ubah')) ?>"
                                    class="inline-flex min-h-10 items-center rounded-lg border border-forest-300 px-3 py-1.5 text-sm font-semibold text-forest-800 hover:bg-forest-50"
                                >Ubah<span class="sr-only">: <?= e((string) ($account['name'] ?? '')) ?></span></a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
<?php endif; ?>
