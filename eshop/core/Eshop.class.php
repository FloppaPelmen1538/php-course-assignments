<?php
declare(strict_types=1);

final class Eshop
{
    private static PDO $db;

    /** @param array{HOST: string, PORT: string, USER: string, PASS: string, NAME: string} $settings */
    public static function init(array $settings): void
    {
        $dsn = "mysql:host={$settings['HOST']};port={$settings['PORT']};dbname={$settings['NAME']};charset=utf8mb4";
        self::$db = new PDO($dsn, $settings['USER'], $settings['PASS'], [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]);
    }

    public static function addItemToCatalog(Book $book): void
    {
        self::call('CALL spAddItemToCatalog(?, ?, ?, ?)', [$book->title, $book->author, $book->price, $book->pubyear]);
    }

    public static function getItemsFromCatalog(): Iterator
    {
        return new ArrayIterator(array_map(Book::fromRow(...), self::call('CALL spGetCatalog()')));
    }

    public static function addItemToBasket(int $itemId): void
    {
        if (self::fetchBasketItems([$itemId => 1]) === []) {
            throw new DomainException('Книга не найдена в каталоге.');
        }
        Basket::add($itemId);
    }

    public static function removeItemFromBasket(int $itemId): void
    {
        Basket::remove($itemId);
    }

    /** @return list<Book> */
    public static function getItemsFromBasket(): array
    {
        return self::fetchBasketItems(Basket::items());
    }

    public static function saveOrder(Order $order): void
    {
        if ($order->id !== Basket::orderId() || $order->items === []) {
            throw new DomainException('Корзина изменилась. Пожалуйста, оформите заказ заново.');
        }

        self::$db->beginTransaction();
        try {
            self::call('CALL spSaveOrder(?, ?, ?, ?, ?)', [
                $order->id, $order->customer, $order->email, $order->phone, $order->address,
            ]);
            foreach ($order->items as $item) {
                self::call('CALL spSaveOrderedItems(?, ?, ?)', [$order->id, $item->id, $item->quantity]);
            }
            self::$db->commit();
        } catch (Throwable $error) {
            if (self::$db->inTransaction()) {
                self::$db->rollBack();
            }
            if ($error instanceof PDOException && ($error->errorInfo[1] ?? null) === 1062) {
                throw new DomainException('Этот заказ уже был оформлен.', 0, $error);
            }
            throw $error;
        }

        Basket::create();
        Basket::save();
    }

    public static function getOrders(): Iterator
    {
        foreach (self::call('CALL spGetOrders()') as $row) {
            $items = array_map(Book::fromRow(...), self::call('CALL spGetOrderedItems(?)', [$row['order_id']]));
            yield new Order(
                $row['customer'], $row['email'], $row['phone'], $row['address'],
                $row['order_id'], $row['created'], $items,
            );
        }
    }

    public static function userAdd(User $user): void
    {
        if (!User::validLogin($user->login) || !User::validPassword($user->password)
            || strlen($user->email) > 254 || !filter_var($user->email, FILTER_VALIDATE_EMAIL)) {
            throw new DomainException('Проверьте логин, пароль и email.');
        }

        try {
            self::call('CALL spSaveAdmin(?, ?, ?)', [$user->login, self::createHash($user->password), $user->email]);
        } catch (PDOException $error) {
            if (($error->errorInfo[1] ?? null) === 1062) {
                throw new DomainException('Пользователь с таким логином уже существует.', 0, $error);
            }
            throw $error;
        }
    }

    public static function userCheck(User $user): bool
    {
        return self::call('CALL spGetAdmin(?)', [$user->login]) !== [];
    }

    public static function userGet(User $user): User
    {
        $row = self::call('CALL spGetAdmin(?)', [$user->login])[0] ?? null;
        if ($row === null) {
            throw new OutOfBoundsException('Пользователь не найден.');
        }
        return new User($row['login'], $row['password'], $row['email'], (int) $row['id'], $row['created']);
    }

    public static function createHash(string $password): string
    {
        return password_hash($password, PASSWORD_DEFAULT);
    }

    public static function isAdmin(): bool
    {
        return isset($_SESSION['admin']['id']);
    }

    public static function logIn(User $user): void
    {
        session_regenerate_id(true);
        $_SESSION['admin'] = ['id' => $user->id, 'login' => $user->login];
        unset($_SESSION['csrf']);
    }

    public static function logOut(): void
    {
        unset($_SESSION['admin'], $_SESSION['csrf']);
        session_regenerate_id(true);
    }

    /** @return list<Book> */
    private static function fetchBasketItems(array $quantities): array
    {
        if ($quantities === []) {
            return [];
        }

        $items = [];
        foreach ($quantities as $id => $quantity) {
            $items[] = ['item_id' => $id, 'quantity' => $quantity];
        }
        $rows = self::call('CALL spGetItemsForBasket(?)', [json_encode($items, JSON_THROW_ON_ERROR)]);
        return array_map(Book::fromRow(...), $rows);
    }

    private static function call(string $query, array $parameters = []): array
    {
        $statement = self::$db->prepare($query);
        $statement->execute($parameters);
        try {
            return $statement->columnCount() === 0 ? [] : $statement->fetchAll();
        } finally {
            $statement->closeCursor();
        }
    }
}
