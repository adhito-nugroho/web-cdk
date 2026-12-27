<?php
$status = (int) ($status ?? 400);
$title = (string) ($title ?? 'Permintaan tidak dapat diproses');
$message = (string) ($message ?? '');
$admin = $admin ?? null;
?>
<section class="rounded-2xl border border-stone-200 bg-white p-6 shadow-sm sm:p-8" aria-labelledby="judul-status">
    <p class="text-sm font-bold uppercase tracking-wide text-red-700">Kesalahan <?= e((string) $status) ?></p>
    <h1 id="judul-status" class="mt-1 text-2xl font-bold tracking-tight text-forest-950"><?= e($title) ?></h1>
    <p class="mt-3 text-base text-stone-700"><?= e($message) ?></p>
    <p class="mt-6">
        <?php if ($admin !== null): ?>
            <a href="<?= e(url('/admin')) ?>" class="btn btn-primary">Kembali ke dashboard</a>
        <?php else: ?>
            <a href="<?= e(url('/admin/login')) ?>" class="btn btn-primary">Kembali ke halaman masuk</a>
        <?php endif; ?>
    </p>
</section>
