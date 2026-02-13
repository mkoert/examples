<?php

declare(strict_types=1);

namespace Tests\Shipping\Domain\Model;

use App\Shared\Domain\Model\Address;
use App\Shipping\Infrastructure\Service\FlatRateShippingService;
use App\Store\Domain\Model\Item;
use PHPUnit\Framework\TestCase;

final class FlatRateShippingServiceTest extends TestCase
{
    public function testGetShippingRateReturnsRateTimesQuantity(): void
    {
        $service = FlatRateShippingService::register(5.00);
        $from = Address::register('123 Main St', '', 'Orlando', 'FL', '32801');
        $to = Address::register('456 Oak Ave', '', 'Tampa', 'FL', '33601');
        $item = Item::register('item-1', 'Widget', 3, 19.99);

        $rate = $service->getShippingRate($from, $to, $item);

        $this->assertSame(15.00, $rate);
    }

    public function testGetShippingRateWithSingleItem(): void
    {
        $service = FlatRateShippingService::register(7.50);
        $from = Address::register('123 Main St', '', 'Orlando', 'FL', '32801');
        $to = Address::register('456 Oak Ave', '', 'Tampa', 'FL', '33601');
        $item = Item::register('item-1', 'Widget', 1, 10.00);

        $rate = $service->getShippingRate($from, $to, $item);

        $this->assertSame(7.50, $rate);
    }
}
