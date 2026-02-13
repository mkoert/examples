<?php

declare(strict_types=1);

namespace Tests\Store\Domain\Model;

use App\Store\Domain\Model\Item;
use PHPUnit\Framework\TestCase;

final class ItemTest extends TestCase
{
    public function testRegisterCreatesItemWithCorrectProperties(): void
    {
        $item = Item::register('item-1', 'Widget', 2, 19.99);

        $this->assertSame('item-1', $item->getId());
        $this->assertSame('Widget', $item->getName());
        $this->assertSame(2, $item->getQuantity());
        $this->assertSame(19.99, $item->getPrice());
    }

    public function testRegisterThrowsExceptionForNegativeQuantity(): void
    {
        $this->expectException(\DomainException::class);

        Item::register('item-1', 'Widget', -1, 19.99);
    }

    public function testRegisterAllowsZeroQuantity(): void
    {
        $item = Item::register('item-1', 'Widget', 0, 19.99);

        $this->assertSame(0, $item->getQuantity());
    }

    public function testUpdateQuantityChangesQuantity(): void
    {
        $item = Item::register('item-1', 'Widget', 2, 19.99);
        $item->updateQuantity(5);

        $this->assertSame(5, $item->getQuantity());
    }

    public function testUpdateQuantityThrowsExceptionForNegativeQuantity(): void
    {
        $item = Item::register('item-1', 'Widget', 2, 19.99);

        $this->expectException(\DomainException::class);

        $item->updateQuantity(-1);
    }

    public function testUpdateQuantityAllowsZero(): void
    {
        $item = Item::register('item-1', 'Widget', 2, 19.99);
        $item->updateQuantity(0);

        $this->assertSame(0, $item->getQuantity());
    }
}
