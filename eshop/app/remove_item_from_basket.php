<?php
declare(strict_types=1);

requirePost('/basket');
$id = Cleaner::uint($_POST['item_id'] ?? null);
if ($id === null) {
    showMessage('Укажите книгу из корзины.', 422, '/basket');
}

Eshop::removeItemFromBasket($id);
redirect('/basket');
