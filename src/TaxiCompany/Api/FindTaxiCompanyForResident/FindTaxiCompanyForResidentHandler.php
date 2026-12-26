<?php

declare(strict_types=1);

namespace App\TaxiCompany\Api\FindTaxiCompanyForResident;

use Symfony\Component\Uid\UuidV7;

interface FindTaxiCompanyForResidentHandler
{
    public function __invoke(FindTaxiCompanyForResidentQuery $query): ?UuidV7;
}
