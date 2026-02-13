<?php

declare(strict_types=1);

namespace App\Store\Domain\Model;

final class Item implements ItemInterface
{
    private function __construct(
        private string $id,
        private string $name,
        private int $quantity,
        private float $price,
    ) {}

    public function getId(): string
    {
        return $this->id;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function getQuantity(): int
    {
        return $this->quantity;
    }

    public function getPrice(): float
    {
        return $this->price;
    }

    public function updateQuantity(int $quantity): void
    {
        if ($quantity < 0) {
            throw new \DomainException(sprintf('Quantity of "%s" not allowed. Must be 0 or greater.', $quantity));
        }
        $this->quantity = $quantity;
    }

    public static function register(string $id, string $name, int $quantity, float $price): self
    {
        if ($quantity < 0) {
            throw new \DomainException(sprintf('Quantity of "%s" not allowed. Must be 0 or greater.', $quantity));
        }
        return new self($id, $name, $quantity, $price);
    }
}
