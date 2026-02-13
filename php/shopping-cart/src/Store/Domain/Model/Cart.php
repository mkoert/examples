<?php

declare(strict_types=1);

namespace App\Store\Domain\Model;

use App\Customer\Domain\Model\CustomerInterface;
use App\Shared\Domain\Model\AddressInterface;
use App\Shipping\Domain\Service\ShippingServiceInterface;

final class Cart implements CartInterface
{
    private const float TAX_RATE = 0.07;

    private array $items = [];
    private AddressInterface $shippingToAddress;
    private AddressInterface $shippingFromAddress;

    private function __construct(
        private string $id,
        private CustomerInterface $customer,
        private ShippingServiceInterface $shippingService,
    ) {}

    public function getId(): string
    {
        return $this->id;
    }

    public function getCustomer(): CustomerInterface
    {
        return $this->customer;
    }

    public function getItems(): array
    {
        return $this->items;
    }

    public function addItem(ItemInterface $item): void
    {
        $this->items[$item->getId()] = $item;
    }

    public function removeItem(string $itemId): void
    {
        unset($this->items[$itemId]);
    }

    public function getShippingFromAddress(): AddressInterface
    {
        return $this->shippingFromAddress;
    }
    public function addShippingFromAddress(AddressInterface $address): void
    {
        $this->shippingFromAddress = $address;
    }

    public function getShippingToAddress(): AddressInterface
    {
        return $this->shippingToAddress;
    }
    public function addShippingToAddress(AddressInterface $address): void
    {
        $this->shippingToAddress = $address;
    }

    public function getItemCost(ItemInterface $item): float
    {
        if (empty($this->shippingFromAddress) || empty($this->shippingToAddress)) {
            throw new \DomainException('Addresses must be set before total cost can be calculated');
        }
        $lineTotal = $item->getPrice() * $item->getQuantity();
        $tax = $lineTotal * self::TAX_RATE;
        $shipping = $this->shippingService->getShippingRate(
            $this->shippingFromAddress,
            $this->shippingToAddress,
            $item
        );

        return $lineTotal + $tax + $shipping;
    }

    public function getSubtotal(): float
    {
        $subtotal = 0.0;
        foreach ($this->items as $item) {
            $subtotal += $item->getPrice() * $item->getQuantity();
        }

        return $subtotal;
    }

    public function getTotalTax(): float
    {
        return $this->getSubtotal() * self::TAX_RATE;
    }

    public function getTotalShipping(): float
    {
        if (empty($this->shippingFromAddress) || empty($this->shippingToAddress)) {
            throw new \DomainException('Addresses must be set before total cost can be calculated');
        }
        $totalShipping = 0.0;
        foreach ($this->items as $item) {
            $totalShipping += $this->shippingService->getShippingRate(
                $this->shippingFromAddress,
                $this->shippingToAddress,
                $item
            );
        }

        return $totalShipping;
    }

    public function getTotal(): float
    {
        return $this->getSubtotal() + $this->getTotalTax() + $this->getTotalShipping();
    }


    public static function register(string $id, CustomerInterface $customer, ShippingServiceInterface $shippingService): self
    {
        return new self($id, $customer, $shippingService);
    }
}
