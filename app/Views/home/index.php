<?php
$officialName = (string) ($settings['official_name'] ?? '');
$agencyName = (string) ($settings['agency_name'] ?? '');
$legalBasis = (array) ($institution['legal_basis'] ?? []);
$position = (array) ($institution['position'] ?? []);
$head = (array) ($institution['head'] ?? []);
$task = (array) ($institution['task'] ?? []);

$heroImage = $settings['hero_image'] ?? null;
$heroImageUrl = tersedia($heroImage) ? media_url((string) $heroImage) : null;
$heroTitle = $settings['hero_title'] ?? $officialName;
$heroAlt = tersedia($settings['hero_image_alt'] ?? null)
    ? (string) $settings['hero_image_alt']
    : $heroTitle;
$hasHeroImage = $heroImageUrl !== null;
$heroSubtitle = $settings['hero_subtitle']
    ?? 'Informasi resmi mengenai tugas, layanan, program, dan publikasi kehutanan.';
$workingArea = $settings['working_area'] ?? null;
$headName = $settings['head_name'] ?? null;
$headRank = $settings['head_rank'] ?? null;
?>
<section id="beranda" class="hero-surface relative isolate overflow-hidden text-white">
    <?php if ($hasHeroImage): ?>
        <img
            src="<?= e((string) $heroImageUrl) ?>"
            alt="<?= e((string) $heroAlt) ?>"
            class="absolute inset-0 -z-20 h-full w-full object-cover"
            loading="eager"
            fetchpriority="high"
        >
        <div class="absolute inset-0 -z-10 bg-gradient-to-r from-forest-950/95 via-forest-950/80 to-forest-900/40"></div>
        <?php if (tersedia($settings['hero_image_credit'] ?? null)): ?>
            <p class="absolute bottom-3 right-4 z-10 rounded bg-black/45 px-2 py-1 text-xs text-white">
                Foto: <?= e($settings['hero_image_credit']) ?>
            </p>
        <?php endif; ?>
    <?php else: ?>
        <svg class="pointer-events-none absolute inset-x-0 bottom-0 -z-10 h-44 w-full text-forest-900/80" viewBox="0 0 1440 220" preserveAspectRatio="none" aria-hidden="true">
            <path fill="currentColor" d="M0 150l80-18 82 15 96-38 86 18 91-27 79 34 97-20 84 9 90-31 91 26 88-16 89 38 94-23 91 21 82-8 80 19v71H0z" />
            <path fill="currentColor" opacity=".55" d="M0 184l92-20 91 13 94-24 90 24 85-11 96 22 89-20 90 17 92-15 84 21 94-11 85 15 92-12 86 17 90-9 90 14v35H0z" />
        </svg>
    <?php endif; ?>

    <div class="absolute -right-16 top-10 h-64 w-64 rounded-full border border-white/10" aria-hidden="true"></div>
    <div class="absolute -left-20 bottom-12 h-72 w-72 rounded-full border border-white/10" aria-hidden="true"></div>

    <div class="relative mx-auto max-w-7xl px-4 pb-20 pt-14 sm:px-6 lg:px-8 lg:pb-28 lg:pt-20">
        <div class="grid gap-10 lg:grid-cols-[1.18fr_0.82fr] lg:items-end">
            <div>
                <span class="inline-flex items-center gap-2 rounded-full border border-accent-400/40 bg-accent-400/10 px-4 py-1.5 text-sm font-semibold text-accent-300">
                    <span class="h-2 w-2 rounded-full bg-accent-400" aria-hidden="true"></span>
                    Situs resmi instansi pemerintah
                </span>

                <h1 class="mt-6 max-w-3xl text-4xl font-bold leading-tight tracking-tight text-white sm:text-5xl lg:text-[3.4rem]">
                    <?= e($heroTitle) ?>
                </h1>

                <p class="mt-5 max-w-2xl text-lg leading-relaxed text-forest-100">
                    <?= e($heroSubtitle) ?>
                </p>

                <div class="mt-8 flex flex-wrap gap-3">
                    <a href="#layanan" class="btn btn-primary">
                        Lihat layanan
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14M13 6l6 6-6 6" />
                        </svg>
                    </a>
                    <a href="#kontak" class="btn btn-outline-light">Informasi kontak</a>
                </div>

                <?php if (!$hasHeroImage): ?>
                    <p class="mt-8 inline-flex max-w-xl items-start gap-2 rounded-lg border border-white/15 bg-black/10 px-3 py-2 text-sm text-forest-200">
                        <svg class="mt-0.5 h-4 w-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                            <circle cx="12" cy="12" r="9" />
                            <path stroke-linecap="round" d="M12 11v5M12 8h.01" />
                        </svg>
                        Visual sementara. Foto dokumentasi resmi belum tersedia.
                    </p>
                <?php endif; ?>
            </div>

            <aside class="rounded-2xl border border-white/15 bg-white/10 p-6 shadow-2xl backdrop-blur-sm lg:p-7">
                <p class="eyebrow text-accent-300">Identitas kelembagaan</p>
                <dl class="mt-5 grid gap-5">
                    <div>
                        <dt class="text-sm font-medium text-forest-300">Nama resmi</dt>
                        <dd class="mt-1 text-base font-semibold leading-snug text-white"><?= e($officialName) ?></dd>
                    </div>
                    <div>
                        <dt class="text-sm font-medium text-forest-300">Kedudukan</dt>
                        <dd class="mt-1 text-base text-white"><?= e($agencyName) ?></dd>
                    </div>
                    <div>
                        <dt class="text-sm font-medium text-forest-300">Dasar hukum</dt>
                        <dd class="mt-1 text-base text-white"><?= e($legalBasis['name'] ?? 'Data belum tersedia') ?></dd>
                    </div>
                </dl>
            </aside>
        </div>
    </div>
