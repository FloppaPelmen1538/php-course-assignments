<?php
declare(strict_types=1);

ini_set('session.use_strict_mode', '1');
session_start([
    'cookie_httponly' => true,
    'cookie_samesite' => 'Lax',
    'cookie_secure' => (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
        || ($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https',
]);

$result = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = $_POST['challenge'] ?? null;
    $answer = $_POST['answer'] ?? null;
    $expected = null;
    if (is_string($id)) {
        $expected = $_SESSION['challenges'][$id] ?? null;
        unset($_SESSION['challenges'][$id]);
    }

    $result = is_string($answer) && is_string($expected) && hash_equals($expected, trim($answer))
        ? 'Правильно'
        : 'Неправильно';
}

$challenge = bin2hex(random_bytes(16));
$_SESSION['challenges'] ??= [];
$_SESSION['challenges'] = array_slice($_SESSION['challenges'], -9, null, true);
$_SESSION['challenges'][$challenge] = null;
session_write_close();
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Регистрация</title>
</head>
<body>
    <h1>Регистрация</h1>
    <img src="image.php?id=<?= $challenge ?>" width="210" height="39" alt="Проверочная строка из пяти символов">
    <form method="post">
        <input type="hidden" name="challenge" value="<?= $challenge ?>">
        <label for="answer">Введите строку</label>
        <input id="answer" name="answer" type="text" size="8" maxlength="5" autocomplete="off" required>
        <br>
        <button type="submit">OK</button>
    </form>
    <?php if ($result !== null): ?>
        <p role="status"><?= $result ?></p>
    <?php endif; ?>
</body>
</html>
