<?php
declare(strict_types=1);

if ($route === '' || $route === '/index') {
    redirect('/catalog');
}
if ($route === '/order_saved' && !isset($_SESSION['placed_order'])) {
    redirect('/catalog');
}

$actions = [
    '/add_item_to_basket' => APP_DIR . 'add_item_to_basket.php',
    '/remove_item_from_basket' => APP_DIR . 'remove_item_from_basket.php',
    '/save_order' => APP_DIR . 'save_order.php',
    '/login' => APP_DIR . 'login.php',
    '/admin/save_item_to_catalog' => ADMIN_DIR . 'save_item_to_catalog.php',
    '/admin/save_user' => ADMIN_DIR . 'save_user.php',
    '/admin/logout' => ADMIN_DIR . 'logout.php',
];
if (isset($actions[$route])) {
    require $actions[$route];
    return;
}

$page = match ($route) {
    '/catalog' => APP_DIR . 'catalog.php',
    '/basket' => APP_DIR . 'basket.php',
    '/create_order' => APP_DIR . 'create_order.php',
    '/order_saved' => APP_DIR . 'order_saved.php',
    '/enter' => APP_DIR . 'enter.php',
    '/admin' => ADMIN_DIR . 'admin.php',
    '/admin/add_item_to_catalog' => ADMIN_DIR . 'add_item_to_catalog.php',
    '/admin/orders' => ADMIN_DIR . 'orders.php',
    '/admin/create_user' => ADMIN_DIR . 'create_user.php',
    default => APP_DIR . '404.php',
};
if ($page === APP_DIR . '404.php') {
    http_response_code(404);
}
require APP_DIR . '__header.php';
require $page;
require APP_DIR . '__footer.php';
