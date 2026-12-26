<?php

declare(strict_types=1);

namespace App\Ride\Application\BookRide;

use App\Decision\Api\ReserveBudget\ReserveBudgetCommand;
use App\Decision\Api\ReserveBudget\ReserveBudgetHandler;
use App\Ride\Domain\Model\Ride;
use App\Ride\Domain\Repository\RideRepository;
use App\Shared\Application\UnitOfWork;
use App\TaxiCompany\Api\FindTaxiCompanyForResident\FindTaxiCompanyForResidentHandler;
use App\TaxiCompany\Api\FindTaxiCompanyForResident\FindTaxiCompanyForResidentQuery;
use DomainException;

final readonly class BookRideHandler
{
    public function __construct(
        private FindTaxiCompanyForResidentHandler $findTaxiCompany,
        private ReserveBudgetHandler $reserveBudget,
        private RideRepository $rides,
        private UnitOfWork $unitOfWork,
    ) {
    }

    public function __invoke(BookRideCommand $command): Ride
    {
        return $this->unitOfWork->transactional(function () use ($command): Ride {
            $query = new FindTaxiCompanyForResidentQuery($command->residentId);
            $taxiCompanyId = ($this->findTaxiCompany)($query)
                ?? throw new DomainException("No taxi company is assigned to the resident's zone.");

            $reservation = new ReserveBudgetCommand($command->residentId, $command->amount);
            $decisionBudgetId = ($this->reserveBudget)($reservation);
            $ride = new Ride($taxiCompanyId, $decisionBudgetId, $command->amount, $reservation->bookedAt);
            $this->rides->add($ride);

            return $ride;
        });
    }
}
