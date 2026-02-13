<?php

declare(strict_types=1);

namespace App\Shipping\Domain\Service;

use App\Shared\Domain\Model\AddressInterface;
use App\Store\Domain\Model\ItemInterface;

interface ShippingServiceInterface
{
    public function getShippingRate(AddressInterface $from, AddressInterface $to, ItemInterface $item): float;
}
