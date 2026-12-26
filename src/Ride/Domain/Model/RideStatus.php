<?php

declare(strict_types=1);

namespace App\Ride\Domain\Model;

enum RideStatus: string
{
    case Booked = 'booked';
    case Cancelled = 'cancelled';
    case Completed = 'completed';
}
