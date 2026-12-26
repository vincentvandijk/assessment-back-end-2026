<?php

declare(strict_types=1);

namespace App\Ride\Application\ListTaxiCompanyRides;

use App\Ride\Application\RideView;

interface ListTaxiCompanyRidesHandler
{
    /** @return list<RideView>|null Null if the taxi company does not exist. */
    public function __invoke(ListTaxiCompanyRidesQuery $query): ?array;
}
