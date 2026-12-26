<?php

declare(strict_types=1);

namespace App\TaxiCompany\Infrastructure\FindTaxiCompanyForResident;

use App\TaxiCompany\Api\FindTaxiCompanyForResident\FindTaxiCompanyForResidentHandler;
use App\TaxiCompany\Api\FindTaxiCompanyForResident\FindTaxiCompanyForResidentQuery;
use Doctrine\DBAL\Connection;
use Doctrine\DBAL\Exception;
use Symfony\Component\Uid\UuidV7;

final readonly class DoctrineFindTaxiCompanyForResidentHandler implements FindTaxiCompanyForResidentHandler
{
    public function __construct(private Connection $connection)
    {
    }

    /** @throws Exception */
    public function __invoke(FindTaxiCompanyForResidentQuery $query): ?UuidV7
    {
        $sql = 'SELECT t.id
            FROM resident r
            JOIN address a ON a.id = r.address_id
            JOIN zone z ON z.id = a.zone_id
            JOIN taxi_company t ON t.id = z.taxi_company_id
            WHERE r.id = :residentId';

        /** @var string|false $id */
        $id = $this->connection->fetchOne($sql, ['residentId' => (string) $query->residentId]);

        return $id === false ? null : UuidV7::fromString($id);
    }
}
