<?php
$profile = $profile ?? [];
$officialName = (string) ($settings['official_name'] ?? '');
$legalBasis = (array) ($profile['legalBasis'] ?? []);
$position = (array) ($profile['position'] ?? []);
$head = (array) ($profile['head'] ?? []);
$task = (array) ($profile['task'] ?? []);
$functions = (array) ($profile['functions'] ?? []);
$structure = (array) ($profile['structure'] ?? []);
$headTitle = (string) ($profile['headTitle'] ?? 'Kepala Cabang Dinas');
$headName = $profile['headName'] ?? null;
$headNip = $profile['headNip'] ?? null;
$headRank = $profile['headRank'] ?? null;
$workingArea = $profile['workingArea'] ?? null;
?>
<?php partial('partials.page-header', [
    'eyebrow' => 'Profil',
    'title' => 'Profil Kelembagaan',
    'description' => 'Identitas, kedudukan, dasar hukum, tugas dan fungsi, serta struktur organisasi ' . $officialName . '.',
    'breadcrumbs' => [
        ['label' => 'Beranda', 'href' => url('/')],
        ['label' => 'Profil'],
    ],
]); ?>

<section class="bg-white py-12 sm:py-16">
    <div class="mx-auto max-w-4xl px-4 sm:px-6 lg:px-8">
        <p class="eyebrow text-forest-600">Sejarah singkat</p>
        <h2 class="mt-2 text-2xl font-bold tracking-tight text-stone-900 sm:text-3xl">Sejarah singkat instansi</h2>

        <?php if (tersedia($profile['history'] ?? null)): ?>
            <div class="mt-5 grid gap-4 text-lg leading-relaxed text-stone-700">
                <?php foreach (paragraf_teks((string) $profile['history']) as $paragraph): ?>
                    <p><?= nl2br(e($paragraph)) ?></p>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div class="mt-6">
                <?php partial('partials.empty-state', [
                    'title' => 'Data belum tersedia',
                    'message' => 'Sejarah singkat instansi akan ditampilkan setelah tersedia dan diverifikasi oleh pengelola.',
                ]); ?>
            </div>
        <?php endif; ?>
    </div>
</section>

<section class="border-y border-stone-200 bg-stone-50 py-12 sm:py-16">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="max-w-3xl">
            <p class="eyebrow text-forest-600">Kedudukan dan dasar hukum</p>
            <h2 class="mt-2 text-2xl font-bold tracking-tight text-stone-900 sm:text-3xl">Kedudukan dan dasar hukum</h2>
        </div>

        <div class="mt-8 grid gap-4 lg:grid-cols-3">
            <article class="rounded-2xl border border-stone-200 bg-white p-6 shadow-sm">
                <h3 class="text-lg font-bold text-stone-900">Nama resmi</h3>
                <p class="mt-2 text-base font-semibold leading-relaxed text-forest-900"><?= e($officialName !== '' ? $officialName : 'Data belum tersedia') ?></p>
                <p class="mt-3 text-sm text-stone-500">
                    Sesuai Pasal 2 huruf c angka 2 <?= e((string) ($legalBasis['reference'] ?? 'Pergub Jawa Timur Nomor 44 Tahun 2025')) ?>
                </p>
            </article>

            <article class="rounded-2xl border border-stone-200 bg-white p-6 shadow-sm">
                <h3 class="text-lg font-bold text-stone-900">Kedudukan</h3>
                <p class="mt-2 text-base leading-relaxed text-stone-700">
                    <?= e(nilai_atau_belum($position['summary'] ?? null)) ?>
                </p>
                <?php if (tersedia($position['reference'] ?? null)): ?>
                    <p class="mt-3 text-sm text-stone-500"><?= e($position['reference']) ?></p>
                <?php endif; ?>
            </article>

            <article class="rounded-2xl border border-stone-200 bg-white p-6 shadow-sm">
                <h3 class="text-lg font-bold text-stone-900">Dasar hukum</h3>
                <p class="mt-2 text-base font-semibold leading-relaxed text-stone-800"><?= e(nilai_atau_belum($legalBasis['name'] ?? null)) ?></p>
                <?php if (tersedia($legalBasis['title'] ?? null)): ?>
                    <p class="mt-1 text-base leading-relaxed text-stone-600"><?= e($legalBasis['title']) ?></p>
                <?php endif; ?>
                <dl class="mt-4 grid gap-2 border-t border-stone-100 pt-4 text-sm">
                    <div>
                        <dt class="font-medium text-stone-500">Ditetapkan</dt>
                        <dd class="text-stone-800"><?= e(format_tanggal($legalBasis['enacted_at'] ?? null)) ?></dd>
                    </div>
                    <?php if (tersedia($legalBasis['gazette'] ?? null)): ?>
                        <div>
                            <dt class="font-medium text-stone-500">Diundangkan dalam</dt>
                            <dd class="text-stone-800"><?= e($legalBasis['gazette']) ?></dd>
                        </div>
                    <?php endif; ?>
                </dl>
            </article>
        </div>
    </div>
