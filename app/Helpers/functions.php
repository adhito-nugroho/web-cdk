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
 * Membaca ID positif dari parameter route atau input. Mengembalikan null bila
 * nilai bukan bilangan bulat positif yang aman.
 */
function id_positif(mixed $value): ?int
{
    if (is_int($value)) {
        return $value > 0 ? $value : null;
    }

    if (!is_string($value)) {
        return null;
    }

    $value = trim($value);
    if ($value === '' || preg_match('/^[1-9][0-9]{0,17}$/', $value) !== 1) {
        return null;
    }

    $id = filter_var($value, FILTER_VALIDATE_INT);

    return $id === false ? null : (int) $id;
}

/**
 * Token CSRF untuk sesi admin saat ini. Token dibuat sekali per sesi dan
 * dirotasi setelah login/logout.
 */
function csrf_token(): string
{
    if (session_status() !== PHP_SESSION_ACTIVE) {
        \App\Services\AdminAuthService::startSession();
    }

    if (!isset($_SESSION['csrf_token']) || !is_string($_SESSION['csrf_token']) || strlen($_SESSION['csrf_token']) < 32) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }

    return $_SESSION['csrf_token'];
}

function csrf_field(): string
{
    return '<input type="hidden" name="_csrf" value="' . e(csrf_token()) . '">';
}

function csrf_valid(mixed $token): bool
{
    if (!is_string($token) || $token === '') {
        return false;
    }

    return hash_equals(csrf_token(), $token);
}

/**
 * Pesan kilat (flash) satu kali tampil pada sesi admin.
 */
function flash_set(string $type, string $message): void
{
    if (session_status() !== PHP_SESSION_ACTIVE) {
        \App\Services\AdminAuthService::startSession();
    }

    $items = $_SESSION['flash'] ?? [];
    if (!is_array($items)) {
        $items = [];
    }

    $items[] = ['type' => $type, 'message' => $message];
    $_SESSION['flash'] = $items;
}

/** @return array<int, array{type: string, message: string}> */
function flash_pull(): array
{
    if (session_status() !== PHP_SESSION_ACTIVE) {
        return [];
    }

    $items = $_SESSION['flash'] ?? [];
    unset($_SESSION['flash']);

    if (!is_array($items)) {
        return [];
    }

    $result = [];
    foreach ($items as $item) {
        if (!is_array($item) || !isset($item['message'])) {
            continue;
        }
        $result[] = [
            'type' => in_array($item['type'] ?? '', ['success', 'error', 'warning', 'info'], true)
                ? (string) $item['type']
                : 'info',
            'message' => (string) $item['message'],
        ];
    }

    return $result;
}

/**
 * Nilai untuk input datetime-local dari format database.
 */
function format_input_datetime(?string $value): string
{
    if (!tersedia($value)) {
        return '';
    }

    $timestamp = strtotime((string) $value);

    return $timestamp === false ? '' : date('Y-m-d\TH:i', $timestamp);
}

/**
 * Nilai untuk input date (Y-m-d) dari format database.
 */
function format_input_date(?string $value): string
{
    if (!tersedia($value)) {
        return '';
    }

    $timestamp = strtotime((string) $value);

    return $timestamp === false ? '' : date('Y-m-d', $timestamp);
}

/**
 * Membentuk slug URL yang aman dari teks judul/nama.
 */
function buat_slug(string $text, int $maxLength = 160): string
{
    $maxLength = max(1, $maxLength);
    $text = trim($text);

    if (function_exists('iconv')) {
        $transliterated = @iconv('UTF-8', 'ASCII//TRANSLIT//IGNORE', $text);
        if (is_string($transliterated) && trim($transliterated) !== '') {
            $text = $transliterated;
        }
    }

    $text = mb_strtolower($text, 'UTF-8');
    $text = preg_replace('/[^a-z0-9]+/u', '-', $text) ?? '';
    $text = trim($text, '-');

    if ($text === '') {
        $text = 'item';
    }

    if (mb_strlen($text) > $maxLength) {
        $text = rtrim(mb_substr($text, 0, $maxLength), '-');
        if ($text === '') {
            $text = 'item';
        }
    }

    return $text;
}

/**
 * Menghasilkan slug unik dengan menambahkan akhiran angka bila slug dasar
 * sudah dipakai. Callback menerima kandidat slug dan mengembalikan true bila
 * sudah ada di database.
 */
function slug_unik(string $base, callable $exists, int $maxLength = 190): string
{
    $maxLength = max(1, $maxLength);
    $base = buat_slug($base, $maxLength);

    if (!$exists($base)) {
        return $base;
    }

    for ($number = 2; $number <= 100000; $number++) {
        $suffix = '-' . $number;
        $prefix = rtrim(mb_substr($base, 0, max(1, $maxLength - strlen($suffix))), '-');
        if ($prefix === '') {
            $prefix = 'item';
        }

        $candidate = $prefix . $suffix;
        if (!$exists($candidate)) {
            return $candidate;
        }
    }

    return rtrim(mb_substr($base, 0, max(1, $maxLength - 9)), '-') . '-' . bin2hex(random_bytes(4));
}

/**
 * URL untuk berkas gambar. Berkas unggahan panel admin disimpan di luar
 * document root dan dilayani melalui endpoint media terkontrol; berkas aset
 * publik lain tetap memakai URL aset biasa.
 */
function media_url(?string $path): ?string
{
    if (!tersedia($path)) {
        return null;
    }

    $path = str_replace('\\', '/', trim((string) $path));

    if (str_starts_with($path, 'uploads/')) {
        $relative = substr($path, strlen('uploads/'));
        if ($relative === '' || preg_match('#(^|/)\.\.(/|$)#', $relative) === 1) {
            return null;
        }

        $segments = array_map('rawurlencode', explode('/', $relative));

        return url('/media/' . implode('/', $segments));
    }

    return asset($path);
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
