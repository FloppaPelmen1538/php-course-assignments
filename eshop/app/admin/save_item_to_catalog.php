<?php
declare(strict_types=1);

const CATALOG_FORM = '/admin/add_item_to_catalog';

requirePost(CATALOG_FORM);
$title = Cleaner::str($_POST['title'] ?? null);
$author = Cleaner::str($_POST['author'] ?? null);
$year = Cleaner::uint($_POST['pubyear'] ?? null, 9999);
$price = str_replace(',', '.', Cleaner::str($_POST['price'] ?? null));

if (!Cleaner::validText($title, 255) || !Cleaner::validText($author, 255)
    || $year === null || preg_match('/\A[0-9]{1,8}(?:\.[0-9]{1,2})?\z/', $price) !== 1) {
    showMessage('Проверьте название, автора, год издания и цену.', 422, CATALOG_FORM);
}

try {
    Eshop::addItemToCatalog(new Book($title, $author, $price, $year));
} catch (PDOException $error) {
    error_log((string) $error);
    showMessage('Не удалось добавить книгу.', 500, CATALOG_FORM);
}

$_SESSION['catalog_notice'] = 'Книга добавлена в каталог.';
redirect(CATALOG_FORM);
