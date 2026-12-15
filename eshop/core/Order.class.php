<?php
declare(strict_types=1);

final class Order
{
    /** @param list<Book> $items */
    public function __construct(
        public readonly string $customer,
        public readonly string $email,
        public readonly string $phone,
        public readonly string $address,
        public readonly string $id,
        public readonly ?string $created = null,
        public readonly array $items = [],
    ) {
    }
}
