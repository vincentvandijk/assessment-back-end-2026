<?php

declare(strict_types=1);

namespace App\Ride\Application\BookRide;

use InvalidArgumentException;
use Symfony\Component\Uid\UuidV7;

final readonly class BookRideCommand
{
    public function __construct(
        public UuidV7 $residentId,
        public int $amount,
    ) {
        if ($amount <= 0) {
            throw new InvalidArgumentException('The ride amount must be positive.');
        }
    }
}