</section>

<div class="relative z-10 mx-auto -mt-10 max-w-7xl px-4 sm:px-6 lg:px-8">
    <dl class="grid overflow-hidden rounded-2xl border border-stone-200 bg-white shadow-xl sm:grid-cols-3 sm:divide-x sm:divide-stone-200">
        <div class="p-5 lg:p-6">
            <dt class="flex items-center gap-2 text-sm font-bold uppercase tracking-wide text-forest-700">
                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 21s7-5.1 7-11a7 7 0 10-14 0c0 5.9 7 11 7 11z" />
                    <circle cx="12" cy="10" r="2.5" />
                </svg>
                Wilayah kerja
            </dt>
            <dd class="mt-2 text-base font-semibold text-stone-900">
                <?= tersedia($workingArea) ? e($workingArea) : 'Data belum tersedia' ?>
            </dd>
        </div>
        <div class="border-t border-stone-200 p-5 sm:border-t-0 lg:p-6">
            <dt class="flex items-center gap-2 text-sm font-bold uppercase tracking-wide text-forest-700">
                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                    <circle cx="12" cy="8" r="4" />
                    <path stroke-linecap="round" d="M4.5 21a7.5 7.5 0 0115 0" />
                </svg>
                Kepala Cabang Dinas
            </dt>
            <dd class="mt-2 text-base font-semibold text-stone-900">
                <?= tersedia($headName) ? e($headName) : 'Data belum tersedia' ?>
            </dd>
        </div>
        <div class="border-t border-stone-200 p-5 sm:border-t-0 lg:p-6">
            <dt class="flex items-center gap-2 text-sm font-bold uppercase tracking-wide text-forest-700">
                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 3h9l4 4v14H6a1 1 0 01-1-1V4a1 1 0 011-1z" />
                    <path stroke-linecap="round" stroke-linejoin="round" d="M14 3v5h5M9 13h6M9 17h6" />
                </svg>
                Dasar hukum
            </dt>
            <dd class="mt-2 text-base font-semibold leading-snug text-stone-900">
                <?= e($legalBasis['name'] ?? 'Data belum tersedia') ?>
            </dd>
        </div>
    </dl>
</div>

