<?php
declare(strict_types=1);

final class Basket
{
    private const COOKIE_NAME = 'eshop';
    private const ORDER_KEY = 'order-id';
    private const MAX_QUANTITY = 999;
    private const MAX_COOKIE_LENGTH = 3500;

    private static array $data = [];

    public static function init(): void
    {
        if (!self::read()) {
            self::create();
            self::save();
        }
    }

    public static function add(int $itemId): void
    {
        $quantity = self::$data[$itemId] ?? 0;
        if ($quantity >= self::MAX_QUANTITY) {
            throw new DomainException('Достигнуто максимальное количество экземпляров.');
        }

        $updated = self::$data;
        $updated[$itemId] = $quantity + 1;
        if (strlen(rawurlencode(json_encode($updated, JSON_THROW_ON_ERROR))) > self::MAX_COOKIE_LENGTH) {
            throw new DomainException('В корзине слишком много разных книг.');
        }
        self::$data = $updated;
        self::save();
    }

    public static function remove(int $itemId): void
    {
        unset(self::$data[$itemId]);
        self::save();
    }

    public static function save(): void
    {
        setcookie(self::COOKIE_NAME, json_encode(self::$data, JSON_THROW_ON_ERROR), [
            'expires' => time() + 30 * 24 * 60 * 60,
            'path' => '/',
            'secure' => isHttps(),
            'httponly' => true,
            'samesite' => 'Lax',
        ]);
    }

    public static function create(): void
    {
        self::$data = [self::ORDER_KEY => bin2hex(random_bytes(16))];
    }

    public static function read(): bool
    {
        $cookie = $_COOKIE[self::COOKIE_NAME] ?? null;
        if (!is_string($cookie) || strlen($cookie) > self::MAX_COOKIE_LENGTH) {
            return false;
        }

        $data = json_decode($cookie, true);
        $orderId = $data[self::ORDER_KEY] ?? null;
        if (!is_string($orderId) || preg_match('/\A[0-9a-f]{32}\z/', $orderId) !== 1) {
            return false;
        }

        self::$data = [self::ORDER_KEY => $orderId];
        foreach ($data as $id => $quantity) {
            if (is_int($id) && $id > 0 && $id <= 4294967295
                && is_int($quantity) && $quantity > 0 && $quantity <= self::MAX_QUANTITY) {
                self::$data[$id] = $quantity;
            }
        }
        return true;
    }

    public static function orderId(): string
    {
        return self::$data[self::ORDER_KEY];
    }

    /** @return array<int, int> */
    public static function items(): array
    {
        $items = self::$data;
        unset($items[self::ORDER_KEY]);
        return $items;
    }
}
