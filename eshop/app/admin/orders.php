<?php $orders = Eshop::getOrders(); ?>
<h1>Поступившие заказы:</h1>
<a href="/admin">Назад в админку</a>
<?php if (!$orders->valid()): ?>
<p>Заказов пока нет.</p>
<?php endif; ?>
<?php foreach ($orders as $order): ?>
<hr>
<h2>Заказ номер: <?= escape($order->id) ?></h2>
<p><b>Заказчик</b>: <?= escape($order->customer) ?></p>
<p><b>Email</b>: <?= escape($order->email) ?></p>
<p><b>Телефон</b>: <?= escape($order->phone) ?></p>
<p><b>Адрес доставки</b>: <?= escape($order->address) ?></p>
<p><b>Дата размещения заказа</b>: <?= escape($order->created ?? '') ?></p>

<h3>Купленные товары:</h3>
<table>
<tr>
	<th>N п/п</th>
	<th>Название</th>
	<th>Автор</th>
	<th>Год издания</th>
	<th>Цена, руб.</th>
	<th>Количество</th>
</tr>
<?php foreach ($order->items as $position => $item): ?>
<tr>
    <td><?= $position + 1 ?></td>
    <td><?= escape($item->title) ?></td>
    <td><?= escape($item->author) ?></td>
    <td><?= $item->pubyear ?></td>
    <td><?= escape(str_replace('.', ',', $item->price)) ?></td>
    <td><?= $item->quantity ?></td>
</tr>
<?php endforeach; ?>
</table>
<p>Всего товаров в заказе на сумму: <?= formatTotal($order->items) ?> руб.</p>
<?php endforeach; ?>
