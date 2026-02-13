<?php

declare(strict_types=1);

namespace App\Shared\Domain\Model;

final class Address implements AddressInterface
{
    private function __construct(
        private string $lineOne,
        private string $lineTwo,
        private string $city,
        private string $state,
        private string $zip,
    ) {}

    public function getLineOne(): string
    {
        return $this->lineOne;
    }

    public function getLineTwo(): string
    {
        return $this->lineTwo;
    }

    public function getCity(): string
    {
        return $this->city;
    }

    public function getState(): string
    {
        return $this->state;
    }

    public function getZip(): string
    {
        return $this->zip;
    }

    public static function register(string $lineOne, string $lineTwo, string $city, string $state, string $zip,): self
    {
        return new self($lineOne, $lineTwo, $city, $state, $zip);
    }
}
