<?php

declare(strict_types=1);

namespace App\Customer\Domain\Model;

final class Name
{
    private function __construct(
        private string $firstName,
        private string $lastName,
    ) {}
    public function getFirstName(): string
    {
        return $this->firstName;
    }

    public function getLastName(): string
    {
        return $this->lastName;
    }

    public static function register(string $firstName, string $lastName): self
    {
        return new self($firstName, $lastName);
    }
}
