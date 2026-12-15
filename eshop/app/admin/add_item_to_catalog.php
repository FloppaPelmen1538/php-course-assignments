<h1>Добавить товар в каталог</h1>
<p><a href="/admin">Назад в админку</a></p>
<?php if (isset($_SESSION['catalog_notice'])): ?>
    <p role="status"><?= escape($_SESSION['catalog_notice']) ?></p>
    <?php unset($_SESSION['catalog_notice']); ?>
<?php endif; ?>
<form action="/admin/save_item_to_catalog" method="post">
    <?php csrfField(); ?>
    <div>
        <label for="title">Название:</label>
        <input id="title" type="text" name="title" size="50" maxlength="255" required>
    </div>
    <div>
        <label for="author">Автор:</label>
        <input id="author" type="text" name="author" size="50" maxlength="255" required>
    </div>
    <div>
        <label for="pubyear">Год издания:</label>
        <input id="pubyear" type="text" name="pubyear" size="50" inputmode="numeric" maxlength="4" required>
    </div>
    <div>
        <label for="price">Цена (руб.):</label>
        <input id="price" type="text" name="price" size="50" inputmode="decimal" maxlength="11" required>
    </div>
    <div>
        <button type="submit">Добавить</button>
    </div>
</form>
