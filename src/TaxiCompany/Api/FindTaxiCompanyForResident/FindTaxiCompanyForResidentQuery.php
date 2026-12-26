<?php

declare(strict_types=1);

namespace App\TaxiCompany\Api\FindTaxiCompanyForResident;

use Symfony\Component\Uid\UuidV7;

final readonly class FindTaxiCompanyForResidentQuery
{
    public function __construct(public UuidV7 $residentId)
    {
    }
}
