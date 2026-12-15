<?php $items = iterator_to_array(Eshop::getItemsFromCatalog()); ?>
<h1>Каталог товаров</h1>
<p class="admin"><a href="/admin">Админка</a></p>
<p>Товаров в <a href="/basket">корзине</a>: <?= array_sum(Basket::items()) ?></p>
<table>
<tr>
	<th>Название</th>
	<th>Автор</th>
	<th>Год издания</th>
	<th>Цена, руб.</th>
	<th>В корзину</th>
</tr>
<?php foreach ($items as $item): ?>
<tr>
    <td><?= escape($item->title) ?></td>
    <td><?= escape($item->author) ?></td>
    <td><?= $item->pubyear ?></td>
    <td><?= escape(str_replace('.', ',', $item->price)) ?></td>
    <td>
        <form action="/add_item_to_basket" method="post">
            <?php csrfField(); ?>
            <input type="hidden" name="item_id" value="<?= $item->id ?>">
            <button type="submit">Добавить</button>
        </form>
    </td>
</tr>
<?php endforeach; ?>
<?php if ($items === []): ?>
<tr><td colspan="5">В каталоге пока нет книг.</td></tr>
<?php endif; ?>
</table>
