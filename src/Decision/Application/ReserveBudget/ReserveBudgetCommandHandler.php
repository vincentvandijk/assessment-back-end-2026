<?php

declare(strict_types=1);

namespace App\Decision\Application\ReserveBudget;

use App\Decision\Api\Exception\InsufficientBudget;
use App\Decision\Api\Exception\NoActiveDecision;
use App\Decision\Api\ReserveBudget\ReserveBudgetCommand;
use App\Decision\Api\ReserveBudget\ReserveBudgetHandler;
use App\Decision\Domain\Exception\InsufficientBudget as DomainInsufficientBudget;
use App\Decision\Domain\Model\DecisionBudget;
use App\Decision\Domain\Repository\DecisionBudgetRepository;
use App\Decision\Domain\Repository\DecisionRepository;
use Symfony\Component\Uid\UuidV7;

final readonly class ReserveBudgetCommandHandler implements ReserveBudgetHandler
{
    public function __construct(
        private DecisionRepository $decisions,
        private DecisionBudgetRepository $budgets,
    ) {
    }

    public function __invoke(ReserveBudgetCommand $command): UuidV7
    {
        $now = $command->bookedAt;
        $decision = $this->decisions->findActiveForResident($command->residentId, forUpdate: true, now: $now)
            ?? throw new NoActiveDecision('The resident has no active decision.');

        // The decision lock serializes first bookings when this year's row does not exist yet.
        $budget = $this->budgets->findForYear($decision, (int) $now->format('Y'), forUpdate: true);
        if ($budget === null) {
            $budget = new DecisionBudget($decision, $now);
            $this->budgets->add($budget);
        }

        try {
            $budget->reserveBudget($command->amount);
        } catch (DomainInsufficientBudget $exception) {
            throw new InsufficientBudget($exception->getMessage(), previous: $exception);
        }

        return $budget->id();
    }
}