<section id="profil" class="bg-white py-16 sm:py-20 lg:py-24">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="grid gap-10 lg:grid-cols-12 lg:gap-14">
            <div class="lg:col-span-5">
                <p class="eyebrow text-forest-600">Profil singkat</p>
                <h2 class="mt-3 text-3xl font-bold tracking-tight text-stone-900 sm:text-4xl">
                    Kedudukan, dasar hukum, dan tugas
                </h2>
                <p class="mt-5 text-lg leading-relaxed text-stone-700">
                    <?= e($officialName) ?> merupakan unit di lingkungan
                    <?= e($agencyName) ?> yang membantu Kepala Dinas Kehutanan melaksanakan sebagian urusan
                    pemerintahan yang menjadi kewenangan provinsi di wilayah kerjanya.
                </p>
                <p class="mt-4 text-base leading-relaxed text-stone-600">
                    Identitas, kedudukan, dan tugas pada halaman ini mengacu pada
                    <?= e($legalBasis['name'] ?? 'Peraturan Gubernur Jawa Timur Nomor 44 Tahun 2025') ?>.
                </p>
            </div>

            <div class="grid gap-4 sm:grid-cols-2 lg:col-span-7">
                <article class="rounded-2xl border border-stone-200 bg-stone-50 p-6">
                    <span class="inline-flex h-10 w-10 items-center justify-center rounded-lg bg-forest-100 text-forest-700" aria-hidden="true">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 20h16M6 20V8l6-4 6 4v12M10 20v-5h4v5" />
                        </svg>
                    </span>
                    <h3 class="mt-4 text-lg font-bold text-stone-900">Kedudukan</h3>
                    <p class="mt-2 text-base leading-relaxed text-stone-700"><?= e($position['summary'] ?? 'Data belum tersedia') ?></p>
                    <p class="mt-3 text-sm text-stone-500"><?= e($position['reference'] ?? '') ?></p>
                </article>

                <article class="rounded-2xl border border-stone-200 bg-stone-50 p-6">
                    <span class="inline-flex h-10 w-10 items-center justify-center rounded-lg bg-forest-100 text-forest-700" aria-hidden="true">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2" />
                            <rect x="9" y="3" width="6" height="4" rx="1" />
                            <path stroke-linecap="round" d="M9 12h6M9 16h6" />
                        </svg>
                    </span>
                    <h3 class="mt-4 text-lg font-bold text-stone-900">Tugas pokok</h3>
                    <p class="mt-2 text-base leading-relaxed text-stone-700"><?= e($task['summary'] ?? 'Data belum tersedia') ?></p>
                    <p class="mt-3 text-sm text-stone-500"><?= e($task['reference'] ?? '') ?></p>
                </article>

                <article class="rounded-2xl border border-stone-200 bg-stone-50 p-6">
                    <span class="inline-flex h-10 w-10 items-center justify-center rounded-lg bg-forest-100 text-forest-700" aria-hidden="true">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 3h9l4 4v14H6a1 1 0 01-1-1V4a1 1 0 011-1z" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="M14 3v5h5M9 13h6M9 17h6" />
                        </svg>
                    </span>
                    <h3 class="mt-4 text-lg font-bold text-stone-900">Dasar hukum</h3>
                    <p class="mt-2 text-base font-semibold leading-relaxed text-stone-800"><?= e($legalBasis['name'] ?? 'Data belum tersedia') ?></p>
                    <p class="mt-1 text-base leading-relaxed text-stone-600"><?= e($legalBasis['title'] ?? '') ?></p>
                    <p class="mt-3 text-sm text-stone-500">
                        Ditetapkan <?= e(format_tanggal($legalBasis['enacted_at'] ?? null)) ?>
                    </p>
                </article>

                <article class="rounded-2xl border border-stone-200 bg-stone-50 p-6">
                    <span class="inline-flex h-10 w-10 items-center justify-center rounded-lg bg-forest-100 text-forest-700" aria-hidden="true">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                            <circle cx="12" cy="8" r="4" />
                            <path stroke-linecap="round" d="M4.5 21a7.5 7.5 0 0115 0" />
                        </svg>
                    </span>
                    <h3 class="mt-4 text-lg font-bold text-stone-900">Pimpinan</h3>
                    <p class="mt-2 text-base font-semibold leading-snug text-stone-800">
                        <?= tersedia($headName) ? e($headName) : 'Data belum tersedia' ?>
                    </p>
                    <?php if (tersedia($headRank)): ?>
                        <p class="mt-1 text-base text-stone-600"><?= e($headRank) ?></p>
                    <?php endif; ?>
                </article>
            </div>
        </div>

        <div class="mt-10">
            <a href="<?= e(url('/profil')) ?>" class="btn btn-outline">
                Lihat profil lengkap
                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14M13 6l6 6-6 6" />
                </svg>
            </a>
        </div>
    </div>
