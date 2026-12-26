<?php

declare(strict_types=1);

namespace App\Decision\Application\InitializeAnnualBudgets;

use DateTimeImmutable;

final readonly class InitializeAnnualBudgetsCommand
{
    public function __construct(public DateTimeImmutable $now)
    {
    }
}
