<?php
declare(strict_types=1);

requirePost('/catalog');
$id = Cleaner::uint($_POST['item_id'] ?? null);
if ($id === null) {
    showMessage('Укажите книгу из каталога.', 422, '/catalog');
}

try {
    Eshop::addItemToBasket($id);
} catch (DomainException $error) {
    showMessage($error->getMessage(), 422, '/catalog');
}
redirect('/catalog');
