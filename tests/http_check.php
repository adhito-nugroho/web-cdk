<?php

declare(strict_types=1);

require dirname(__DIR__) . '/app/bootstrap.php';

$baseUrl = rtrim((string) ($argv[1] ?? config('app.url', 'http://localhost:8000/website')), '/');
$homeUrl = $baseUrl . '/';

/**
 * @return array{status: int, body: string, headers: array<string, string>}
 */
function http_get(string $url): array
{
    $context = stream_context_create([
        'http' => [
            'method' => 'GET',
            'ignore_errors' => true,
            'timeout' => 15,
            'header' => "User-Agent: CDK-Bojonegoro-Smoke-Test\r\n",
        ],
    ]);

    $body = @file_get_contents($url, false, $context);
    $headers = $http_response_header ?? [];
    $status = 0;

    if (isset($headers[0]) && preg_match('#HTTP/\S+\s+(\d{3})#', $headers[0], $match) === 1) {
        $status = (int) $match[1];
    }

    return [
        'status' => $status,
        'body' => $body === false ? '' : $body,
        'headers' => $headers,
    ];
}

$checks = [];
$failures = [];

$checks['beranda HTTP 200'] = static function () use ($homeUrl, &$homeBody): void {
    $response = http_get($homeUrl);
    $homeBody = $response['body'];

    if ($response['status'] !== 200) {
        throw new RuntimeException("Status {$response['status']}.");
    }
};

$checks['nama resmi tampil'] = static function () use (&$homeBody): void {
    if (!str_contains($homeBody, 'Cabang Dinas Kehutanan Wilayah Kabupaten Bojonegoro')) {
        throw new RuntimeException('Nama resmi tidak ditemukan pada beranda.');
    }
};

$checks['label data kosong tampil'] = static function () use (&$homeBody): void {
    if (!str_contains($homeBody, 'Data belum tersedia')) {
        throw new RuntimeException('Label "Data belum tersedia" tidak ditemukan.');
    }
};

$checks['halaman tidak ditemukan HTTP 404'] = static function () use ($baseUrl): void {
    $response = http_get($baseUrl . '/halaman-tidak-ada');
    if ($response['status'] !== 404) {
        throw new RuntimeException("Status {$response['status']}.");
    }
};

$checks['berkas .env tidak dapat diakses'] = static function () use ($baseUrl): void {
    $response = http_get($baseUrl . '/.env');
    if (!in_array($response['status'], [403, 404], true)) {
        throw new RuntimeException("Status {$response['status']}.");
    }
};

$checks['folder aplikasi tidak dapat diakses'] = static function () use ($baseUrl): void {
    $response = http_get($baseUrl . '/app/bootstrap.php');
    if (!in_array($response['status'], [403, 404], true)) {
        throw new RuntimeException("Status {$response['status']}.");
    }
};

$passed = 0;

foreach ($checks as $name => $check) {
    try {
        $check();
        $passed++;
        fwrite(STDOUT, "  OK       {$name}\n");
    } catch (Throwable $exception) {
        $failures[] = "{$name}: {$exception->getMessage()}";
        fwrite(STDERR, "  GAGAL    {$name}\n           {$exception->getMessage()}\n");
    }
}

fwrite(STDOUT, "\nHasil HTTP: {$passed} lulus, " . count($failures) . " gagal.\n");

if ($failures !== []) {
    exit(1);
}

exit(0);