</section>

<section id="statistik" class="border-y border-forest-100 bg-forest-50 py-16 sm:py-20 lg:py-24">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <p class="eyebrow text-forest-600">Statistik</p>
                <h2 class="mt-3 text-3xl font-bold tracking-tight text-stone-900 sm:text-4xl">Angka utama</h2>
                <p class="mt-3 max-w-2xl text-lg text-stone-700">
                    Setiap nilai disajikan bersama wilayah, satuan, periode, sumber, dan tanggal pembaruan.
                </p>
            </div>
            <?php if (tersedia($statisticsUpdatedAt)): ?>
                <p class="text-base text-stone-600">
                    Terakhir diperbarui:
                    <span class="font-semibold text-stone-900"><?= e(format_tanggal($statisticsUpdatedAt)) ?></span>
                </p>
            <?php endif; ?>
        </div>

        <?php if ($statistics === []): ?>
            <div class="mt-8">
                <?php partial('partials.empty-state', [
                    'title' => 'Data belum tersedia',
                    'message' => 'Statistik akan ditampilkan setelah data dengan periode, wilayah, satuan, dan sumber resmi tersedia.',
                ]); ?>
            </div>
        <?php else: ?>
            <div class="mt-8 grid gap-4 md:grid-cols-2 xl:grid-cols-4">
                <?php foreach ($statistics as $statistic): ?>
                    <article class="flex flex-col rounded-2xl border border-forest-100 bg-white p-6 shadow-sm">
                        <h3 class="text-base font-bold leading-snug text-forest-800">
                            <?= e($statistic['indicator']) ?>
                        </h3>
                        <p class="mt-3 text-3xl font-bold tracking-tight text-stone-900">
                            <?php if (tersedia($statistic['numeric_value'] ?? null)): ?>
                                <?= e(format_angka($statistic['numeric_value'])) ?>
                                <?php if (tersedia($statistic['unit'] ?? null)): ?>
                                    <span class="text-base font-semibold text-stone-600"><?= e($statistic['unit']) ?></span>
                                <?php endif; ?>
                            <?php else: ?>
                                <span class="text-xl text-stone-600">Data belum tersedia</span>
                            <?php endif; ?>
                        </p>

                        <dl class="mt-5 grid gap-2 border-t border-stone-100 pt-4 text-base">
                            <div class="flex items-start justify-between gap-3">
                                <dt class="text-stone-500">Wilayah</dt>
                                <dd class="text-right font-medium text-stone-800"><?= e(nilai_atau_belum($statistic['region'] ?? null)) ?></dd>
                            </div>
                            <div class="flex items-start justify-between gap-3">
                                <dt class="text-stone-500">Periode</dt>
                                <dd class="text-right font-medium text-stone-800"><?= e(nilai_atau_belum($statistic['period_label'] ?? null)) ?></dd>
                            </div>
                            <div class="flex items-start justify-between gap-3">
                                <dt class="text-stone-500">Satuan</dt>
                                <dd class="text-right font-medium text-stone-800"><?= e(nilai_atau_belum($statistic['unit'] ?? null)) ?></dd>
                            </div>
                        </dl>

                        <div class="mt-auto pt-4 text-base">
                            <p class="text-stone-600">
                                <span class="font-medium text-stone-500">Sumber:</span>
                                <?= e(nilai_atau_belum($statistic['source_name'] ?? null)) ?>
                            </p>
                            <p class="mt-1 text-stone-600">
                                <span class="font-medium text-stone-500">Diperbarui:</span>
                                <?= e(format_tanggal($statistic['updated_date'] ?? null)) ?>
                            </p>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</section>

