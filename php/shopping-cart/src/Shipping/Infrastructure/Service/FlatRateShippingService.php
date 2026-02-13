<?php

declare(strict_types=1);

namespace App\Shipping\Infrastructure\Service;

use App\Shipping\Domain\Service\ShippingServiceInterface;
use App\Shared\Domain\Model\AddressInterface;
use App\Store\Domain\Model\ItemInterface;

final class FlatRateShippingService implements ShippingServiceInterface
{
    private function __construct(
        private float $ratePerItem,
    ) {}

    public static function register(float $ratePerItem): self
    {
        return new self($ratePerItem);
    }

    public function getShippingRate(AddressInterface $from, AddressInterface $to, ItemInterface $item): float
    {
        return $this->ratePerItem * $item->getQuantity();
    }
}
