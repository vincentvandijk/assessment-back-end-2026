<?php

declare(strict_types=1);

namespace App\TaxiCompany\Api\TaxiCompanyExists;

interface TaxiCompanyExistsHandler
{
    public function __invoke(TaxiCompanyExistsQuery $query): bool;
}