</section>

<section class="bg-white py-12 sm:py-16">
    <div class="mx-auto max-w-4xl px-4 sm:px-6 lg:px-8">
        <p class="eyebrow text-forest-600">Tugas dan fungsi</p>
        <h2 class="mt-2 text-2xl font-bold tracking-tight text-stone-900 sm:text-3xl">Tugas dan fungsi</h2>

        <div class="mt-6 rounded-2xl border border-forest-100 bg-forest-50 p-6">
            <h3 class="text-lg font-bold text-forest-900">Tugas</h3>
            <p class="mt-2 text-base leading-relaxed text-stone-800">
                <?= e(nilai_atau_belum($task['summary'] ?? null)) ?>
            </p>
            <?php if (tersedia($task['reference'] ?? null)): ?>
                <p class="mt-3 text-sm text-stone-600"><?= e($task['reference']) ?></p>
            <?php endif; ?>
        </div>

        <h3 class="mt-10 text-xl font-bold tracking-tight text-stone-900">Fungsi</h3>
        <?php if ($functions !== []): ?>
            <ol class="mt-4 grid gap-3">
                <?php foreach ($functions as $index => $function): ?>
                    <li class="flex gap-4 rounded-xl border border-stone-200 bg-white p-4">
                        <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-forest-100 text-sm font-bold text-forest-800" aria-hidden="true">
                            <?= e((string) ($index + 1)) ?>
                        </span>
                        <span class="text-base leading-relaxed text-stone-700"><?= e((string) $function) ?></span>
                    </li>
                <?php endforeach; ?>
            </ol>
            <?php if (tersedia($profile['functionsReference'] ?? null)): ?>
                <p class="mt-4 text-sm text-stone-500"><?= e($profile['functionsReference']) ?></p>
            <?php endif; ?>
        <?php else: ?>
            <div class="mt-4">
                <?php partial('partials.empty-state', [
                    'title' => 'Data belum tersedia',
                    'message' => 'Uraian fungsi akan ditampilkan setelah tersedia dan diverifikasi.',
                ]); ?>
            </div>
        <?php endif; ?>
    </div>
</section>

