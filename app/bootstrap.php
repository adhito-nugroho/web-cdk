<?php

declare(strict_types=1);

define('BASE_PATH', dirname(__DIR__));
define('APP_PATH', BASE_PATH . '/app');
define('CONFIG_PATH', BASE_PATH . '/config');
define('PUBLIC_PATH', BASE_PATH . '/public');
define('STORAGE_PATH', BASE_PATH . '/storage');
define('VIEW_PATH', APP_PATH . '/Views');

require APP_PATH . '/Core/Env.php';
require APP_PATH . '/Core/Config.php';

spl_autoload_register(static function (string $class): void {
    $prefix = 'App\\';
    if (!str_starts_with($class, $prefix)) {
        return;
    }

    $relative = substr($class, strlen($prefix));
    $file = APP_PATH . '/' . str_replace('\\', '/', $relative) . '.php';

    if (is_file($file)) {
        require $file;
    }
});

\App\Core\Env::load(BASE_PATH . '/.env');

require APP_PATH . '/Helpers/functions.php';

\App\Core\Config::load(CONFIG_PATH);

date_default_timezone_set((string) \App\Core\Config::get('app.timezone', 'Asia/Jakarta'));
