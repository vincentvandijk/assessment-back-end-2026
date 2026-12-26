<?php

declare(strict_types=1);

namespace App\Decision\Api\ReserveBudget;

use InvalidArgumentException;
use Symfony\Component\Uid\UuidV7;

final readonly class ReserveBudgetCommand
{
    public function __construct(
        public UuidV7 $residentId,
        public int $amount,
    ) {
        if ($amount <= 0) {
            throw new InvalidArgumentException('The budget amount must be positive.');
        }
    }
}
