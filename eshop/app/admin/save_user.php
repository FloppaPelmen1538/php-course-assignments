<?php
declare(strict_types=1);

const USER_FORM = '/admin/create_user';

requirePost(USER_FORM);
$login = Cleaner::str($_POST['login'] ?? null);
$email = Cleaner::str($_POST['email'] ?? null);
$password = $_POST['password'] ?? null;

try {
    Eshop::userAdd(new User($login, is_string($password) ? $password : '', $email));
} catch (DomainException $error) {
    showMessage($error->getMessage(), 422, USER_FORM);
}

$_SESSION['user_notice'] = 'Пользователь создан.';
redirect(USER_FORM);
