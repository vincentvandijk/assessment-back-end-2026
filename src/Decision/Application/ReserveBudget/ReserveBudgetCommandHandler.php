<?php

declare(strict_types=1);

namespace App\Decision\Application\ReserveBudget;

use App\Decision\Api\Exception\InsufficientBudget;
use App\Decision\Api\Exception\NoActiveDecision;
use App\Decision\Api\ReserveBudget\ReserveBudgetCommand;
use App\Decision\Api\ReserveBudget\ReserveBudgetHandler;
use App\Decision\Domain\Exception\InsufficientBudget as DomainInsufficientBudget;
use App\Decision\Domain\Repository\DecisionRepository;
use Symfony\Component\Uid\UuidV7;

final readonly class ReserveBudgetCommandHandler implements ReserveBudgetHandler
{
    public function __construct(private DecisionRepository $decisions)
    {
    }

    public function __invoke(ReserveBudgetCommand $command): UuidV7
    {
        $decision = $this->decisions->findActiveForResident($command->residentId, forUpdate: true)
            ?? throw new NoActiveDecision('The resident has no active decision.');

        try {
            $decision->reserveBudget($command->amount);
        } catch (DomainInsufficientBudget $exception) {
            throw new InsufficientBudget($exception->getMessage(), previous: $exception);
        }

        return $decision->id();
    }
}
