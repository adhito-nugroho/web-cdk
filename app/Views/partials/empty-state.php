<?php
$tone = $tone ?? 'light';
$title = $title ?? 'Data belum tersedia';
$message = $message ?? 'Informasi akan ditampilkan setelah tersedia dan diverifikasi.';

$containerClass = $tone === 'dark'
    ? 'border-white/20 bg-white/5 text-forest-100'
    : 'border-stone-300 bg-white text-stone-700';
$titleClass = $tone === 'dark' ? 'text-white' : 'text-stone-900';
$iconClass = $tone === 'dark' ? 'text-forest-300' : 'text-forest-500';
$messageClass = $tone === 'dark' ? 'text-forest-200' : 'text-stone-600';
?>
<div class="rounded-2xl border border-dashed px-6 py-10 text-center <?= $containerClass ?>">
    <svg class="mx-auto h-10 w-10 <?= $iconClass ?>" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" aria-hidden="true">
        <path stroke-linecap="round" stroke-linejoin="round" d="M4 7.5A2.5 2.5 0 016.5 5h11A2.5 2.5 0 0120 7.5v9a2.5 2.5 0 01-2.5 2.5h-11A2.5 2.5 0 014 16.5v-9z" />
        <path stroke-linecap="round" stroke-linejoin="round" d="M8 10h8M8 13.5h5" />
    </svg>
    <p class="mt-3 text-lg font-bold <?= $titleClass ?>"><?= e($title) ?></p>
    <p class="mx-auto mt-1 max-w-xl text-base <?= $messageClass ?>"><?= e($message) ?></p>
</div>
