<?php
$currentPage = max(1, (int) ($currentPage ?? 1));
$totalPages = max(0, (int) ($totalPages ?? 0));
$label = (string) ($label ?? 'Navigasi halaman');
$pageUrl = $pageUrl ?? null;

if ($totalPages <= 1 || !is_callable($pageUrl)) {
    return;
}

$pages = [];
if ($totalPages <= 7) {
    $pages = range(1, $totalPages);
} else {
    $start = max(1, $currentPage - 2);
    $end = min($totalPages, $currentPage + 2);

    if ($start > 1) {
        $pages[] = 1;
        if ($start > 2) {
            $pages[] = null;
        }
    }

    for ($pageNumber = $start; $pageNumber <= $end; $pageNumber++) {
        $pages[] = $pageNumber;
    }

    if ($end < $totalPages) {
        if ($end < $totalPages - 1) {
            $pages[] = null;
        }
        $pages[] = $totalPages;
    }
}
?>
<nav aria-label="<?= e($label) ?>" class="mt-10">
    <ul class="flex flex-wrap items-center justify-center gap-1.5">
        <li>
            <?php if ($currentPage > 1): ?>
                <a
                    href="<?= e((string) $pageUrl($currentPage - 1)) ?>"
                    rel="prev"
                    class="inline-flex min-h-11 min-w-11 items-center justify-center rounded-lg border border-stone-300 bg-white px-3 py-2 text-base font-semibold text-forest-800 hover:bg-forest-50"
                >
                    <span aria-hidden="true">&laquo;</span>
                    <span class="ml-1">Sebelumnya</span>
                </a>
            <?php else: ?>
                <span class="inline-flex min-h-11 min-w-11 items-center justify-center rounded-lg border border-stone-200 bg-stone-100 px-3 py-2 text-base font-semibold text-stone-400" aria-disabled="true">
                    <span aria-hidden="true">&laquo;</span>
                    <span class="ml-1">Sebelumnya</span>
                </span>
            <?php endif; ?>
        </li>

        <?php foreach ($pages as $pageNumber): ?>
            <li>
                <?php if ($pageNumber === null): ?>
                    <span class="inline-flex min-h-11 min-w-8 items-center justify-center px-1 text-base text-stone-500" aria-hidden="true">&hellip;</span>
                <?php elseif ($pageNumber === $currentPage): ?>
                    <span
                        aria-current="page"
                        class="inline-flex min-h-11 min-w-11 items-center justify-center rounded-lg bg-forest-900 px-3 py-2 text-base font-bold text-white"
                    ><?= e((string) $pageNumber) ?></span>
                <?php else: ?>
                    <a
                        href="<?= e((string) $pageUrl($pageNumber)) ?>"
                        aria-label="Halaman <?= e((string) $pageNumber) ?>"
                        class="inline-flex min-h-11 min-w-11 items-center justify-center rounded-lg border border-stone-300 bg-white px-3 py-2 text-base font-semibold text-forest-800 hover:bg-forest-50"
                    ><?= e((string) $pageNumber) ?></a>
                <?php endif; ?>
            </li>
        <?php endforeach; ?>

        <li>
            <?php if ($currentPage < $totalPages): ?>
                <a
                    href="<?= e((string) $pageUrl($currentPage + 1)) ?>"
                    rel="next"
                    class="inline-flex min-h-11 min-w-11 items-center justify-center rounded-lg border border-stone-300 bg-white px-3 py-2 text-base font-semibold text-forest-800 hover:bg-forest-50"
                >
                    <span class="mr-1">Berikutnya</span>
                    <span aria-hidden="true">&raquo;</span>
                </a>
            <?php else: ?>
                <span class="inline-flex min-h-11 min-w-11 items-center justify-center rounded-lg border border-stone-200 bg-stone-100 px-3 py-2 text-base font-semibold text-stone-400" aria-disabled="true">
                    <span class="mr-1">Berikutnya</span>
                    <span aria-hidden="true">&raquo;</span>
                </span>
            <?php endif; ?>
        </li>
    </ul>

    <p class="mt-3 text-center text-sm text-stone-600">
        Halaman <?= e((string) $currentPage) ?> dari <?= e((string) $totalPages) ?>
    </p>
</nav>
