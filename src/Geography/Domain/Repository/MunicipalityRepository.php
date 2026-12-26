<?php

declare(strict_types=1);

namespace App\Geography\Domain\Repository;

use App\Geography\Domain\Exception\MunicipalityNotFound;
use App\Geography\Domain\Model\Municipality;
use Symfony\Component\Uid\UuidV7;

interface MunicipalityRepository
{
    /** @throws MunicipalityNotFound */
    public function get(UuidV7 $id): Municipality;

    public function add(Municipality $municipality): void;

    public function remove(Municipality $municipality): void;
}
