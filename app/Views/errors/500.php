<section class="bg-stone-50 py-20 sm:py-28">
    <div class="mx-auto max-w-3xl px-4 text-center sm:px-6 lg:px-8">
        <p class="text-sm font-bold uppercase tracking-[0.2em] text-forest-600">Kesalahan 500</p>
        <h1 class="mt-4 text-4xl font-bold tracking-tight text-stone-900 sm:text-5xl">Terjadi kesalahan</h1>
        <p class="mt-4 text-lg leading-relaxed text-stone-700">
            Halaman belum dapat ditampilkan saat ini. Silakan coba kembali beberapa saat lagi. Jika masalah
            berlanjut, sampaikan kepada pengelola website melalui kanal kontak resmi.
        </p>

        <?php if (tersedia($debugMessage ?? null)): ?>
            <div class="mt-6 rounded-xl border border-red-200 bg-red-50 p-4 text-left">
                <p class="text-sm font-bold text-red-800">Detail pengembangan</p>
                <p class="mt-1 break-words text-sm text-red-700"><?= e($debugMessage) ?></p>
            </div>
        <?php endif; ?>

        <div class="mt-8">
            <a href="<?= e(url('/')) ?>" class="btn btn-primary">Kembali ke beranda</a>
        </div>
    </div>
</section>
