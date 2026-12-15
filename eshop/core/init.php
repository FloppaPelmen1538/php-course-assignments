<?php
declare(strict_types=1);

const CORE_DIR = __DIR__ . '/';
const APP_DIR = __DIR__ . '/../app/';
const ADMIN_DIR = APP_DIR . 'admin/';

require_once CORE_DIR . 'http.php';

spl_autoload_register(static function (string $class): void {
    $file = CORE_DIR . $class . '.class.php';
    if (is_file($file)) {
        require_once $file;
    }
});

define('DB', [
    'HOST' => getenv('ESHOP_DB_HOST') ?: '127.0.0.1',
    'PORT' => getenv('ESHOP_DB_PORT') ?: '3306',
    'USER' => getenv('ESHOP_DB_USER') ?: 'root',
    'PASS' => getenv('ESHOP_DB_PASS') !== false ? getenv('ESHOP_DB_PASS') : '',
    'NAME' => 'eshop',
]);

Eshop::init(DB);

if (PHP_SAPI !== 'cli') {
    Basket::init();
    ini_set('session.use_strict_mode', '1');
    session_name('ESHOPSESSID');
    session_start([
        'cookie_httponly' => true,
        'cookie_samesite' => 'Lax',
        'cookie_secure' => isHttps(),
    ]);

    if (str_starts_with($route, '/admin') && !Eshop::isAdmin()) {
        redirect('/enter.php');
    }
}