<section class="border-y border-stone-200 bg-stone-50 py-12 sm:py-16">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="max-w-3xl">
            <p class="eyebrow text-forest-600">Struktur organisasi</p>
            <h2 class="mt-2 text-2xl font-bold tracking-tight text-stone-900 sm:text-3xl">Struktur organisasi</h2>
            <p class="mt-3 text-base text-stone-700">
                Struktur organisasi mengacu pada <?= e(nilai_atau_belum($profile['structureReference'] ?? null)) ?>.
                Pilih unit organisasi untuk membaca uraian tugasnya.
            </p>
        </div>

        <div class="mt-8 rounded-2xl border border-forest-100 bg-forest-50/70 p-4 sm:p-6">
            <div class="mx-auto max-w-md rounded-xl border border-forest-300 bg-white p-5 text-center shadow-sm">
                <p class="text-xs font-bold uppercase tracking-[0.16em] text-forest-600">Pimpinan</p>
                <p class="mt-1 text-lg font-bold text-forest-900"><?= e($headTitle) ?></p>
                <?php if (tersedia($head['level'] ?? null)): ?>
                    <p class="mt-1 text-sm text-stone-600"><?= e($head['level']) ?></p>
                <?php endif; ?>
            </div>

            <?php if ($structure !== []): ?>
                <div class="mx-auto mt-5 h-6 w-px bg-forest-300" aria-hidden="true"></div>
                <div class="grid gap-4 md:grid-cols-2 lg:grid-cols-3">
                    <?php foreach ($structure as $unit): ?>
                        <?php partial('partials.structure-chart-unit', ['unit' => $unit]); ?>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <div class="mt-6">
                    <?php partial('partials.empty-state', [
                        'title' => 'Data belum tersedia',
                        'message' => 'Struktur organisasi akan ditampilkan setelah data unit resmi tersedia.',
                    ]); ?>
                </div>
            <?php endif; ?>
        </div>

        <?php if ($structure !== []): ?>
            <h3 class="mt-10 text-xl font-bold tracking-tight text-stone-900">Uraian tugas unit organisasi</h3>
            <div class="mt-5 grid gap-4">
                <?php foreach ($structure as $unit): ?>
                    <?php partial('partials.structure-detail-unit', ['unit' => $unit]); ?>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</section>

<section class="bg-white py-12 sm:py-16">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="grid gap-6 lg:grid-cols-2">
            <article class="rounded-2xl border border-stone-200 bg-white p-6 shadow-sm">
                <p class="eyebrow text-forest-600">Wilayah kerja</p>
                <h2 class="mt-2 text-2xl font-bold tracking-tight text-stone-900">Wilayah kerja</h2>
                <p class="mt-4 text-base leading-relaxed text-stone-700">
                    <?= tersedia($workingArea) ? nl2br(e((string) $workingArea)) : 'Data belum tersedia' ?>
                </p>
                <p class="mt-4 border-t border-stone-100 pt-4 text-sm text-stone-500">
                    Daftar kabupaten/kota dalam wilayah kerja ditampilkan sesuai penetapan resmi.
                </p>
            </article>

            <article class="rounded-2xl border border-stone-200 bg-white p-6 shadow-sm">
                <p class="eyebrow text-forest-600">Pimpinan</p>
                <h2 class="mt-2 text-2xl font-bold tracking-tight text-stone-900">Pimpinan Cabang Dinas</h2>
                <p class="mt-4 text-sm font-semibold uppercase tracking-wide text-forest-700"><?= e($headTitle) ?></p>

                <dl class="mt-4 grid gap-4">
                    <div>
                        <dt class="text-sm font-medium text-stone-500">Nama</dt>
                        <dd class="mt-0.5 text-lg font-bold leading-snug text-stone-900">
                            <?= tersedia($headName) ? e($headName) : 'Data belum tersedia' ?>
                        </dd>
                    </div>
                    <div class="grid gap-4 sm:grid-cols-2">
                        <div>
                            <dt class="text-sm font-medium text-stone-500">NIP</dt>
                            <dd class="mt-0.5 text-base text-stone-800">
                                <?= tersedia($headNip) ? e($headNip) : 'Data belum tersedia' ?>
                            </dd>
                        </div>
                        <div>
                            <dt class="text-sm font-medium text-stone-500">Pangkat/Golongan</dt>
                            <dd class="mt-0.5 text-base text-stone-800">
                                <?= tersedia($headRank) ? e($headRank) : 'Data belum tersedia' ?>
                            </dd>
                        </div>
                    </div>
                    <div>
                        <dt class="text-sm font-medium text-stone-500">Kedudukan jabatan</dt>
                        <dd class="mt-0.5 text-base text-stone-800">
                            <?= e(nilai_atau_belum($head['level'] ?? null)) ?>
                        </dd>
                    </div>
                </dl>

                <?php if (tersedia($head['reference'] ?? null)): ?>
                    <p class="mt-4 border-t border-stone-100 pt-4 text-sm text-stone-500"><?= e($head['reference']) ?></p>
                <?php endif; ?>
            </article>
        </div>
    </div>
</section>
