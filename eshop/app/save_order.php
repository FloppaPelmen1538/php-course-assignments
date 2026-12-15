<?php
declare(strict_types=1);

requirePost('/create_order');
$customer = Cleaner::str($_POST['customer'] ?? null);
$email = Cleaner::str($_POST['email'] ?? null);
$phone = Cleaner::str($_POST['phone'] ?? null);
$address = Cleaner::str($_POST['address'] ?? null);
$id = $_POST['order_id'] ?? null;

if (!Cleaner::validText($customer, 255) || !Cleaner::validText($address, 255)
    || !Cleaner::validText($phone, 50) || preg_match('/[0-9]/', $phone) !== 1
    || strlen($email) > 254 || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    showMessage('Проверьте имя, email, телефон и адрес доставки.', 422, '/create_order');
}

$items = Eshop::getItemsFromBasket();
if (!is_string($id) || $id !== Basket::orderId() || $items === []) {
    showMessage('Корзина изменилась. Пожалуйста, оформите заказ заново.', 409, '/basket');
}

try {
    Eshop::saveOrder(new Order($customer, $email, $phone, $address, $id, items: $items));
} catch (DomainException $error) {
    showMessage($error->getMessage(), 409, '/basket');
}

$_SESSION['placed_order'] = $id;
redirect('/order_saved');
