<section class="bg-stone-50 py-20 sm:py-28">
    <div class="mx-auto max-w-3xl px-4 text-center sm:px-6 lg:px-8">
        <p class="text-sm font-bold uppercase tracking-[0.2em] text-forest-600">Kesalahan 404</p>
        <h1 class="mt-4 text-4xl font-bold tracking-tight text-stone-900 sm:text-5xl">Halaman tidak ditemukan</h1>
        <p class="mt-4 text-lg leading-relaxed text-stone-700">
            <?= e($notFoundMessage ?? 'Alamat yang Anda buka tidak tersedia. Periksa kembali tautan atau kembali ke beranda untuk menemukan informasi yang diperlukan.') ?>
        </p>
        <div class="mt-8">
            <a href="<?= e(url('/')) ?>" class="btn btn-primary">Kembali ke beranda</a>
        </div>
    </div>
</section>
