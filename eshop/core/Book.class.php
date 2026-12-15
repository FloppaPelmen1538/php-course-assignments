<?php
declare(strict_types=1);

final class Book
{
    public function __construct(
        public readonly string $title,
        public readonly string $author,
        public readonly string $price,
        public readonly int $pubyear,
        public readonly ?int $id = null,
        public readonly int $quantity = 0,
    ) {
    }

    public static function fromRow(array $row): self
    {
        return new self(
            $row['title'], $row['author'], $row['price'], (int) $row['pubyear'],
            (int) $row['id'], (int) ($row['quantity'] ?? 0),
        );
    }

    public function lineTotalInKopecks(): int
    {
        [$rubles, $kopecks] = explode('.', $this->price);
        return ((int) $rubles * 100 + (int) $kopecks) * $this->quantity;
    }
}
