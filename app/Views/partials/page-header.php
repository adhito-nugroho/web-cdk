<?php
$eyebrow = $eyebrow ?? '';
$title = $title ?? '';
$description = $description ?? '';
$breadcrumbs = $breadcrumbs ?? [];
?>
<section class="hero-surface relative isolate overflow-hidden text-white">
    <div class="absolute -right-20 -top-16 h-64 w-64 rounded-full border border-white/10" aria-hidden="true"></div>
    <div class="absolute -left-16 bottom-0 h-48 w-48 rounded-full border border-white/10" aria-hidden="true"></div>

    <div class="relative mx-auto max-w-7xl px-4 py-10 sm:px-6 sm:py-12 lg:px-8">
        <?php if ($breadcrumbs !== []): ?>
            <nav aria-label="Breadcrumb">
                <ol class="flex flex-wrap items-center gap-x-2 gap-y-1 text-sm text-forest-200">
                    <?php $lastIndex = count($breadcrumbs) - 1; ?>
                    <?php foreach ($breadcrumbs as $index => $crumb): ?>
                        <li class="flex items-center gap-2">
                            <?php if ($index > 0): ?>
                                <span aria-hidden="true">/</span>
                            <?php endif; ?>
                            <?php if ($index < $lastIndex && !empty($crumb['href'])): ?>
                                <a
                                    href="<?= e((string) $crumb['href']) ?>"
                                    class="rounded underline decoration-forest-400 underline-offset-4 hover:text-white"
                                ><?= e((string) $crumb['label']) ?></a>
                            <?php else: ?>
                                <span aria-current="page" class="font-semibold text-white"><?= e((string) $crumb['label']) ?></span>
                            <?php endif; ?>
                        </li>
                    <?php endforeach; ?>
                </ol>
            </nav>
        <?php endif; ?>

        <?php if ($eyebrow !== ''): ?>
            <p class="eyebrow mt-5 text-accent-300"><?= e($eyebrow) ?></p>
        <?php endif; ?>

        <h1 class="mt-2 max-w-4xl text-3xl font-bold leading-tight tracking-tight text-white sm:text-4xl lg:text-[2.75rem]">
            <?= e($title) ?>
        </h1>

        <?php if ($description !== ''): ?>
            <p class="mt-3 max-w-3xl text-lg leading-relaxed text-forest-100">
                <?= e($description) ?>
            </p>
        <?php endif; ?>
    </div>
</section>
