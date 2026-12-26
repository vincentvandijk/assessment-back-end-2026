<?php

declare(strict_types=1);

namespace App\Decision\Domain\Exception;

use DomainException;

final class InsufficientBudget extends DomainException
{
    public function __construct()
    {
        parent::__construct('The active decision has insufficient budget.');
    }
}
