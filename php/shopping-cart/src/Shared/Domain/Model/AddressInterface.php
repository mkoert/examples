<?php

declare(strict_types=1);

namespace App\Shared\Domain\Model;

interface AddressInterface
{

    public function getLineOne(): string;

    public function getLineTwo(): string;

    public function getCity(): string;

    public function getState(): string;

    public function getZip(): string;
}
