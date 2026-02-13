<?php

declare(strict_types=1);

namespace Tests\Customer\Domain\Model;

use App\Customer\Domain\Model\Name;
use PHPUnit\Framework\TestCase;

final class NameTest extends TestCase
{
    public function testRegisterCreatesNameWithCorrectValues(): void
    {
        $name = Name::register('John', 'Doe');

        $this->assertSame('John', $name->getFirstName());
        $this->assertSame('Doe', $name->getLastName());
    }
}
