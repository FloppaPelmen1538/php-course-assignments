<?php
declare(strict_types=1);

requirePost('/enter.php');
$login = Cleaner::str($_POST['login'] ?? null);
$password = $_POST['password'] ?? null;
$user = null;

if (User::validLogin($login) && is_string($password) && User::validPassword($password)) {
    try {
        $user = Eshop::userGet(new User($login));
    } catch (OutOfBoundsException) {
        // Используем то же сообщение, что при неверном пароле.
    }
}

if ($user === null || !password_verify($password, $user->password)) {
    showMessage('Неверный логин или пароль.', 401, '/enter.php');
}

Eshop::logIn($user);
redirect('/admin');