<section id="layanan" class="bg-white py-16 sm:py-20 lg:py-24">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="max-w-3xl">
            <p class="eyebrow text-forest-600">Layanan publik</p>
            <h2 class="mt-3 text-3xl font-bold tracking-tight text-stone-900 sm:text-4xl">Layanan yang tersedia</h2>
            <p class="mt-3 text-lg text-stone-700">
                Ringkasan layanan kehutanan beserta unit penanggung jawab. Rincian syarat dan alur layanan
                ditampilkan pada halaman layanan setelah tersedia.
            </p>
        </div>

        <?php if ($services === []): ?>
            <div class="mt-8">
                <?php partial('partials.empty-state', [
                    'title' => 'Data belum tersedia',
                    'message' => 'Informasi layanan akan ditampilkan setelah deskripsi, syarat, alur, dan unit penanggung jawab tersedia.',
                ]); ?>
            </div>
        <?php else: ?>
            <div class="mt-8 grid gap-4 md:grid-cols-2">
                <?php foreach ($services as $service): ?>
                    <article class="rounded-2xl border border-stone-200 bg-white p-6 shadow-sm">
                        <div class="flex items-start gap-4">
                            <span class="inline-flex h-11 w-11 shrink-0 items-center justify-center rounded-lg bg-forest-100 text-forest-700" aria-hidden="true">
                                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M8 7V5a2 2 0 012-2h4a2 2 0 012 2v2" />
                                    <rect x="3" y="7" width="18" height="13" rx="2" />
                                    <path stroke-linecap="round" d="M3 12h18M9 12v2h6v-2" />
                                </svg>
                            </span>
                            <div class="min-w-0">
                                <h3 class="text-xl font-bold leading-snug text-stone-900"><?= e($service['name']) ?></h3>
                                <p class="mt-2 text-base leading-relaxed text-stone-700">
                                    <?= e(ringkasan_teks($service['description'] ?? null, 190) ?: 'Data belum tersedia') ?>
                                </p>
                            </div>
                        </div>
                        <p class="mt-4 border-t border-stone-100 pt-4 text-sm text-stone-600">
                            Unit penanggung jawab:
                            <span class="font-semibold text-stone-800"><?= e(nilai_atau_belum($service['organization_unit_name'] ?? null)) ?></span>
                        </p>
                    </article>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</section>

<section id="program" class="bg-forest-950 py-16 text-white sm:py-20 lg:py-24">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="max-w-3xl">
            <p class="eyebrow text-accent-300">Program</p>
            <h2 class="mt-3 text-3xl font-bold tracking-tight text-white sm:text-4xl">Program prioritas</h2>
            <p class="mt-3 text-lg text-forest-200">
                Program kehutanan yang dilaksanakan sesuai tugas unit organisasi resmi.
            </p>
        </div>

        <?php if ($programs === []): ?>
            <div class="mt-8">
                <?php partial('partials.empty-state', [
                    'tone' => 'dark',
                    'title' => 'Data belum tersedia',
                    'message' => 'Informasi program akan ditampilkan setelah nama, deskripsi, dan unit penanggung jawab tersedia.',
                ]); ?>
            </div>
        <?php else: ?>
            <div class="mt-8 grid gap-4 md:grid-cols-2 lg:grid-cols-3">
                <?php foreach ($programs as $index => $program): ?>
                    <article class="rounded-2xl border border-white/10 bg-white/5 p-6">
                        <p class="text-sm font-bold tracking-[0.2em] text-accent-300">
                            <?= e(str_pad((string) ($index + 1), 2, '0', STR_PAD_LEFT)) ?>
                        </p>
                        <h3 class="mt-3 text-xl font-bold leading-snug text-white"><?= e($program['name']) ?></h3>
                        <p class="mt-3 text-base leading-relaxed text-forest-200">
                            <?= e(ringkasan_teks($program['description'] ?? null, 210) ?: 'Data belum tersedia') ?>
                        </p>
                        <p class="mt-5 border-t border-white/10 pt-4 text-sm text-forest-300">
                            Penanggung jawab:
                            <span class="block font-semibold text-white"><?= e(nilai_atau_belum($program['organization_unit_name'] ?? null)) ?></span>
                        </p>
                    </article>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</section>

