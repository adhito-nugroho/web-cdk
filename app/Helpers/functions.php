<?php

declare(strict_types=1);

use App\Core\Config;
use App\Core\Env;
use App\Core\View;

function env(string $key, mixed $default = null): mixed
{
    return Env::get($key, $default);
}

function config(string $key, mixed $default = null): mixed
{
    return Config::get($key, $default);
}

/**
 * Escape output sesuai konteks HTML.
 */
function e(mixed $value): string
{
    return htmlspecialchars((string) ($value ?? ''), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/**
 * Membentuk URL absolut berdasarkan APP_URL. URL absolut yang sudah lengkap
 * dikembalikan apa adanya.
 */
function url(string $path = ''): string
{
    if (preg_match('#^https?://#i', $path) === 1) {
        return $path;
    }

    $base = rtrim((string) config('app.url', ''), '/');

    if ($base === '') {
        $scheme = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
        $host = (string) ($_SERVER['HTTP_HOST'] ?? 'localhost');
        $scriptDirectory = str_replace('\\', '/', dirname((string) ($_SERVER['SCRIPT_NAME'] ?? '/')));
        $scriptDirectory = (string) preg_replace('#/public$#', '', $scriptDirectory);
        if ($scriptDirectory === '/' || $scriptDirectory === '.' || $scriptDirectory === '') {
            $scriptDirectory = '';
        }
        $base = $scheme . '://' . $host . $scriptDirectory;
    }

    if ($path === '' || $path === '/') {
        return $base . '/';
    }

    return $base . '/' . ltrim($path, '/');
}

/**
 * Membentuk URL dengan query string yang aman. Nilai null atau string kosong
 * tidak disertakan agar URL tetap bersih.
 *
 * @param array<string, mixed> $params
 */
function url_dengan_query(string $path, array $params = []): string
{
    $filtered = [];

    foreach ($params as $key => $value) {
        if ($value === null) {
            continue;
        }

        if (is_string($value) && $value === '') {
            continue;
        }

        $filtered[(string) $key] = $value;
    }

    $url = url($path);

    if ($filtered === []) {
        return $url;
    }

    return $url . '?' . http_build_query($filtered, '', '&', PHP_QUERY_RFC3986);
}

/**
 * Membaca nomor halaman dari query string dan mengembalikan bilangan bulat
 * minimal 1. Nilai tidak valid atau berbentuk array dianggap halaman 1.
 */
function halaman_valid(mixed $value, int $max = 100000): int
{
    if (is_int($value)) {
        $page = $value;
    } elseif (is_string($value)) {
        $validated = filter_var(trim($value), FILTER_VALIDATE_INT);
        $page = $validated === false ? 1 : $validated;
    } else {
        $page = 1;
    }

    return max(1, min((int) $page, max(1, $max)));
}

/**
 * Memecah teks menjadi paragraf berdasarkan baris kosong. Hasil tetap berupa
 * teks biasa dan wajib di-escape saat ditampilkan.
 *
 * @return array<int, string>
 */
function paragraf_teks(?string $text): array
{
    $text = str_replace(["\r\n", "\r"], "\n", trim((string) $text));

    if ($text === '') {
        return [];
    }

    $parts = preg_split("/\n[ \t]*\n+/", $text);
    if ($parts === false) {
        return [$text];
    }

    $paragraphs = [];
    foreach ($parts as $part) {
        $part = trim($part);
        if ($part !== '') {
            $paragraphs[] = $part;
        }
    }

    return $paragraphs;
}

/**
 * Memecah teks menjadi daftar baris tidak kosong. Dipakai untuk uraian tugas
 * yang disimpan satu butir per baris.
 *
 * @return array<int, string>
 */
function daftar_baris(?string $text): array
{
    $text = str_replace(["\r\n", "\r"], "\n", trim((string) $text));

    if ($text === '') {
        return [];
    }

    $lines = [];
    foreach (explode("\n", $text) as $line) {
        $line = trim($line);
        if ($line !== '') {
            $lines[] = $line;
        }
    }

    return $lines;
}

/**
 * URL aset statis dengan penanda versi berdasarkan waktu ubah berkas.
 */
function asset(string $path): string
{
    $relative = ltrim($path, '/');
    $file = PUBLIC_PATH . '/' . $relative;
    $url = url($relative);

    if (is_file($file)) {
        $url .= '?v=' . filemtime($file);
    }

    return $url;
}

function partial(string $view, array $data = []): void
{
    View::partial($view, $data);
}

function tersedia(mixed $value): bool
{
    return $value !== null && trim((string) $value) !== '';
}

function nilai_atau_belum(mixed $value): string
{
    return tersedia($value) ? (string) $value : 'Data belum tersedia';
}

/**
 * Format tanggal absolut Indonesia, misalnya "Senin, 16 Februari 2026".
 * Tidak pernah menghasilkan tanggal relatif.
 */
function format_tanggal(?string $date, string $fallback = 'Data belum tersedia'): string
{
    if (!tersedia($date)) {
        return $fallback;
    }

    $timezone = new DateTimeZone((string) config('app.timezone', 'Asia/Jakarta'));

    try {
        $value = new DateTimeImmutable((string) $date, $timezone);
    } catch (Throwable) {
        return $fallback;
    }

    if (class_exists(IntlDateFormatter::class)) {
        $formatter = new IntlDateFormatter(
            'id_ID',
            IntlDateFormatter::NONE,
            IntlDateFormatter::NONE,
            $timezone->getName(),
            IntlDateFormatter::GREGORIAN,
            'EEEE, d MMMM yyyy'
        );

        $formatted = $formatter->format($value);
        if (is_string($formatted) && $formatted !== '') {
            return $formatted;
        }
    }

    $days = [
        'Sunday' => 'Minggu',
        'Monday' => 'Senin',
        'Tuesday' => 'Selasa',
        'Wednesday' => 'Rabu',
        'Thursday' => 'Kamis',
        'Friday' => 'Jumat',
        'Saturday' => 'Sabtu',
    ];
    $months = [
        1 => 'Januari',
        2 => 'Februari',
        3 => 'Maret',
        4 => 'April',
        5 => 'Mei',
        6 => 'Juni',
        7 => 'Juli',
        8 => 'Agustus',
        9 => 'September',
        10 => 'Oktober',
        11 => 'November',
        12 => 'Desember',
    ];

    return sprintf(
        '%s, %d %s %d',
        $days[$value->format('l')] ?? $value->format('l'),
        (int) $value->format('j'),
        $months[(int) $value->format('n')] ?? $value->format('n'),
        (int) $value->format('Y')
    );
}

/**
 * Format angka Indonesia. Jumlah desimal mengikuti nilai asli bila tidak
 * ditentukan, dengan pemisah ribuan titik dan desimal koma.
 */
function format_angka(mixed $value, ?int $decimals = null, string $fallback = 'Data belum tersedia'): string
{
    if (!tersedia($value) || !is_numeric($value)) {
        return $fallback;
    }

    $number = (float) $value;

    if ($decimals === null) {
        $string = (string) $value;
        $decimals = 0;

        if (str_contains($string, '.')) {
            $fraction = rtrim(substr($string, strpos($string, '.') + 1), '0');
            $decimals = strlen($fraction);
        }

        $decimals = min($decimals, 4);
    }

    return number_format($number, $decimals, ',', '.');
}

/**
 * Ukuran dokumen dalam MB dengan satu angka desimal, misalnya "3,6 MB".
 */
function format_ukuran_file(mixed $bytes, string $fallback = 'Data belum tersedia'): string
{
    if (!tersedia($bytes) || !is_numeric($bytes) || (int) $bytes <= 0) {
        return $fallback;
    }

    return number_format(((int) $bytes) / 1048576, 1, ',', '.') . ' MB';
}

/**
 * Memotong ringkasan pada akhir kalimat bila memungkinkan.
 */
function ringkasan_teks(?string $text, int $limit = 180): string
{
    $text = trim(strip_tags((string) $text));

    if ($text === '') {
        return '';
    }

    if (mb_strlen($text) <= $limit) {
        return $text;
    }

    $cut = mb_substr($text, 0, $limit);
    $sentenceEnd = max(
        (int) mb_strrpos($cut, '.'),
        (int) mb_strrpos($cut, '!'),
        (int) mb_strrpos($cut, '?')
    );

    if ($sentenceEnd > (int) ($limit * 0.5)) {
        return mb_substr($text, 0, $sentenceEnd + 1);
    }

    $lastSpace = mb_strrpos($cut, ' ');
    if ($lastSpace !== false) {
        $cut = mb_substr($cut, 0, $lastSpace);
    }

    return rtrim($cut, " \t\n\r\0\x0B,.;:") . '…';
}

/**
 * Menentukan warna teks yang kontras terhadap warna latar kategori.
 */
function warna_teks_kontras(?string $hex): string
{
    if ($hex === null || preg_match('/^#[0-9a-fA-F]{6}$/', $hex) !== 1) {
        return '#ffffff';
    }

    $red = hexdec(substr($hex, 1, 2));
    $green = hexdec(substr($hex, 3, 2));
    $blue = hexdec(substr($hex, 5, 2));

    $luminance = (0.299 * $red + 0.587 * $green + 0.114 * $blue) / 255;

    return $luminance > 0.6 ? '#1c1917' : '#ffffff';
}
