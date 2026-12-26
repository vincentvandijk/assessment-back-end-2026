<?php

declare(strict_types=1);

namespace App\Decision\Domain\Repository;

use App\Decision\Domain\Exception\DecisionNotFound;
use App\Decision\Domain\Model\Decision;
use Symfony\Component\Uid\UuidV7;

interface DecisionRepository
{
    /** @throws DecisionNotFound */
    public function get(UuidV7 $id, bool $forUpdate = false): Decision;

    public function findActiveForResident(UuidV7 $residentId, bool $forUpdate = false): ?Decision;

    public function add(Decision $decision): void;

    public function remove(Decision $decision): void;
}
