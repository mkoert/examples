<?php

declare(strict_types=1);

namespace App\Customer\Domain\Model;

use App\Shared\Domain\Model\AddressInterface;

interface CustomerInterface
{
    public function getId(): string;
    public function getName(): Name;
    public function getAddresses(): array;
    public function getAddress(string $nickname = 'default'): ?AddressInterface;
    public function updateName(Name $name): void;
    public function updateAddress(AddressInterface $address, string $nickname = 'default'): void;
}
