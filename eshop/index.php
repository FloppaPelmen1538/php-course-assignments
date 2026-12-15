<?php
declare(strict_types=1);

$path = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH);
if (PHP_SAPI === 'cli-server' && $path === '/css/style.css') {
    return false;
}
$route = preg_replace('/\.php\z/', '', rtrim(is_string($path) ? $path : '/', '/'));

require_once __DIR__ . '/core/http.php';
ob_start();
try {
    require_once __DIR__ . '/core/init.php';
    require APP_DIR . '__router.php';
    ob_end_flush();
} catch (Throwable $error) {
    ob_end_clean();
    error_log((string) $error);
    showMessage('Не удалось выполнить запрос. Попробуйте позже.', 500, '/catalog');
}
