<?php

declare(strict_types=1);

/*
 * Skrip sekali pakai untuk menyiapkan aset logo dari berkas resmi yang sudah
 * tersedia di lingkungan pengembang. Jalankan manual, bukan bagian dari runtime.
 *
 * php scripts/prepare-logo.php <berkas-sumber.png>
 */

if (PHP_SAPI !== 'cli') {
    exit(1);
}

$source = $argv[1] ?? null;

if ($source === null || !is_file($source)) {
    fwrite(STDERR, "Sumber logo tidak ditemukan.\n");
    fwrite(STDERR, "Pemakaian: php scripts/prepare-logo.php <berkas-sumber.png>\n");
    exit(1);
}

$image = imagecreatefrompng($source);
if ($image === false) {
    fwrite(STDERR, "Berkas sumber bukan PNG yang valid.\n");
    exit(1);
}

$targetWidth = (int) imagesx($image);
$targetHeight = (int) imagesy($image);

if ($targetWidth < 1 || $targetHeight < 1) {
    fwrite(STDERR, "Dimensi logo tidak valid.\n");
    exit(1);
}

$outputHeight = 400;
$outputWidth = (int) round($targetWidth * ($outputHeight / $targetHeight));

$logo = imagecreatetruecolor($outputWidth, $outputHeight);
imagealphablending($logo, false);
imagesavealpha($logo, true);
$transparent = imagecolorallocatealpha($logo, 0, 0, 0, 127);
imagefilledrectangle($logo, 0, 0, $outputWidth, $outputHeight, $transparent);
imagecopyresampled($logo, $image, 0, 0, 0, 0, $outputWidth, $outputHeight, $targetWidth, $targetHeight);

$logoPath = dirname(__DIR__) . '/public/assets/img/logo-jawa-timur.png';
imagepng($logo, $logoPath, 9);

$iconSize = 64;
$iconLogoHeight = 58;
$iconLogoWidth = (int) round($targetWidth * ($iconLogoHeight / $targetHeight));
$icon = imagecreatetruecolor($iconSize, $iconSize);
imagealphablending($icon, false);
imagesavealpha($icon, true);
$iconTransparent = imagecolorallocatealpha($icon, 0, 0, 0, 127);
imagefilledrectangle($icon, 0, 0, $iconSize, $iconSize, $iconTransparent);
imagecopyresampled(
    $icon,
    $image,
    (int) (($iconSize - $iconLogoWidth) / 2),
    (int) (($iconSize - $iconLogoHeight) / 2),
    0,
    0,
    $iconLogoWidth,
    $iconLogoHeight,
    $targetWidth,
    $targetHeight
);

$iconPath = dirname(__DIR__) . '/public/assets/img/favicon.png';
imagepng($icon, $iconPath, 9);

imagedestroy($image);
imagedestroy($logo);
imagedestroy($icon);

fwrite(STDOUT, "Logo disiapkan:\n");
fwrite(STDOUT, "  {$logoPath}\n");
fwrite(STDOUT, "  {$iconPath}\n");
