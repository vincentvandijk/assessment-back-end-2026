<?php

declare(strict_types=1);

namespace App\TaxiCompany\Domain\Repository;

use App\TaxiCompany\Domain\Exception\TaxiCompanyNotFound;
use App\TaxiCompany\Domain\Model\TaxiCompany;
use Symfony\Component\Uid\UuidV7;

interface TaxiCompanyRepository
{
    /** @throws TaxiCompanyNotFound */
    public function get(UuidV7 $id): TaxiCompany;

    public function add(TaxiCompany $taxiCompany): void;

    public function remove(TaxiCompany $taxiCompany): void;
}
