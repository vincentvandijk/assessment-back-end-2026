<?php

declare(strict_types=1);

namespace App\Resident\Application\ListResidents;

use App\Resident\Application\ResidentView;

interface ListResidentsHandler
{
    /** @return list<ResidentView> */
    public function __invoke(ListResidentsQuery $query): array;
}
