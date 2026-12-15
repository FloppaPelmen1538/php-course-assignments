CREATE DATABASE IF NOT EXISTS eshop CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE eshop;

CREATE TABLE IF NOT EXISTS catalog (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    author VARCHAR(255) NOT NULL,
    price DECIMAL(10, 2) UNSIGNED NOT NULL,
    pubyear SMALLINT UNSIGNED NOT NULL
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS orders (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    order_id CHAR(32) CHARACTER SET ascii COLLATE ascii_bin NOT NULL UNIQUE,
    customer VARCHAR(255) NOT NULL,
    email VARCHAR(254) NOT NULL,
    phone VARCHAR(50) NOT NULL,
    address VARCHAR(255) NOT NULL,
    created TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS ordered_items (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    order_id CHAR(32) CHARACTER SET ascii COLLATE ascii_bin NOT NULL,
    item_id INT UNSIGNED NOT NULL,
    quantity SMALLINT UNSIGNED NOT NULL,
    UNIQUE (order_id, item_id),
    FOREIGN KEY (order_id) REFERENCES orders(order_id),
    FOREIGN KEY (item_id) REFERENCES catalog(id),
    CHECK (quantity > 0)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS admins (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    login VARCHAR(64) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    email VARCHAR(254) NOT NULL,
    created TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

DROP PROCEDURE IF EXISTS spAddItemToCatalog;
DROP PROCEDURE IF EXISTS spGetCatalog;
DROP PROCEDURE IF EXISTS spGetItemsForBasket;
DROP PROCEDURE IF EXISTS spSaveOrder;
DROP PROCEDURE IF EXISTS spSaveOrderedItems;
DROP PROCEDURE IF EXISTS spGetOrders;
DROP PROCEDURE IF EXISTS spGetOrderedItems;
DROP PROCEDURE IF EXISTS spSaveAdmin;
DROP PROCEDURE IF EXISTS spGetAdmin;

DELIMITER //

CREATE PROCEDURE spAddItemToCatalog(
    IN p_title VARCHAR(255), IN p_author VARCHAR(255),
    IN p_price DECIMAL(10, 2), IN p_pubyear SMALLINT UNSIGNED
)
BEGIN
    INSERT INTO catalog (title, author, price, pubyear)
    VALUES (p_title, p_author, p_price, p_pubyear);
END//

CREATE PROCEDURE spGetCatalog()
BEGIN
    SELECT id, title, author, price, pubyear FROM catalog ORDER BY id;
END//

CREATE PROCEDURE spGetItemsForBasket(IN p_items JSON)
BEGIN
    SELECT c.id, c.title, c.author, c.price, c.pubyear, b.quantity
    FROM JSON_TABLE(p_items, '$[*]' COLUMNS (
        item_id INT UNSIGNED PATH '$.item_id',
        quantity SMALLINT UNSIGNED PATH '$.quantity'
    )) AS b
    JOIN catalog AS c ON c.id = b.item_id
    ORDER BY c.id;
END//

CREATE PROCEDURE spSaveOrder(
    IN p_order_id CHAR(32), IN p_customer VARCHAR(255), IN p_email VARCHAR(254),
    IN p_phone VARCHAR(50), IN p_address VARCHAR(255)
)
BEGIN
    INSERT INTO orders (order_id, customer, email, phone, address)
    VALUES (p_order_id, p_customer, p_email, p_phone, p_address);
END//

CREATE PROCEDURE spSaveOrderedItems(
    IN p_order_id CHAR(32), IN p_item_id INT UNSIGNED, IN p_quantity SMALLINT UNSIGNED
)
BEGIN
    INSERT INTO ordered_items (order_id, item_id, quantity)
    VALUES (p_order_id, p_item_id, p_quantity);
END//

CREATE PROCEDURE spGetOrders()
BEGIN
    SELECT order_id, customer, email, phone, address, created FROM orders ORDER BY id DESC;
END//

CREATE PROCEDURE spGetOrderedItems(IN p_order_id CHAR(32))
BEGIN
    SELECT c.id, c.title, c.author, c.price, c.pubyear, i.quantity
    FROM ordered_items AS i
    JOIN catalog AS c ON c.id = i.item_id
    WHERE i.order_id = p_order_id
    ORDER BY i.id;
END//

CREATE PROCEDURE spSaveAdmin(IN p_login VARCHAR(64), IN p_password VARCHAR(255), IN p_email VARCHAR(254))
BEGIN
    INSERT INTO admins (login, password, email) VALUES (p_login, p_password, p_email);
END//

CREATE PROCEDURE spGetAdmin(IN p_login VARCHAR(64))
BEGIN
    SELECT id, login, password, email, created FROM admins WHERE login = p_login;
END//

DELIMITER ;
