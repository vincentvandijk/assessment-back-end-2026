<?php

declare(strict_types=1);

namespace App\Ride\Infrastructure\ListTaxiCompanyRides;

use App\Ride\Application\ListTaxiCompanyRides\ListTaxiCompanyRidesHandler;
use App\Ride\Application\ListTaxiCompanyRides\ListTaxiCompanyRidesQuery;
use App\Ride\Application\RideView;
use App\TaxiCompany\Api\TaxiCompanyExists\TaxiCompanyExistsHandler;
use App\TaxiCompany\Api\TaxiCompanyExists\TaxiCompanyExistsQuery;
use DateMalformedStringException;
use DateTimeImmutable;
use Doctrine\DBAL\Connection;
use Doctrine\DBAL\Exception;

final readonly class DoctrineListTaxiCompanyRidesHandler implements ListTaxiCompanyRidesHandler
{
    public function __construct(
        private Connection $connection,
        private TaxiCompanyExistsHandler $companyExists,
    ) {
    }

    /**
     * @throws Exception
     * @throws DateMalformedStringException
     */
    public function __invoke(ListTaxiCompanyRidesQuery $query): ?array
    {
        if (!($this->companyExists)(new TaxiCompanyExistsQuery($query->taxiCompanyId))) {
            return null;
        }

        $companyId = (string) $query->taxiCompanyId;
        $rows = $this->connection->iterateAssociative(
            'SELECT id, decision_budget_id, amount, status, booked_at
             FROM ride
             WHERE taxi_company_id = :companyId
             ORDER BY booked_at DESC, id DESC',
            ['companyId' => $companyId],
        );

        $rides = [];
        /** @var array{id: string, decision_budget_id: string, amount: int|string, status: string, booked_at: string} $row */
        foreach ($rows as $row) {
            $rides[] = new RideView(
                $row['id'],
                $companyId,
                $row['decision_budget_id'],
                (int) $row['amount'],
                $row['status'],
                new DateTimeImmutable($row['booked_at'])->format(DATE_ATOM),
            );
        }

        return $rides;
    }
}
