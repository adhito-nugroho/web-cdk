<?php

declare(strict_types=1);

require dirname(__DIR__) . '/app/bootstrap.php';

use App\Controllers\ErrorController;
use App\Core\Logger;
use App\Core\Router;

error_reporting(E_ALL);
ini_set('display_errors', (bool) config('app.debug', false) ? '1' : '0');

header('Content-Type: text/html; charset=UTF-8');
header('X-Content-Type-Options: nosniff');
header('X-Frame-Options: SAMEORIGIN');
header('Referrer-Policy: strict-origin-when-cross-origin');
header('Permissions-Policy: geolocation=(), microphone=(), camera=()');

$router = new Router((string) config('app.url', ''));
$router->setNotFoundHandler([ErrorController::class, 'notFound']);

require BASE_PATH . '/routes/web.php';

try {
    $router->dispatch();
} catch (Throwable $exception) {
    Logger::error($exception->getMessage(), [
        'file' => $exception->getFile(),
        'line' => $exception->getLine(),
        'trace' => $exception->getTraceAsString(),
    ]);

    (new ErrorController())->serverError($exception);
}
