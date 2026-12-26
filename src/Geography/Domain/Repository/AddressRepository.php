<?php

declare(strict_types=1);

namespace App\Geography\Domain\Repository;

use App\Geography\Domain\Exception\AddressNotFound;
use App\Geography\Domain\Model\Address;
use Symfony\Component\Uid\UuidV7;

interface AddressRepository
{
    /** @throws AddressNotFound */
    public function get(UuidV7 $id): Address;

    public function add(Address $address): void;

    public function remove(Address $address): void;
}
