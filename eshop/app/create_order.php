<h1>Оформление заказа</h1>
<p>Вернуться в <a href="/basket">корзину</a></p>
<?php $items = Eshop::getItemsFromBasket(); ?>
<?php if ($items === []): ?>
    <p>Корзина пуста.</p>
<?php else: ?>
<p>Сумма заказа: <?= formatTotal($items) ?> руб.</p>
<form action="/save_order" method="post">
    <?php csrfField(); ?>
    <input type="hidden" name="order_id" value="<?= escape(Basket::orderId()) ?>">
    <div>
        <label for="customer">Заказчик:</label>
        <input id="customer" type="text" name="customer" size="50" maxlength="255" autocomplete="name" required>
    </div>
    <div>
        <label for="email">Email заказчика:</label>
        <input id="email" type="email" name="email" size="50" maxlength="254" autocomplete="email" required>
    </div>
    <div>
        <label for="phone">Телефон для связи:</label>
        <input id="phone" type="tel" name="phone" size="50" maxlength="50" autocomplete="tel" required>
    </div>
    <div>
        <label for="address">Адрес доставки:</label>
        <input id="address" type="text" name="address" size="50" maxlength="255" autocomplete="street-address" required>
    </div>
    <div>
        <button type="submit">Заказать</button>
    </div>
</form>
<?php endif; ?>
