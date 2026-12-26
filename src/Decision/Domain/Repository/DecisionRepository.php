<?php

declare(strict_types=1);

namespace App\Decision\Domain\Repository;

use App\Decision\Domain\Exception\DecisionNotFound;
use App\Decision\Domain\Model\Decision;
use App\Resident\Domain\Model\Resident;
use Symfony\Component\Uid\UuidV7;

interface DecisionRepository
{
    /** @throws DecisionNotFound */
    public function get(UuidV7 $id): Decision;

    public function findActiveForResident(Resident $resident): ?Decision;

    public function add(Decision $decision): void;

    public function remove(Decision $decision): void;
}
