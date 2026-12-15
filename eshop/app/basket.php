<?php $items = Eshop::getItemsFromBasket(); ?>
<p>Вернуться в <a href="/catalog">каталог</a></p>
<h1>Ваша корзина</h1>
<table>
<tr>
	<th>N п/п</th>
	<th>Название</th>
	<th>Автор</th>
	<th>Год издания</th>
	<th>Цена, руб.</th>
	<th>Количество</th>
	<th>Удалить</th>
</tr>
<?php foreach ($items as $position => $item): ?>
<tr>
    <td><?= $position + 1 ?></td>
    <td><?= escape($item->title) ?></td>
    <td><?= escape($item->author) ?></td>
    <td><?= $item->pubyear ?></td>
    <td><?= escape(str_replace('.', ',', $item->price)) ?></td>
    <td><?= $item->quantity ?></td>
    <td>
        <form action="/remove_item_from_basket" method="post">
            <?php csrfField(); ?>
            <input type="hidden" name="item_id" value="<?= $item->id ?>">
            <button type="submit">Удалить</button>
        </form>
    </td>
</tr>
<?php endforeach; ?>
<?php if ($items === []): ?>
<tr><td colspan="7">Корзина пуста.</td></tr>
<?php endif; ?>
</table>

<p>Всего товаров в корзине на сумму: <?= formatTotal($items) ?> руб.</p>

<?php if ($items !== []): ?>
    <p><a href="/create_order">Оформить заказ</a></p>
<?php endif; ?>
