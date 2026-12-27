<?php
$active = (string) ($active ?? 'berita');
$tabs = [
    'berita' => ['label' => 'Berita', 'href' => url('/publikasi')],
    'dokumen' => ['label' => 'Dokumen', 'href' => url('/publikasi/dokumen')],
];
?>
<nav aria-label="Bagian publikasi" class="border-b border-stone-200 bg-white">
    <div class="mx-auto flex max-w-7xl gap-2 px-4 sm:px-6 lg:px-8">
        <?php foreach ($tabs as $key => $tab): ?>
            <?php $isActive = $active === $key; ?>
            <a
                href="<?= e($tab['href']) ?>"
                class="inline-flex min-h-12 items-center border-b-2 px-4 py-3 text-base font-semibold <?= $isActive
                    ? 'border-forest-700 text-forest-900'
                    : 'border-transparent text-stone-600 hover:border-stone-300 hover:text-forest-800' ?>"
                <?= $isActive ? 'aria-current="page"' : '' ?>
            ><?= e($tab['label']) ?></a>
        <?php endforeach; ?>
    </div>
</nav>
