<?php
$unit = $unit ?? [];
$children = (array) ($unit['children'] ?? []);
$duties = daftar_baris($unit['duties'] ?? null);
?>
<article id="unit-<?= e($unit['slug'] ?? '') ?>" class="scroll-mt-28 rounded-2xl border border-stone-200 bg-white p-6 shadow-sm">
    <h4 class="text-xl font-bold leading-snug text-stone-900"><?= e($unit['name'] ?? '') ?></h4>
    <?php if (tersedia($unit['leader_title'] ?? null)): ?>
        <p class="mt-1 text-base text-stone-600"><?= e($unit['leader_title']) ?></p>
    <?php endif; ?>

    <p class="mt-4 text-sm font-bold uppercase tracking-wide text-forest-700">Uraian tugas</p>
    <?php if ($duties !== []): ?>
        <ul class="mt-2 list-disc space-y-2 pl-5 text-base leading-relaxed text-stone-700">
            <?php foreach ($duties as $duty): ?>
                <li><?= e($duty) ?></li>
            <?php endforeach; ?>
        </ul>
    <?php else: ?>
        <p class="mt-2 text-base text-stone-600">Data belum tersedia</p>
    <?php endif; ?>

    <?php if (tersedia($unit['legal_reference'] ?? null)): ?>
        <p class="mt-4 border-t border-stone-100 pt-3 text-sm text-stone-500">
            Rujukan: <?= e($unit['legal_reference']) ?>
        </p>
    <?php endif; ?>

    <?php if ($children !== []): ?>
        <div class="mt-5 grid gap-4 border-l-2 border-forest-200 pl-4 sm:pl-5">
            <?php foreach ($children as $child): ?>
                <?php partial('partials.structure-detail-unit', ['unit' => $child]); ?>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</article>
