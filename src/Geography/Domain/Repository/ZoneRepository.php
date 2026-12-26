<?php

declare(strict_types=1);

namespace App\Geography\Domain\Repository;

use App\Geography\Domain\Exception\ZoneNotFound;
use App\Geography\Domain\Model\Zone;
use Symfony\Component\Uid\UuidV7;

interface ZoneRepository
{
    /** @throws ZoneNotFound */
    public function get(UuidV7 $id): Zone;

    public function add(Zone $zone): void;

    public function remove(Zone $zone): void;
}
