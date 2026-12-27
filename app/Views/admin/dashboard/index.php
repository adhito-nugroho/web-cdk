<?php
$summary = $summary ?? [];
$news = (array) ($summary['news'] ?? []);
$documents = (array) ($summary['documents'] ?? []);
$statistics = (array) ($summary['statistics'] ?? []);
$messages = (array) ($summary['messages'] ?? []);

$cards = [
    [
        'label' => 'Berita',
        'total' => (int) ($news['total'] ?? 0),
        'detail' => (int) ($news['published'] ?? 0) . ' terbit · ' . (int) ($news['draft'] ?? 0) . ' draf',
        'href' => url('/admin/berita'),
        'action' => 'Kelola berita',
    ],
    [
        'label' => 'Dokumen',
        'total' => (int) ($documents['total'] ?? 0),
        'detail' => (int) ($documents['published'] ?? 0) . ' terbit · ' . (int) ($documents['draft'] ?? 0) . ' draf',
        'href' => url('/admin/dokumen'),
        'action' => 'Kelola dokumen',
    ],
    [
        'label' => 'Statistik',
        'total' => (int) ($statistics['total'] ?? 0),
        'detail' => (int) ($statistics['published'] ?? 0) . ' terbit · ' . (int) ($statistics['draft'] ?? 0) . ' draf',
        'href' => url('/admin/statistik'),
        'action' => 'Kelola statistik',
    ],
    [
        'label' => 'Pesan kontak belum dibaca',
        'total' => (int) ($messages['unread'] ?? 0),
        'detail' => 'Pesan masuk dari formulir kontak publik',
        'href' => null,
        'action' => null,
    ],
];
?>
<div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
    <div>
        <p class="eyebrow text-forest-600">Ringkasan</p>
        <h1 class="mt-1 text-2xl font-bold tracking-tight text-forest-950 sm:text-3xl">Dashboard</h1>
        <p class="mt-2 text-base text-stone-600">
            Selamat datang, <strong class="font-semibold text-stone-800"><?= e((string) ($admin['name'] ?? '')) ?></strong>.
            Ringkasan konten di bawah dihitung langsung dari basis data.
        </p>
    </div>
</div>

<div class="mt-6 grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
    <?php foreach ($cards as $card): ?>
        <section class="flex flex-col rounded-2xl border border-stone-200 bg-white p-5 shadow-sm" aria-label="<?= e($card['label']) ?>">
            <h2 class="text-sm font-bold uppercase tracking-wide text-forest-700"><?= e($card['label']) ?></h2>
            <p class="mt-2 text-4xl font-bold tracking-tight text-stone-900"><?= e((string) $card['total']) ?></p>
            <p class="mt-1 text-sm text-stone-600"><?= e($card['detail']) ?></p>
            <?php if ($card['href'] !== null): ?>
                <p class="mt-4">
                    <a
                        href="<?= e((string) $card['href']) ?>"
                        class="inline-flex min-h-10 items-center rounded text-sm font-semibold text-forest-700 hover:text-forest-900 hover:underline"
                    >
                        <?= e((string) $card['action']) ?>
                        <span class="sr-only">: <?= e($card['label']) ?></span>
                    </a>
                </p>
            <?php endif; ?>
        </section>
    <?php endforeach; ?>
</div>

<section class="mt-8 rounded-2xl border border-stone-200 bg-white p-5 shadow-sm sm:p-6" aria-labelledby="judul-aksi-cepat">
    <h2 id="judul-aksi-cepat" class="text-lg font-bold text-stone-900">Aksi cepat</h2>
    <div class="mt-4 flex flex-wrap gap-3">
        <a href="<?= e(url('/admin/berita/tambah')) ?>" class="btn btn-primary">Tambah berita</a>
        <a href="<?= e(url('/admin/dokumen/tambah')) ?>" class="btn btn-outline">Tambah dokumen</a>
        <a href="<?= e(url('/admin/statistik/tambah')) ?>" class="btn btn-outline">Tambah statistik</a>
        <a href="<?= e(url('/admin/kategori/tambah')) ?>" class="btn btn-outline">Tambah kategori</a>
    </div>
</section>
