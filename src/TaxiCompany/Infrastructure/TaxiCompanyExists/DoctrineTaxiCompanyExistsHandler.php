<?php

declare(strict_types=1);

namespace App\TaxiCompany\Infrastructure\TaxiCompanyExists;

use App\TaxiCompany\Api\TaxiCompanyExists\TaxiCompanyExistsHandler;
use App\TaxiCompany\Api\TaxiCompanyExists\TaxiCompanyExistsQuery;
use Doctrine\DBAL\Connection;
use Doctrine\DBAL\Exception;

final readonly class DoctrineTaxiCompanyExistsHandler implements TaxiCompanyExistsHandler
{
    public function __construct(private Connection $connection)
    {
    }

    /** @throws Exception */
    public function __invoke(TaxiCompanyExistsQuery $query): bool
    {
        return $this->connection->fetchOne(
            'SELECT 1 FROM taxi_company WHERE id = :id',
            ['id' => (string) $query->id],
        ) !== false;
    }
}
