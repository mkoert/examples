<?php

declare(strict_types=1);

namespace Tests\Store;

use App\Customer\Domain\Model\Customer;
use App\Customer\Domain\Model\Name;
use App\Shared\Domain\Model\Address;
use App\Shipping\Infrastructure\Service\FlatRateShippingService;
use App\Store\Domain\Model\Cart;
use App\Store\Domain\Model\Item;
use PHPUnit\Framework\TestCase;

final class CartTest extends TestCase
{
    private Cart $cart;
    private Customer $customer;
    private FlatRateShippingService $shippingService;
    private Address $fromAddress;
    private Address $toAddress;

    protected function setUp(): void
    {
        $this->customer = Customer::register('cust-1', Name::register('John', 'Doe'));
        $this->shippingService = FlatRateShippingService::register(5.00);
        $this->cart = Cart::register('cart-1', $this->customer, $this->shippingService);
        $this->fromAddress = Address::register('789 Warehouse Dr', '', 'Miami', 'FL', '33101');
        $this->toAddress = Address::register('123 Main St', '', 'Orlando', 'FL', '32801');
    }

    public function testRegisterCreatesCartWithIdAndCustomer(): void
    {
        $this->assertSame('cart-1', $this->cart->getId());
        $this->assertSame($this->customer, $this->cart->getCustomer());
    }

    public function testGetItemsReturnsEmptyArrayInitially(): void
    {
        $this->assertSame([], $this->cart->getItems());
    }

    public function testAddItemAddsItemToCart(): void
    {
        $item = Item::register('item-1', 'Widget', 1, 10.00);
        $this->cart->addItem($item);

        $items = $this->cart->getItems();
        $this->assertCount(1, $items);
        $this->assertSame($item, $items['item-1']);
    }

    public function testAddMultipleItems(): void
    {
        $item1 = Item::register('item-1', 'Widget', 1, 10.00);
        $item2 = Item::register('item-2', 'Gadget', 2, 20.00);
        $this->cart->addItem($item1);
        $this->cart->addItem($item2);

        $this->assertCount(2, $this->cart->getItems());
    }

    public function testRemoveItemRemovesFromCart(): void
    {
        $item = Item::register('item-1', 'Widget', 1, 10.00);
        $this->cart->addItem($item);
        $this->cart->removeItem('item-1');

        $this->assertCount(0, $this->cart->getItems());
    }

    public function testShippingFromAddress(): void
    {
        $this->cart->addShippingFromAddress($this->fromAddress);

        $this->assertSame($this->fromAddress, $this->cart->getShippingFromAddress());
    }

    public function testShippingToAddress(): void
    {
        $this->cart->addShippingToAddress($this->toAddress);

        $this->assertSame($this->toAddress, $this->cart->getShippingToAddress());
    }

    public function testGetItemCostIncludesTaxAndShipping(): void
    {
        $this->cart->addShippingFromAddress($this->fromAddress);
        $this->cart->addShippingToAddress($this->toAddress);

        // Item: 2 x $10.00 = $20.00
        // Tax: $20.00 * 0.07 = $1.40
        // Shipping: $5.00 * 2 = $10.00
        // Total: $31.40
        $item = Item::register('item-1', 'Widget', 2, 10.00);
        $cost = $this->cart->getItemCost($item);

        $this->assertEqualsWithDelta(31.40, $cost, 0.001);
    }

    public function testGetItemCostThrowsWhenAddressesNotSet(): void
    {
        $item = Item::register('item-1', 'Widget', 1, 10.00);

        $this->expectException(\DomainException::class);

        $this->cart->getItemCost($item);
    }

    public function testGetSubtotalSumsLineTotals(): void
    {
        // Item 1: 2 x $10.00 = $20.00
        // Item 2: 1 x $25.00 = $25.00
        // Subtotal: $45.00
        $this->cart->addItem(Item::register('item-1', 'Widget', 2, 10.00));
        $this->cart->addItem(Item::register('item-2', 'Gadget', 1, 25.00));

        $this->assertEqualsWithDelta(45.00, $this->cart->getSubtotal(), 0.001);
    }

    public function testGetSubtotalReturnsZeroForEmptyCart(): void
    {
        $this->assertSame(0.0, $this->cart->getSubtotal());
    }

    public function testGetTotalTaxReturnsSubtotalTimesTaxRate(): void
    {
        // Subtotal: 2 x $10.00 = $20.00
        // Tax: $20.00 * 0.07 = $1.40
        $this->cart->addItem(Item::register('item-1', 'Widget', 2, 10.00));

        $this->assertEqualsWithDelta(1.40, $this->cart->getTotalTax(), 0.001);
    }

    public function testGetTotalShippingSumsShippingForAllItems(): void
    {
        $this->cart->addShippingFromAddress($this->fromAddress);
        $this->cart->addShippingToAddress($this->toAddress);

        // Item 1: 2 qty x $5.00 = $10.00
        // Item 2: 1 qty x $5.00 = $5.00
        // Total shipping: $15.00
        $this->cart->addItem(Item::register('item-1', 'Widget', 2, 10.00));
        $this->cart->addItem(Item::register('item-2', 'Gadget', 1, 25.00));

        $this->assertEqualsWithDelta(15.00, $this->cart->getTotalShipping(), 0.001);
    }

    public function testGetTotalShippingThrowsWhenAddressesNotSet(): void
    {
        $this->cart->addItem(Item::register('item-1', 'Widget', 1, 10.00));

        $this->expectException(\DomainException::class);

        $this->cart->getTotalShipping();
    }

    public function testGetTotalReturnsSubtotalPlusTaxPlusShipping(): void
    {
        $this->cart->addShippingFromAddress($this->fromAddress);
        $this->cart->addShippingToAddress($this->toAddress);

        // Item: 2 x $10.00 = $20.00 subtotal
        // Tax: $20.00 * 0.07 = $1.40
        // Shipping: 2 x $5.00 = $10.00
        // Total: $31.40
        $this->cart->addItem(Item::register('item-1', 'Widget', 2, 10.00));

        $this->assertEqualsWithDelta(31.40, $this->cart->getTotal(), 0.001);
    }
}
