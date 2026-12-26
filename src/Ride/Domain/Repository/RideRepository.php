<?php

declare(strict_types=1);

namespace App\Ride\Domain\Repository;

use App\Ride\Domain\Exception\RideNotFound;
use App\Ride\Domain\Model\Ride;
use Symfony\Component\Uid\UuidV7;

interface RideRepository
{
    /** @throws RideNotFound */
    public function get(UuidV7 $id, bool $forUpdate = false): Ride;

    public function add(Ride $ride): void;

    public function remove(Ride $ride): void;
}
