<?php
declare(strict_types=1);

function isHttps(): bool
{
    return (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
        || ($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https';
}

function escape(string|int $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function redirect(string $location): never
{
    header('Location: ' . $location, true, 303);
    exit;
}

function showMessage(string $message, int $status, string $returnTo): never
{
    http_response_code($status);
    require APP_DIR . '__header.php';
    echo '<p role="status">' . escape($message) . '</p>';
    echo '<p><a href="' . escape($returnTo) . '">Назад</a></p>';
    require APP_DIR . '__footer.php';
    exit;
}

function csrfField(): void
{
    $_SESSION['csrf'] ??= bin2hex(random_bytes(32));
    echo '<input type="hidden" name="csrf" value="' . escape($_SESSION['csrf']) . '">';
}

function requirePost(string $returnTo): void
{
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        header('Allow: POST');
        showMessage('Отправьте данные через форму.', 405, $returnTo);
    }

    $token = $_POST['csrf'] ?? null;
    if (!is_string($token) || !isset($_SESSION['csrf']) || !hash_equals($_SESSION['csrf'], $token)) {
        showMessage('Форма устарела. Откройте её заново.', 403, $returnTo);
    }
}

/** @param list<Book> $items */
function formatTotal(array $items): string
{
    $kopecks = 0;
    foreach ($items as $item) {
        $kopecks += $item->lineTotalInKopecks();
    }
    return intdiv($kopecks, 100) . ',' . str_pad((string) ($kopecks % 100), 2, '0', STR_PAD_LEFT);
}
