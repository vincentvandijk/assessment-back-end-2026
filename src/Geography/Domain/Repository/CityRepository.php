<?php

declare(strict_types=1);

namespace App\Geography\Domain\Repository;

use App\Geography\Domain\Exception\CityNotFound;
use App\Geography\Domain\Model\City;
use Symfony\Component\Uid\UuidV7;

interface CityRepository
{
    /** @throws CityNotFound */
    public function get(UuidV7 $id): City;

    public function add(City $city): void;

    public function remove(City $city): void;
}
