<?php

declare(strict_types=1);

namespace App\TaxiCompany\Api\TaxiCompanyExists;

use Symfony\Component\Uid\UuidV7;

final readonly class TaxiCompanyExistsQuery
{
    public function __construct(public UuidV7 $id)
    {
    }
}
