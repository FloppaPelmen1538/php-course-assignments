<h1>Вход в админку</h1>
<p>Вернуться в <a href="/catalog">каталог</a></p>
<form action="/login.php" method="post">
    <?php csrfField(); ?>
    <div>
        <label for="login">Логин:</label>
        <input id="login" type="text" name="login" size="25" maxlength="64" autocomplete="username" required>
    </div>
    <div>
        <label for="password">Пароль:</label>
        <input id="password" type="password" name="password" size="25" autocomplete="current-password" required>
    </div>
    <div>
        <button type="submit">Войти</button>
    </div>
</form>
