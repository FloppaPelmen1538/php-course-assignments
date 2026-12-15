<h1>Добавить пользователя</h1>
<p><a href="/admin">Назад в админку</a></p>
<?php if (isset($_SESSION['user_notice'])): ?>
    <p role="status"><?= escape($_SESSION['user_notice']) ?></p>
    <?php unset($_SESSION['user_notice']); ?>
<?php endif; ?>
<form action="/admin/save_user" method="post">
    <?php csrfField(); ?>
    <div>
        <label for="login">Логин:</label>
        <input id="login" type="text" name="login" size="25" maxlength="64" pattern="[A-Za-z0-9_.\-]+" autocomplete="off" required>
    </div>
    <div>
        <label for="password">Пароль:</label>
        <input id="password" type="password" name="password" size="25" autocomplete="new-password" required>
    </div>
    <div>
        <label for="email">Email:</label>
        <input id="email" type="email" name="email" size="25" maxlength="254" required>
    </div>
    <div>
        <button type="submit">Создать</button>
    </div>
</form>