<section id="publikasi" class="bg-stone-50">
    <div class="mx-auto max-w-7xl px-4 pt-16 sm:px-6 sm:pt-20 lg:px-8 lg:pt-24">
        <div class="max-w-3xl">
            <p class="eyebrow text-forest-600">Publikasi</p>
            <h2 class="mt-3 text-3xl font-bold tracking-tight text-stone-900 sm:text-4xl">Berita dan dokumen</h2>
            <p class="mt-3 text-lg text-stone-700">
                Informasi terbaru dan dokumen publik yang diterbitkan oleh Cabang Dinas.
            </p>
        </div>
    </div>

    <div class="mx-auto max-w-7xl px-4 pb-16 pt-10 sm:px-6 sm:pb-20 lg:px-8">
        <h3 class="text-2xl font-bold tracking-tight text-stone-900">Berita terbaru</h3>

        <?php if ($news === []): ?>
            <div class="mt-6">
                <?php partial('partials.empty-state', [
                    'title' => 'Data belum tersedia',
                    'message' => 'Berita akan ditampilkan setelah tersedia dan berstatus terbit.',
                ]); ?>
            </div>
        <?php else: ?>
            <div class="mt-6 grid gap-5 md:grid-cols-2 lg:grid-cols-3">
                <?php foreach ($news as $item): ?>
                    <?php
                    $categoryColor = tersedia($item['category_color'] ?? null) ? (string) $item['category_color'] : '#166534';
                    $categoryTextColor = warna_teks_kontras($categoryColor);
                    $newsImageUrl = tersedia($item['image_path'] ?? null) ? media_url((string) $item['image_path']) : null;
                    $newsImageAlt = array_key_exists('image_alt', $item) && $item['image_alt'] !== null
                        ? (string) $item['image_alt']
                        : (string) $item['title'];
                    ?>
                    <article class="overflow-hidden rounded-2xl border border-stone-200 bg-white shadow-sm">
                        <div class="aspect-video bg-gradient-to-br from-forest-100 via-forest-50 to-stone-100">
                            <?php if ($newsImageUrl !== null): ?>
                                <img
                                    src="<?= e($newsImageUrl) ?>"
                                    alt="<?= e($newsImageAlt) ?>"
                                    class="h-full w-full object-cover"
                                    loading="lazy"
                                    width="640"
                                    height="360"
                                >
                            <?php else: ?>
                                <div class="flex h-full items-center justify-center">
                                    <div class="text-center">
                                        <svg class="mx-auto h-10 w-10 text-forest-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
                                            <rect x="3" y="5" width="18" height="14" rx="2" />
                                            <circle cx="8.5" cy="10" r="1.5" />
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M21 15l-4.5-4.5L7 20" />
                                        </svg>
                                        <span class="mt-2 block text-sm font-medium text-stone-500">Gambar belum tersedia</span>
                                    </div>
                                </div>
                            <?php endif; ?>
                        </div>
                        <div class="p-5">
                            <div class="flex flex-wrap items-center gap-2">
                                <time datetime="<?= e((string) ($item['published_at'] ?? '')) ?>" class="text-sm font-medium text-stone-500">
                                    <?= e(format_tanggal($item['published_at'] ?? null)) ?>
                                </time>
                                <?php if (tersedia($item['category_name'] ?? null)): ?>
                                    <span
                                        class="rounded-full px-2.5 py-0.5 text-sm font-semibold"
                                        style="background-color: <?= e($categoryColor) ?>; color: <?= e($categoryTextColor) ?>;"
                                    >
                                        <?= e($item['category_name']) ?>
                                    </span>
                                <?php endif; ?>
                            </div>
                            <h4 class="mt-2 text-xl font-bold leading-snug text-stone-900">
                                <a
                                    href="<?= e(url('/publikasi/berita/' . rawurlencode((string) $item['slug']))) ?>"
                                    class="rounded hover:text-forest-700 hover:underline"
                                ><?= e($item['title']) ?></a>
                            </h4>
                            <?php if (tersedia($item['excerpt'] ?? null)): ?>
                                <p class="mt-2 text-base leading-relaxed text-stone-700">
                                    <?= e(ringkasan_teks($item['excerpt'], 170)) ?>
                                </p>
                            <?php endif; ?>
                            <?php if (tersedia($item['source_name'] ?? null)): ?>
                                <p class="mt-3 text-sm text-stone-500">Sumber: <?= e($item['source_name']) ?></p>
                            <?php endif; ?>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <div class="mt-6">
            <a href="<?= e(url('/publikasi')) ?>" class="btn btn-outline">
                Lihat semua berita
                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14M13 6l6 6-6 6" />
                </svg>
            </a>
        </div>

        <div class="mt-14 flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <h3 id="dokumen" class="scroll-mt-24 text-2xl font-bold tracking-tight text-stone-900">Dokumen</h3>
                <p class="mt-2 max-w-3xl text-base text-stone-700">
                    Daftar dokumen publik beserta jenis, nomor, tanggal terbit, tanggal unggah, dan ukuran berkas.
                </p>
            </div>
            <a href="<?= e(url('/publikasi/dokumen')) ?>" class="btn btn-outline shrink-0">
                Lihat semua dokumen
            </a>
        </div>

        <?php if ($documents === []): ?>
            <div class="mt-6">
                <?php partial('partials.empty-state', [
                    'title' => 'Data belum tersedia',
                    'message' => 'Dokumen akan ditampilkan setelah tersedia dan berstatus terbit.',
                ]); ?>
            </div>
        <?php else: ?>
            <div class="mt-6 overflow-hidden rounded-2xl border border-stone-200 bg-white shadow-sm">
                <div class="overflow-x-auto" role="region" aria-label="Daftar dokumen publik" tabindex="0">
                    <table class="min-w-[760px] w-full divide-y divide-stone-200">
                        <caption class="sr-only">Daftar dokumen publik Cabang Dinas Kehutanan Wilayah Kabupaten Bojonegoro</caption>
                        <thead class="bg-stone-50">
                            <tr>
                                <th scope="col" class="px-5 py-3 text-left text-sm font-bold uppercase tracking-wide text-stone-600">Judul</th>
                                <th scope="col" class="px-5 py-3 text-left text-sm font-bold uppercase tracking-wide text-stone-600">Jenis</th>
                                <th scope="col" class="px-5 py-3 text-left text-sm font-bold uppercase tracking-wide text-stone-600">Tanggal terbit</th>
                                <th scope="col" class="px-5 py-3 text-left text-sm font-bold uppercase tracking-wide text-stone-600">Tanggal unggah</th>
                                <th scope="col" class="px-5 py-3 text-left text-sm font-bold uppercase tracking-wide text-stone-600">Ukuran</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-stone-100">
                            <?php foreach ($documents as $document): ?>
                                <tr>
                                    <td class="px-5 py-4">
                                        <span class="block text-base font-semibold text-stone-900"><?= e($document['title']) ?></span>
                                        <?php if (tersedia($document['file_path'] ?? null)): ?>
                                            <a
                                                href="<?= e(url('/publikasi/dokumen/' . (int) $document['id'] . '/unduh')) ?>"
                                                class="mt-1 inline-flex items-center gap-1 rounded text-sm font-semibold text-forest-700 hover:text-forest-900 hover:underline"
                                            >Unduh PDF<span class="sr-only">: <?= e($document['title']) ?></span></a>
                                        <?php else: ?>
                                            <span class="mt-0.5 block text-sm text-stone-500">Berkas belum tersedia</span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="px-5 py-4 text-base text-stone-700">
                                        <?= e(nilai_atau_belum($document['type'] ?? null)) ?>
                                        <?php if (tersedia($document['number'] ?? null)): ?>
                                            <span class="mt-0.5 block text-sm text-stone-500">Nomor <?= e($document['number']) ?></span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="px-5 py-4 text-base text-stone-700"><?= e(format_tanggal($document['published_at'] ?? null)) ?></td>
                                    <td class="px-5 py-4 text-base text-stone-700"><?= e(format_tanggal($document['uploaded_at'] ?? null)) ?></td>
                                    <td class="px-5 py-4 text-base text-stone-700"><?= e(format_ukuran_file($document['file_size'] ?? null)) ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        <?php endif; ?>
    </div>
