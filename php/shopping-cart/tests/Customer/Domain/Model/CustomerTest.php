<?php

declare(strict_types=1);

namespace Tests\Customer\Domain\Model;

use App\Customer\Domain\Model\Customer;
use App\Customer\Domain\Model\Name;
use App\Shared\Domain\Model\Address;
use PHPUnit\Framework\TestCase;

final class CustomerTest extends TestCase
{
    private Customer $customer;

    protected function setUp(): void
    {
        $this->customer = Customer::register('cust-1', Name::register('John', 'Doe'));
    }

    public function testRegisterCreatesCustomerWithIdAndName(): void
    {
        $this->assertSame('cust-1', $this->customer->getId());
        $this->assertSame('John', $this->customer->getName()->getFirstName());
        $this->assertSame('Doe', $this->customer->getName()->getLastName());
    }

    public function testGetAddressesReturnsEmptyArrayInitially(): void
    {
        $this->assertSame([], $this->customer->getAddresses());
    }

    public function testUpdateAddressAddsAddressWithNickname(): void
    {
        $address = Address::register('123 Main St', '', 'Orlando', 'FL', '32801');
        $this->customer->updateAddress($address, 'home');

        $this->assertSame($address, $this->customer->getAddress('home'));
    }

    public function testUpdateAddressUsesDefaultNickname(): void
    {
        $address = Address::register('123 Main St', '', 'Orlando', 'FL', '32801');
        $this->customer->updateAddress($address);

        $this->assertSame($address, $this->customer->getAddress('default'));
    }

    public function testGetAddressReturnsNullForMissingNickname(): void
    {
        $this->assertNull($this->customer->getAddress('nonexistent'));
    }

    public function testUpdateNameChangesTheName(): void
    {
        $newName = Name::register('Jane', 'Smith');
        $this->customer->updateName($newName);

        $this->assertSame('Jane', $this->customer->getName()->getFirstName());
        $this->assertSame('Smith', $this->customer->getName()->getLastName());
    }

    public function testGetAddressesReturnsAllAddresses(): void
    {
        $home = Address::register('123 Main St', '', 'Orlando', 'FL', '32801');
        $billing = Address::register('456 Office Blvd', '', 'Tampa', 'FL', '33601');

        $this->customer->updateAddress($home, 'home');
        $this->customer->updateAddress($billing, 'billing');

        $addresses = $this->customer->getAddresses();
        $this->assertCount(2, $addresses);
        $this->assertSame($home, $addresses['home']);
        $this->assertSame($billing, $addresses['billing']);
    }
}
