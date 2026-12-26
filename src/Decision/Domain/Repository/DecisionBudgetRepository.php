<?php

declare(strict_types=1);

namespace App\Decision\Domain\Repository;

use App\Decision\Domain\Exception\DecisionBudgetNotFound;
use App\Decision\Domain\Model\Decision;
use App\Decision\Domain\Model\DecisionBudget;
use Symfony\Component\Uid\UuidV7;

interface DecisionBudgetRepository
{
    /** @throws DecisionBudgetNotFound */
    public function get(UuidV7 $id, bool $forUpdate = false): DecisionBudget;

    public function findForYear(Decision $decision, int $year, bool $forUpdate = false): ?DecisionBudget;

    public function add(DecisionBudget $budget): void;
}
