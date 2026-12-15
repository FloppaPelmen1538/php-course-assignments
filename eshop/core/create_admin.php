<?php
declare(strict_types=1);

if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}

if ($argc !== 3) {
    fwrite(STDERR, "Использование: php create_admin.php ЛОГИН EMAIL. Пароль передайте через stdin.\n");
    exit(1);
}

$password = fgets(STDIN);
if ($password === false) {
    fwrite(STDERR, "Не указан пароль.\n");
    exit(1);
}

try {
    require_once __DIR__ . '/init.php';
    $user = new User($argv[1], rtrim($password, "\r\n"), $argv[2]);
    if (Eshop::userCheck($user)) {
        throw new DomainException('Пользователь с таким логином уже существует.');
    }
    Eshop::userAdd($user);
    echo "Администратор создан.\n";
} catch (DomainException $error) {
    fwrite(STDERR, $error->getMessage() . PHP_EOL);
    exit(1);
} catch (PDOException $error) {
    error_log((string) $error);
    fwrite(STDERR, "Ошибка базы данных. Проверьте подключение и импорт core/eshop.sql.\n");
    exit(1);
}
