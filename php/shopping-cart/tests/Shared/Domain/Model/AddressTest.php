<?php

declare(strict_types=1);

namespace Tests\Shared\Domain\Model;

use App\Shared\Domain\Model\Address;
use PHPUnit\Framework\TestCase;

final class AddressTest extends TestCase
{
    public function testRegisterCreatesAddressWithAllFields(): void
    {
        $address = Address::register('123 Main St', 'Apt 4', 'Orlando', 'FL', '32801');

        $this->assertSame('123 Main St', $address->getLineOne());
        $this->assertSame('Apt 4', $address->getLineTwo());
        $this->assertSame('Orlando', $address->getCity());
        $this->assertSame('FL', $address->getState());
        $this->assertSame('32801', $address->getZip());
    }

    public function testRegisterWithEmptyLineTwo(): void
    {
        $address = Address::register('123 Main St', '', 'Orlando', 'FL', '32801');

        $this->assertSame('', $address->getLineTwo());
    }
}
