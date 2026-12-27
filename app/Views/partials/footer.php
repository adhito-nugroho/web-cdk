<?php
$contact = [
    'Alamat kantor' => $settings['address'] ?? null,
    'Telepon' => $settings['phone'] ?? null,
    'Email' => $settings['email'] ?? null,
    'Jam layanan' => $settings['service_hours'] ?? null,
];

$mapUrl = $settings['map_url'] ?? null;
$mapUrlIsSafe = is_string($mapUrl) && preg_match('#^https?://#i', $mapUrl) === 1;
$updated = $lastUpdated ?? null;
$updatedTimestamp = tersedia($updated) ? strtotime((string) $updated) : false;
?>
<footer class="bg-forest-950 text-forest-100">
    <div class="mx-auto max-w-7xl px-4 py-12 sm:px-6 lg:px-8 lg:py-16">
        <div class="grid gap-10 lg:grid-cols-[1.45fr_0.8fr_1.1fr]">
            <div>
                <div class="flex items-start gap-4">
                    <?php if ($hasLogo): ?>
                        <span class="shrink-0 rounded-xl bg-white p-2">
                            <img
                                src="<?= e(asset($logoPath)) ?>"
                                alt="Lambang Pemerintah Provinsi Jawa Timur"
                                width="45"
                                height="64"
                                class="h-16 w-auto"
                                loading="lazy"
                            >
                        </span>
                    <?php endif; ?>
                    <div>
                        <h2 class="text-lg font-bold leading-snug text-white"><?= e($officialName) ?></h2>
                        <p class="mt-1 text-base text-forest-200"><?= e($agencyName) ?></p>
                        <p class="mt-1 text-sm text-forest-300"><?= e($governmentName) ?></p>
                    </div>
                </div>

                <p class="mt-6 max-w-md text-base leading-relaxed text-forest-200">
                    Website resmi yang memuat informasi kelembagaan, layanan, program, statistik, dan publikasi
                    Cabang Dinas Kehutanan Wilayah Kabupaten Bojonegoro.
                </p>

                <p class="mt-4 text-sm leading-relaxed text-forest-300">
                    Dasar hukum: <?= e($legalBasisName) ?>
                </p>
            </div>

            <div>
                <h2 class="text-base font-bold text-white">Tautan utama</h2>
                <ul class="mt-4 grid gap-2">
                    <?php foreach ($navigation as $item): ?>
                        <li>
                            <a
                                href="<?= e(url((string) $item['href'])) ?>"
                                class="inline-flex min-h-9 items-center rounded text-base text-forest-200 hover:text-white hover:underline"
                            >
                                <?= e($item['label']) ?>
                            </a>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </div>

            <div>
                <h2 class="text-base font-bold text-white">Kontak</h2>
                <div class="mt-4 grid gap-4">
                    <?php foreach ($contact as $label => $value): ?>
                        <div class="flex gap-3">
                            <span class="mt-0.5 shrink-0 text-forest-400" aria-hidden="true">
                                <?php if ($label === 'Alamat kantor'): ?>
                                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 21s7-5.1 7-11a7 7 0 10-14 0c0 5.9 7 11 7 11z" />
                                        <circle cx="12" cy="10" r="2.5" />
                                    </svg>
                                <?php elseif ($label === 'Telepon'): ?>
                                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 5.5A2.5 2.5 0 016.5 3h1.2a1 1 0 01.97.76l.8 3.2a1 1 0 01-.5 1.12l-1.5.8a12 12 0 005.65 5.65l.8-1.5a1 1 0 011.12-.5l3.2.8a1 1 0 01.76.97v1.2A2.5 2.5 0 0118.5 20C10.5 19.5 4.5 13.5 4 5.5z" />
                                    </svg>
                                <?php elseif ($label === 'Email'): ?>
                                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                        <rect x="3" y="5" width="18" height="14" rx="2" />
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M3.5 7l8.5 6 8.5-6" />
                                    </svg>
                                <?php else: ?>
                                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                        <circle cx="12" cy="12" r="9" />
                                        <path stroke-linecap="round" d="M12 7v5l3 2" />
                                    </svg>
                                <?php endif; ?>
                            </span>
                            <div>
                                <p class="text-sm font-medium text-forest-300"><?= e($label) ?></p>
                                <p class="mt-0.5 text-base text-forest-100">
                                    <?php if (tersedia($value)): ?>
                                        <?php if ($label === 'Email'): ?>
                                            <a class="break-all hover:text-white hover:underline" href="mailto:<?= e($value) ?>"><?= e($value) ?></a>
                                        <?php elseif ($label === 'Telepon'): ?>
                                            <span><?= e($value) ?></span>
                                        <?php else: ?>
                                            <span><?= nl2br(e($value)) ?></span>
                                        <?php endif; ?>
                                    <?php else: ?>
                                        <span class="text-forest-300">Data belum tersedia</span>
                                    <?php endif; ?>
                                </p>
                            </div>
                        </div>
                    <?php endforeach; ?>

                    <?php if ($mapUrlIsSafe): ?>
                        <div>
                            <p class="text-sm font-medium text-forest-300">Peta lokasi</p>
                            <p class="mt-1">
                                <a
                                    href="<?= e($mapUrl) ?>"
                                    class="inline-flex items-center gap-1.5 text-base font-semibold text-accent-300 hover:text-accent-400 hover:underline"
                                    target="_blank"
                                    rel="noopener noreferrer"
                                >
                                    Buka peta lokasi
                                    <span class="sr-only">(terbuka di tab baru)</span>
                                </a>
                            </p>
                        </div>
                    <?php endif; ?>

                    <div>
                        <h3 class="text-sm font-medium text-forest-300">Media sosial</h3>
                        <div class="mt-2">
                            <?php partial('partials.social-links', [
                                'socialLinks' => [
                                    'instagram' => $settings['instagram_url'] ?? null,
                                    'youtube' => $settings['youtube_url'] ?? null,
                                ],
                                'tone' => 'dark',
                            ]); ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <?php if (tersedia($updated)): ?>
            <div class="mt-10 border-t border-white/10 pt-5">
                <p class="text-sm text-forest-300">
                    Terakhir diperbarui:
                    <?php if ($updatedTimestamp !== false): ?>
                        <time datetime="<?= e(date('Y-m-d', $updatedTimestamp)) ?>" class="text-forest-100"><?= e(format_tanggal((string) $updated)) ?></time>
                    <?php else: ?>
                        <span class="text-forest-100"><?= e((string) $updated) ?></span>
                    <?php endif; ?>
                </p>
            </div>
        <?php endif; ?>

        <div class="mt-6 flex flex-col gap-2 border-t border-white/10 pt-5 text-sm text-forest-300 sm:flex-row sm:items-center sm:justify-between">
            <p>&copy; <?= e((string) date('Y')) ?> <?= e($officialName) ?>.</p>
            <p><?= e($agencyName) ?></p>
        </div>
    </div>
</footer>
