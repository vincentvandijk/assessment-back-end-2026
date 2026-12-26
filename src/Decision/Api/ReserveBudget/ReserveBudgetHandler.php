<?php

declare(strict_types=1);

namespace App\Decision\Api\ReserveBudget;

use App\Decision\Api\Exception\InsufficientBudget;
use App\Decision\Api\Exception\NoActiveDecision;
use Symfony\Component\Uid\UuidV7;

interface ReserveBudgetHandler
{
    /**
     * Reserve within the booking transaction and return the annual decision budget ID.
     *
     * @throws NoActiveDecision
     * @throws InsufficientBudget
     */
    public function __invoke(ReserveBudgetCommand $command): UuidV7;
}
