<?php

declare(strict_types=1);

namespace App\Customer\Domain\Model;

use App\Shared\Domain\Model\AddressInterface;

final class Customer implements CustomerInterface
{
    private string $id;
    private Name $name;
    private array $addresses;

    private function __construct(string $id, Name $name)
    {
        $this->id = $id;
        $this->name = $name;
        $this->addresses = [];
    }

    public function getId(): string
    {
        return $this->id;
    }

    public function getName(): Name
    {
        return $this->name;
    }

    public function getAddresses(): array
    {
        return $this->addresses;
    }

    public function getAddress(string $nickname = 'default'): ?AddressInterface
    {
        return $this->addresses[$nickname] ?? null;
    }

    public function updateName(Name $name): void
    {
        $this->name = $name;
    }
    public function updateAddress(AddressInterface $address, string $nickname = 'default'): void
    {
        $this->addresses[$nickname] = $address;
    }

    public static function register(string $id, Name $name): self
    {
        return new self($id, $name);
    }
}
