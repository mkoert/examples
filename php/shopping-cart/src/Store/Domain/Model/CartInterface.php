<?php

declare(strict_types=1);

namespace App\Store\Domain\Model;

use App\Customer\Domain\Model\CustomerInterface;
use App\Shared\Domain\Model\AddressInterface;

interface CartInterface
{
    public function getId(): string;
    public function getCustomer(): CustomerInterface;
    public function getItems(): array;
    public function addItem(ItemInterface $item): void;
    public function removeItem(string $itemId): void;
    public function addShippingFromAddress(AddressInterface $address): void;
    public function getShippingFromAddress(): AddressInterface;
    public function addShippingToAddress(AddressInterface $address): void;
    public function getShippingToAddress(): AddressInterface;
    public function getItemCost(ItemInterface $item): float;
    public function getSubtotal(): float;
    public function getTotalTax(): float;
    public function getTotalShipping(): float;
    public function getTotal(): float;
}
