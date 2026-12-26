<?php

declare(strict_types=1);

namespace App\Decision\Application\InitializeAnnualBudgets;

use App\Decision\Domain\Model\DecisionBudget;
use App\Decision\Domain\Repository\DecisionBudgetRepository;
use App\Decision\Domain\Repository\DecisionRepository;
use App\Shared\Application\UnitOfWork;

final readonly class InitializeAnnualBudgetsHandler
{
    private const int BATCH_SIZE = 100;

    public function __construct(
        private DecisionRepository $decisions,
        private DecisionBudgetRepository $budgets,
        private UnitOfWork $unitOfWork,
    ) {
    }

    public function __invoke(InitializeAnnualBudgetsCommand $command): int
    {
        $total = 0;
        do {
            $count = $this->unitOfWork->transactional(function () use ($command): int {
                $decisions = $this->decisions->findActiveWithoutBudgetForUpdate($command->now, self::BATCH_SIZE);
                foreach ($decisions as $decision) {
                    $this->budgets->add(new DecisionBudget($decision, $command->now));
                }

                return count($decisions);
            });
            $total += $count;
        } while ($count === self::BATCH_SIZE);

        return $total;
    }
}
