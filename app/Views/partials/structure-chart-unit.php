<?php
$unit = $unit ?? [];
$children = (array) ($unit['children'] ?? []);
$anchor = '#unit-' . (string) ($unit['slug'] ?? '');
?>
<div class="h-full">
    <a
        href="<?= e($anchor) ?>"
        class="group flex h-full flex-col rounded-xl border border-forest-200 bg-white p-4 shadow-sm hover:border-forest-400 hover:shadow"
    >
        <span class="text-base font-bold leading-snug text-forest-900 group-hover:underline">
            <?= e($unit['name'] ?? '') ?>
        </span>
        <?php if (tersedia($unit['leader_title'] ?? null)): ?>
            <span class="mt-1 text-sm text-stone-600"><?= e($unit['leader_title']) ?></span>
        <?php endif; ?>
        <span class="mt-auto pt-3 text-sm font-semibold text-forest-700">
            Lihat uraian tugas <span aria-hidden="true">&rarr;</span>
        </span>
    </a>

    <?php if ($children !== []): ?>
        <div class="ml-4 mt-3 grid gap-3 border-l-2 border-forest-300 pl-4">
            <?php foreach ($children as $child): ?>
                <?php partial('partials.structure-chart-unit', ['unit' => $child]); ?>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>
