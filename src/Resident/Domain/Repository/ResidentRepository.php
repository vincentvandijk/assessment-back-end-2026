<?php

declare(strict_types=1);

namespace App\Resident\Domain\Repository;

use App\Resident\Domain\Exception\ResidentNotFound;
use App\Resident\Domain\Model\Resident;
use Symfony\Component\Uid\UuidV7;

interface ResidentRepository
{
    /** @throws ResidentNotFound */
    public function get(UuidV7 $id): Resident;

    public function add(Resident $resident): void;

    public function remove(Resident $resident): void;
}
