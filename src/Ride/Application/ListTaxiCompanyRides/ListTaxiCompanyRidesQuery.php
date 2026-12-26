<?php

declare(strict_types=1);

namespace App\Ride\Application\ListTaxiCompanyRides;

use Symfony\Component\Uid\UuidV7;

final readonly class ListTaxiCompanyRidesQuery
{
    public function __construct(public UuidV7 $taxiCompanyId)
    {
    }
}
