<?php

declare(strict_types=1);

require_once __DIR__ . '/vendor/autoload.php';

use App\Customer\Domain\Model\Customer;
use App\Customer\Domain\Model\Name;
use App\Shared\Domain\Model\Address;
use App\Shipping\Infrastructure\Service\FlatRateShippingService;
use App\Store\Domain\Model\Cart;
use App\Store\Domain\Model\Item;

// Create customer
$customerId = uniqid("user_"); //UUID::v7
$customer = Customer::register($customerId, Name::register('John', 'Doe'));
$customer->updateAddress(Address::register('123 Main St', 'Apt 4', 'Orlando', 'FL', '32801'), 'default');
$customer->updateAddress(Address::register('456 Office Blvd', 'Suite 100', 'Tampa', 'FL', '33601'), 'billing');

// Create items
$item1 = Item::register(uniqid("item_"), 'Widget', 2, 19.99);
$item2 = Item::register(uniqid("item_"), 'Gadget', 1, 49.99);
$item3 = Item::register(uniqid("item_"), 'Thingamajig', 3, 9.99);

// Create shipping service (flat rate of $5.00 per item)
$shippingService = FlatRateShippingService::register(5.00);

// Create cart
$cartId = uniqid("cart_");
$cart = Cart::register($cartId, $customer, $shippingService);
$cart->addItem($item1);
$cart->addItem($item2);
$cart->addItem($item3);

// Warehouse Location
$shippingAddress = Address::register('789 Delivery Ln', '', 'Miami', 'FL', '33101');
$cart->addShippingFromAddress($shippingAddress);

// Output customer info
$name = $cart->getCustomer()->getName();
print "=== Customer ===" . PHP_EOL;
print "Name: " . $name->getFirstName() . " " . $name->getLastName() . PHP_EOL;
print "Id: " . $cart->getCustomer()->getId() . PHP_EOL;

// Output customer addresses
print PHP_EOL . "=== Customer Addresses ===" . PHP_EOL;
foreach ($cart->getCustomer()->getAddresses() as $nickname => $address) {
    print ucfirst($nickname) . ": " . $address->getLineOne() . ", " . $address->getCity() . ", " . $address->getState() . " " . $address->getZip() . PHP_EOL;
}

$cart->addShippingToAddress($customer->getAddress('default'));

// Output shipping From address
$shippingFromAddress = $cart->getShippingFromAddress();
print PHP_EOL . "=== Ships From ===" . PHP_EOL;
print $shippingFromAddress->getCity() . ", " . $shippingFromAddress->getState() . PHP_EOL;


// Output shipping To address
$shippingToAddress = $cart->getShippingToAddress();
print PHP_EOL . "=== Ships To ===" . PHP_EOL;
print $shippingToAddress->getLineOne() . ", " . $shippingToAddress->getCity() . ", " . $shippingToAddress->getState() . " " . $shippingToAddress->getZip() . PHP_EOL;

// Output items in cart
print PHP_EOL . "=== Items in Cart ===" . PHP_EOL;
foreach ($cart->getItems() as $item) {
    print $item->getName() . " (x" . $item->getQuantity() . ") @ $" . number_format($item->getPrice(), 2) . " each" . PHP_EOL;
    print "  Item total (incl. tax + shipping): $" . number_format($cart->getItemCost($item), 2) . PHP_EOL;
}

// Output totals
print PHP_EOL . "=== Order Summary (Cart: {$cart->getId()}) ===" . PHP_EOL;
print "Subtotal:  $" . number_format($cart->getSubtotal(), 2) . PHP_EOL;
print "Tax (7%):  $" . number_format($cart->getTotalTax(), 2) . PHP_EOL;
print "Shipping:  $" . number_format($cart->getTotalShipping(), 2) . PHP_EOL;
print "Total:     $" . number_format($cart->getTotal(), 2) . PHP_EOL;