</section>

<div class="border-y border-stone-200 bg-white">
    <div class="mx-auto flex max-w-7xl flex-col gap-1 px-4 py-5 sm:flex-row sm:items-center sm:justify-between sm:px-6 lg:px-8">
        <p class="flex items-center gap-2 text-base text-stone-700">
            <svg class="h-5 w-5 text-forest-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                <circle cx="12" cy="12" r="9" />
                <path stroke-linecap="round" d="M12 7v5l3 2" />
            </svg>
            Terakhir diperbarui:
            <span class="font-semibold text-stone-900"><?= e(format_tanggal($lastUpdated)) ?></span>
        </p>
        <p class="text-sm text-stone-500">Berdasarkan pembaruan konten terbit yang ditampilkan pada beranda.</p>
    </div>
</div>

<section id="kontak" class="bg-forest-50 py-16 sm:py-20">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="max-w-3xl">
            <p class="eyebrow text-forest-600">Kontak</p>
            <h2 class="mt-3 text-3xl font-bold tracking-tight text-stone-900 sm:text-4xl">Hubungi kami</h2>
            <p class="mt-3 text-lg text-stone-700">
                Data kontak resmi ditampilkan setelah diverifikasi oleh pengelola. Data yang belum tersedia
                tidak diganti dengan informasi perkiraan.
            </p>
        </div>

        <dl class="mt-8 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
            <?php
            $contactItems = [
                ['label' => 'Alamat kantor', 'value' => $settings['address'] ?? null],
                ['label' => 'Telepon', 'value' => $settings['phone'] ?? null],
                ['label' => 'Email resmi', 'value' => $settings['email'] ?? null],
                ['label' => 'Jam layanan', 'value' => $settings['service_hours'] ?? null],
            ];
            ?>
            <?php foreach ($contactItems as $item): ?>
                <div class="rounded-2xl border border-forest-100 bg-white p-5">
                    <dt class="text-sm font-bold uppercase tracking-wide text-forest-700"><?= e($item['label']) ?></dt>
                    <dd class="mt-2 text-base font-medium text-stone-800">
                        <?= tersedia($item['value']) ? nl2br(e($item['value'])) : 'Data belum tersedia' ?>
                    </dd>
                </div>
            <?php endforeach; ?>
        </dl>

        <div class="mt-6 flex flex-col gap-3 rounded-2xl border border-forest-100 bg-white p-5 sm:flex-row sm:items-center sm:justify-between sm:gap-6">
            <div>
                <h3 class="text-sm font-bold uppercase tracking-wide text-forest-700">Media sosial resmi</h3>
                <p class="mt-1 text-sm text-stone-600">Ikuti informasi terbaru melalui kanal resmi berikut.</p>
            </div>
            <?php partial('partials.social-links', [
                'socialLinks' => [
                    'instagram' => $settings['instagram_url'] ?? null,
                    'youtube' => $settings['youtube_url'] ?? null,
                ],
                'tone' => 'light',
            ]); ?>
        </div>
    </div>
</section>
