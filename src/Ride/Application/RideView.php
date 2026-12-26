<?php

declare(strict_types=1);

namespace App\Ride\Application;

use App\Ride\Domain\Model\Ride;

final readonly class RideView
{
    public function __construct(
        public string $id,
        public string $taxiCompanyId,
        public string $decisionBudgetId,
        public int $amount,
        public string $status,
        public string $bookedAt,
    ) {
    }

    public static function fromRide(Ride $ride): self
    {
        return new self(
            (string) $ride->id(),
            (string) $ride->taxiCompanyId(),
            (string) $ride->decisionBudgetId(),
            $ride->amount(),
            $ride->status()->value,
            $ride->bookedAt()->format(DATE_ATOM),
        );
    }
}
