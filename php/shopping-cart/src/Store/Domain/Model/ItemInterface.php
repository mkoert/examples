<?php

declare(strict_types=1);

namespace App\Store\Domain\Model;

interface ItemInterface
{
    public function getId(): string;
    public function getName(): string;
    public function getQuantity(): int;
    public function getPrice(): float;
    public function updateQuantity(int $quantity): void;
}
